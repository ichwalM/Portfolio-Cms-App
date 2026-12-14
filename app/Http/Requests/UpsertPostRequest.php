<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertPostRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        foreach (['blocks', 'tags'] as $field) {
            if (is_string($this->input($field))) {
                $decoded = json_decode($this->input($field), true);
                if (json_last_error() === JSON_ERROR_NONE) $this->merge([$field => $decoded]);
            }
        }
    }

    public function rules(): array
    {
        $postId = $this->route('post')?->id ?? $this->route('post');
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('posts', 'slug')->ignore($postId)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'format' => ['required', Rule::in(['article', 'video', 'gallery', 'note'])],
            'status' => ['required', Rule::in(['draft', 'scheduled', 'published'])],
            'blocks' => ['required', 'array'],
            'blocks.blocks' => ['present', 'array'],
            'tags' => ['nullable', 'array', 'max:12'],
            'tags.*' => ['string', 'max:40'],
            'scheduled_at' => ['nullable', 'date', 'required_if:status,scheduled'],
            'upload_session' => ['nullable', 'uuid'],
            'cover' => ['nullable', 'image', 'max:10240'],
        ];
    }
}
