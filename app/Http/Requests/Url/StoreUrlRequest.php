<?php

namespace App\Http\Requests\Url;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUrlRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reserved = implode(',', config('shortener.reserved_words', []));

        return [
            'original_url' => ['required', 'url', 'max:2048', 'not_in:'.implode(',', config('shortener.blocked_url_prefixes', []))],
            'alias' => ['nullable', 'string', 'max:120', 'alpha_dash', Rule::unique('urls', 'alias')],
            'title' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:12'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ];
    }
}
