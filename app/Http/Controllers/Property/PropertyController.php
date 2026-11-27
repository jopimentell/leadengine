<?php

namespace App\Http\Controllers\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropertyRequest;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Auth::user()->properties()
                           ->withCount('leads')
                           ->paginate(10);

        return view('dashboard.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('dashboard.properties.create');
    }

    public function store(PropertyRequest $request)
    {
        // Verifica limite de imóveis do plano
        if (! Auth::user()->canAddMoreProperties()) {
            return back()->withInput()->withErrors(['plan' => 'Você atingiu o limite de imóveis do seu plano.']);
        }

        $data = $request->propertyData();
        $data['user_id'] = Auth::id();
        $data['slug'] = Str::slug($data['title']).'-'.Str::random(6);

        $property = Property::create($data);

        $this->storeImages($request, $property);

        Log::channel('app')->info('Imóvel criado', ['property_id' => $property->id, 'user_id' => Auth::id()]);

        return redirect()->route('dashboard.properties.index')->with('success', 'Imóvel criado!');
    }

    public function edit(Property $property)
    {
        if ($property->user_id !== Auth::id()) {
            abort(403);
        }
        return view('dashboard.properties.edit', compact('property'));
    }

    public function update(PropertyRequest $request, Property $property)
    {
        if ($property->user_id !== Auth::id()) {
            abort(403);
        }

        $newImages = count($request->file('images', []));
        if ($property->images()->count() + $newImages > PropertyRequest::MAX_IMAGES) {
            return back()->withInput()->withErrors([
                'images' => 'Cada imóvel pode ter no máximo '.PropertyRequest::MAX_IMAGES.' imagens.',
            ]);
        }

        $property->update($request->propertyData());

        $this->storeImages($request, $property);

        Log::channel('app')->info('Imóvel atualizado', ['property_id' => $property->id, 'user_id' => Auth::id()]);

        return redirect()->route('dashboard.properties.index')->with('success', 'Imóvel atualizado!');
    }

    /**
     * Remove uma foto do imóvel (chamada via fetch no formulário de edição).
     */
    public function destroyImage(Property $property, PropertyImage $image)
    {
        if ($property->user_id !== Auth::id() || $image->property_id !== $property->id) {
            abort(403);
        }

        Storage::disk('public')->delete(Str::after($image->url, '/storage/'));
        $image->delete();

        return response()->json(['message' => 'Foto removida.']);
    }

    /**
     * Salva as imagens enviadas (já validadas pelo PropertyRequest) no disco público.
     */
    private function storeImages(PropertyRequest $request, Property $property): void
    {
        $order = (int) $property->images()->max('order');

        foreach ($request->file('images', []) as $image) {
            $path = $image->store('properties', 'public');
            PropertyImage::create([
                'property_id' => $property->id,
                'url' => '/storage/'.$path,
                'order' => ++$order,
            ]);
        }
    }

    public function destroy(Property $property)
    {
        if ($property->user_id !== Auth::id()) {
            abort(403);
        }
        $property->delete();
        return redirect()->route('dashboard.properties.index')->with('success', 'Imóvel removido.');
    }
}