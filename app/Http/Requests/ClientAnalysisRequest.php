<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\File;

class ClientAnalysisRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(Request $request): bool
    {
        if ($request->user()->hasRole('super-admin') || in_array($request->id, $request->user()->clients->pluck('id')->toArray())) {
            return true;
        }

        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'files' => 'array',
            'files.0' => [
                'required',
                File::types(['pdf', 'png', 'jpeg', 'jpg'])->min('1kb')->max('20mb'),
            ],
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
            'files.0.required' => 'Selecione um arquivo',
            'files.0' => 'Os arquivos devem estar no formato .PDF ou Imagem e a soma não pode ultrapassar 20Mb.',
        ];
    }
}
