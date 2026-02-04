<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateDirectRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userTable = $this->userTable();

        return [
            'user_id' => [
                'required',
                'integer',
                Rule::exists($userTable, 'id'),
                Rule::notIn([$this->user()->id]),
            ],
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
