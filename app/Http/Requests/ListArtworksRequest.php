<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListArtworksRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    return [
        'page' => ['integer', 'min:1', 'max:10000'],
        'per_page' => ['integer', 'min:1', 'max:50'],
        'type' => [Rule::in(array_keys(config('atelier.mediums')))],
        'regions' => ['string', 'max:500'],
        'year_from' => ['integer', 'between:-5000,3000'],
        'year_to' => [
            'integer',
            'between:-5000,3000',
            Rule::when($this->filled('year_from'), ['gte:year_from']),
        ],
        'q' => ['string', 'min:1', 'max:100'],
        'ids' => ['string', 'max:1000'],
        'sort' => [Rule::in(['shuffle', 'year'])],
        'artist' => ['string', 'max:255'],
    ];
}
}
