<?php

namespace App\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeBankAccountsRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'bank_accounts' => ['required', 'array'],
            'bank_accounts.*.agency' => ['required', 'string', 'max:190'],
            'bank_accounts.*.account' => ['required', 'string', 'max:190'],
            'bank_accounts.*.bank_id' => ['required', 'int'],
            'bank_accounts.*.employee_id' => ['required', 'int']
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
            'bank_accounts.required' => 'Obrigatório ao menos uma conta bancária',
            'bank_accounts.array' => 'Obrigatório ao menos uma conta bancária',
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
            'bank_accounts.*.agency' => 'agência',
            'bank_accounts.*.account' => 'conta',
            'bank_accounts.*.bank_id' => 'banco',
            'bank_accounts.*.employee_id' => 'colaborador'
        ];
    }
}
