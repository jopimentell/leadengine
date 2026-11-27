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

    /**
     * Converte o que o corretor digita no formato brasileiro para o formato do banco:
     * "450.000,00" -> 450000.00 · "02" -> 2 · "-4,8590" -> -4.8590 · "ma" -> "MA".
     * Coordenadas coladas juntas no campo latitude ("-4.85, -43.35") são separadas.
     */
    protected function prepareForValidation(): void
    {
        $lat = $this->input('latitude');
        if (is_string($lat) && preg_match_all('/-?\d+(?:[.,]\d+)?/', $lat, $m) && count($m[0]) >= 2
            && blank($this->input('longitude'))) {
            $this->merge(['latitude' => $m[0][0], 'longitude' => $m[0][1]]);
        }

        $this->merge([
            'price' => self::brDecimal($this->input('price')),
            'price_rent' => self::brDecimal($this->input('price_rent')),
            'area_sqmt' => self::brDecimal($this->input('area_sqmt')),
            'bedrooms' => self::brInteger($this->input('bedrooms')),
            'bathrooms' => self::brInteger($this->input('bathrooms')),
            'latitude' => self::coordinate($this->input('latitude')),
            'longitude' => self::coordinate($this->input('longitude')),
            'state' => is_string($this->input('state')) ? strtoupper(trim($this->input('state'))) : $this->input('state'),
        ]);
    }

    private static function brDecimal(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }
        $v = trim(str_ireplace(['R$', ' ', "\u{00A0}"], '', $value));
        if ($v === '') {
            return null;
        }
        if (str_contains($v, ',')) {
            // formato BR: pontos são milhar, vírgula é decimal
            $v = str_replace(['.', ','], ['', '.'], $v);
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $v)) {
            // "450.000" sem centavos
            $v = str_replace('.', '', $v);
        }

        return $v;
    }

    private static function brInteger(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }
        $v = trim($value);
        if ($v === '') {
            return null;
        }

        return ctype_digit($v) ? (string) (int) $v : $v;
    }

    private static function coordinate(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }
        $v = str_replace(',', '.', trim($value));

        return $v === '' ? null : $v;
    }

    public function attributes(): array
    {
        return [
            'title' => 'título',
            'description' => 'descrição',
            'status' => 'status',
            'price' => 'preço de venda',
            'price_rent' => 'preço de aluguel',
            'street' => 'rua',
            'neighborhood' => 'bairro',
            'city' => 'cidade',
            'state' => 'UF',
            'latitude' => 'latitude',
            'longitude' => 'longitude',
            'bedrooms' => 'quartos',
            'bathrooms' => 'banheiros',
            'area_sqmt' => 'área',
            'images' => 'fotos',
            'images.*' => 'foto',
        ];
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
            'latitude.between' => 'A latitude deve estar entre -90 e 90 (ex.: -4.8590). Use ponto ou vírgula para as casas decimais.',
            'longitude.between' => 'A longitude deve estar entre -180 e 180 (ex.: -43.3560). Use ponto ou vírgula para as casas decimais.',
            'bedrooms.integer' => 'Informe o número de quartos só com números (ex.: 2).',
            'bathrooms.integer' => 'Informe o número de banheiros só com números (ex.: 2).',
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

        return $data;
    }
}
