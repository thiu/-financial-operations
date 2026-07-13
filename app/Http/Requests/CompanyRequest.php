<?php

namespace App\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(Request $request): bool
    {
        return $request->user()->can('write company');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(Request $request): array
    {
        return [
            'name' => ['required', 'string', 'max:190'],
            'cnpj' => [
                'required',
                'string',
                'max:20',
                Rule::unique('clients')->ignore($request->id)->where(fn (Builder $query) => $query->where('deleted_at', null)),
            ],
            'fantasy_name' => ['required', 'string', 'max:190'],
            'address' => ['required', 'string', 'max:190'],
            'city_id' => ['required', 'int'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cnpj.unique' => 'Este CNPJ já esta em uso.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nome',
            'cnpj' => 'CNPJ',
            'address' => 'endereço',
            'city_id' => 'cidade',
        ];
    }
}
