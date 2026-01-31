<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MarkReadRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return []; }
}
