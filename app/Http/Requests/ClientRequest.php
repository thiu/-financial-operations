<?php

namespace App\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(Request $request): bool
    {
        return $request->user()->can('write client');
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
            'contact' => ['required', 'string', 'max:190'],
            'email' => ['required', 'email'],
            'telephone' => ['required'],
            'cellphone' => ['required'],
            'country_id' => ['required', 'int'],
            'state_id' => ['required', 'int'],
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
            'contact' => 'contato',
            'email' => 'e-mail',
            'telephone' => 'telefone',
            'cellphone' => 'celular',
            'country_id' => 'país',
            'state_id' => 'estado',
            'city_id' => 'cidade',
        ];
    }
}
