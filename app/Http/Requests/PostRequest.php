<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'title' => [$presence, 'required', 'string', 'max:150'],
            'content' => [$presence, 'required', 'string', 'min:10', 'max:10000'],
            'is_published' => ['sometimes', 'boolean'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'new_category' => ['nullable', 'string', 'max:100'],
            'tags' => ['nullable', 'array', 'max:20'],
            'tags.*' => ['required', 'integer', 'distinct', 'exists:tags,id'],
            'new_tags' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->is('api/*')) {
            $this->merge([
                'is_published' => $this->boolean('is_published'),
                'tags' => $this->input('tags', []),
            ]);
        }
    }
}