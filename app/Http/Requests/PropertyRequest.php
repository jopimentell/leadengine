<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação do cadastro/edição de imóveis (store e update).
 */
class PropertyRequest extends FormRequest
{
    public const MAX_IMAGES = 5;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:active,inactive,sold'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'price_rent' => ['nullable', 'numeric', 'min:0'],

            'street' => ['nullable', 'string', 'max:255'],
            'neighborhood' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'size:2'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],

            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'area_sqmt' => ['nullable', 'numeric', 'min:0'],

            'images' => ['nullable', 'array', 'max:'.self::MAX_IMAGES],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'images.max' => 'Envie no máximo '.self::MAX_IMAGES.' imagens.',
            'images.*.image' => 'Cada arquivo deve ser uma imagem.',
            'images.*.mimes' => 'As imagens devem ser JPG, PNG ou WEBP.',
            'images.*.max' => 'Cada imagem deve ter no máximo 4 MB.',
            'state.size' => 'Use a sigla do estado com 2 letras (ex.: MA).',
        ];
    }

    /**
     * Dados do imóvel prontos para salvar (sem as imagens).
     */
    public function propertyData(): array
    {
        $data = collect($this->validated())->except('images')->all();

        // Colunas NOT NULL com default 0 no banco
        $data['bedrooms'] = $data['bedrooms'] ?? 0;
        $data['bathrooms'] = $data['bathrooms'] ?? 0;
        $data['state'] = isset($data['state']) ? strtoupper($data['state']) : null;

        return $data;
    }
}
