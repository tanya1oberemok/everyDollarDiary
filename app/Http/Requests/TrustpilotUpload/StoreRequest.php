<?php

namespace App\Http\Requests\TrustpilotUpload;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => 'required|file|mimes:txt|max:5120',
        ];
    }
}
