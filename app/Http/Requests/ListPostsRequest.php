<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListPostsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'status' => ['nullable', 'in:published,draft'],
            'recent' => ['nullable', 'boolean'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'trash' => ['nullable', 'boolean'],
        ];
    }
}