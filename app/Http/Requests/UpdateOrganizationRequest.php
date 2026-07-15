<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasOrganizationRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOrganizationRequest extends FormRequest
{
    use HasOrganizationRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->organizationRules();
    }
}
