<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StorePostRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'min:5',
                'max:150',
                Rule::unique('posts', 'title'),
            ],
            'slug' => [
                'required',
                'string',
                'max:180',
                Rule::unique('posts', 'slug'),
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
        return [
            'title.required' => 'Please enter a blog post title.',
            'title.min' => 'The post title must be at least :min characters long.',
            'title.max' => 'The post title may not exceed :max characters.',
            'title.unique' => 'A blog post with this title already exists. Please choose a unique title.',
            'slug.required' => 'The title must contain letters or numbers so a URL slug can be generated.',
            'slug.unique' => 'A post with a matching URL slug already exists. Please adjust the title.',
            'author.required' => 'Please provide the author name.',
            'author.min' => 'The author name must be at least :min characters.',
            'author.max' => 'The author name may not exceed :max characters.',
            'category.required' => 'Please select a category for this post.',
            'category.in' => 'Please select a valid category from the list.',
            'excerpt.min' => 'The excerpt must be at least :min characters when provided.',
            'excerpt.max' => 'The excerpt may not exceed :max characters.',
            'body.required' => 'Please write the blog post content.',
            'body.min' => 'The post content must be at least :min characters long.',
            'body.max' => 'The post content may not exceed :max characters.',
            'status.required' => 'Please choose a publication status.',
            'status.in' => 'Publication status must be either Published or Draft.',
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'post title',
            'author' => 'author name',
            'category' => 'category',
            'excerpt' => 'summary excerpt',
            'body' => 'post content',
            'status' => 'publication status',
        ];
    }
}
