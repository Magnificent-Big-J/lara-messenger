<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendFileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:10240'], // 10MB
        ];
    }
}
