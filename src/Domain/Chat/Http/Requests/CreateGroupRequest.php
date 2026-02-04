<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateGroupRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userTable = $this->userTable();

        return [
            'name' => ['required', 'string', 'max:80'],
            'user_ids' => ['nullable', 'array', 'min:1'],
            'user_ids.*' => ['integer', 'distinct', Rule::exists($userTable, 'id')],
        ];
    }

    private function userTable(): string
    {
        $userModel = config('messengerx.user_model');

        if (is_string($userModel) && class_exists($userModel)) {
            return (new $userModel())->getTable();
        }

        return 'users';
    }
}
