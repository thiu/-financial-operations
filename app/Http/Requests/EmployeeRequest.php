<?php

namespace App\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(Request $request): bool
    {
        return $request->user()->can('write employee');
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
            'birthday' => ['required', 'date_format:d/m/Y'],
            'maritial_status' => [
                'required', 
                'in:Solteiro,Casado,Divorciado,Viúvo'
            ],
            'cpf' => [
                'required',
                'string',
                'max:190',
                Rule::unique('employees')->ignore($request->id)->where(fn (Builder $query) => $query->where('deleted_at', null))
            ],
            'rg' => [
                'required',
                'string',
                'max:190',
                Rule::unique('employees')->ignore($request->id)->where(fn (Builder $query) => $query->where('deleted_at', null))
            ],
            'email' => ['required', 'email'],
            'country_id' => ['required', 'int'],
            'state_id' => ['required', 'int'],
            'city_id' => ['required', 'int'],
            'company_id' => ['required', 'int'],
            'department_id' => ['required', 'int'],
            'work_schedule_id' => ['required', 'int'],
            'address' => ['required', 'string', 'max:190'],
            'contract' => [
                'required', 
                'in:CLT,PJ'
            ],
            'salary' => ['required', 'numeric'],
            'admission_date' => ['required', 'date_format:d/m/Y'],
            'is_manager' => ['required', 'boolean'],
            'manager_id' => ['required_if:is_manager,false', 'int', 'nullable'],
            'surcharge' => ['required', 'boolean'],
            'trust_position' => ['required', 'boolean'],
            'additional' => ['nullable', 'numeric']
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
            'birthday.date_format' => 'A data deve estar no formato d/m/a.',
            'admissional_date.date_format' => 'A data deve estar no formato d/m/a.',
            'manager_id.required_if' => 'O campo gestor é obrigatório quando o colaborador não é gestor'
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
            'birthday' => 'nascimento',
            'marotial_status' => 'estado cívil',
            'rg' => 'RG',
            'cpf' => 'CPF',
            'contact' => 'contato',
            'email' => 'e-mail',
            'telephone' => 'telefone',
            'cellphone' => 'celular',
            'country_id' => 'país',
            'state_id' => 'estado',
            'city_id' => 'cidade',
            'admission_date' => 'admissão',
            'contract' => 'contratação',
            'department_id' => 'departamento',
            'company_id' => 'empresa',
            'work_schedule_id' => 'carga horária',
            'salary' => 'salário',
            'manager_id' => 'gestor',
            'emergency_telephoe' => 'telefone',
            'emergency_contact' => 'contato'
        ];
    }
}