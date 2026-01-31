<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateGroupRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => ['integer'],
        ];
    }
}
