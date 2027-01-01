<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize incoming inputs before validation runs.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => is_string($this->title) ? trim(preg_replace('/\s+/', ' ', $this->title)) : $this->title,
            'author' => is_string($this->author) ? trim($this->author) : $this->author,
            'category' => is_string($this->category) ? trim($this->category) : $this->category,
            'excerpt' => is_string($this->excerpt) ? trim($this->excerpt) : $this->excerpt,
            'body' => is_string($this->body) ? trim($this->body) : $this->body,
            'slug' => is_string($this->title) ? Str::slug($this->title) : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Uses Rule::unique()->ignore() so updating a post with its own title succeeds,
     * while colliding with another post's title or slug is rejected.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $post = $this->route('post');
        $postId = $post instanceof Post ? $post->id : $post;

        return [
            'title' => [
                'required',
                'string',
                'min:5',
                'max:150',
                Rule::unique('posts', 'title')->ignore($postId),
            ],
            'slug' => [
                'required',
                'string',
                'max:180',
                Rule::unique('posts', 'slug')->ignore($postId),
            ],
            'author' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],
            'category' => [
                'required',
                'string',
                'min:2',
                'max:60',
                Rule::in(Post::CATEGORIES),
            ],
            'excerpt' => [
                'nullable',
                'string',
                'min:10',
                'max:255',
            ],
            'body' => [
                'required',
                'string',
                'min:20',
                'max:10000',
            ],
            'status' => [
                'required',
                Rule::in(array_keys(Post::STATUSES)),
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return (new StorePostRequest)->messages();
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return (new StorePostRequest)->attributes();
    }
}
