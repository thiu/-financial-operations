<?php

namespace App\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(Request $request): bool
    {
        return $request->user()->can('write department');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(Request $request): array
    {
        return [
            'cost_center' => [
                'required',
                'string',
                'max:191'
            ],
            'description' => [
                'required',
                'string',
                'max:191',
                Rule::unique('departments')->ignore($request->id)->where(fn (Builder $query) => $query->where('deleted_at', null))
            ],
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
            'cost_center' => 'centro de custo',
            'description' => 'descrição'
        ];
    }
}
