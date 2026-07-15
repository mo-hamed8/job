<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ImportOrganizationsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'organizations' => ['required', 'array', 'min:1'],
            'organizations.*' => ['array'],
        ];
    }

    public function attributes(): array
    {
        return [
            'organizations' => 'قائمة الجهات',
        ];
    }

    protected function failedValidation(ValidatorContract $validator): void
    {
        throw new HttpResponseException(
            response()->json(['message' => $validator->errors()->first()], 422)
        );
    }
}
