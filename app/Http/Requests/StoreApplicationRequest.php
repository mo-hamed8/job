<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasApplicationRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    use HasApplicationRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->applicationRules();
    }
}
