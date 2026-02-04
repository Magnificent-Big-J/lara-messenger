<?php

namespace Rainwaves\LaraMessenger\Domain\Presence\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetStatusRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in(config('messengerx.presence.allowed_statuses', ['online', 'away', 'busy', 'offline'])),
            ],
        ];
    }
}
