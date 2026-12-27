<?php

namespace App\Http\Requests;

use App\Models\Review;
use App\Support\SpamGuard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $email = trim((string) $this->input('email'));

        $this->merge([
            'name' => SpamGuard::clean($this->input('name')),
            'email' => $email === '' ? null : strtolower($email),
            'role' => SpamGuard::clean($this->input('role')) ?: null,
            'review' => SpamGuard::clean($this->input('review')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'min:2', 'max:100',
                "regex:/^[\p{L}\p{M}][\p{L}\p{M}\s.'’-]*$/u",
                'not_regex:/(.)\1{4,}/u',
            ],
            'email' => ['nullable', 'email:rfc,dns', 'max:255'],
            'role' => ['nullable', 'string', 'max:100', "regex:/^[\p{L}\p{M}\p{N}\s.,&'’\/()-]+$/u"],
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Name can only contain letters, spaces, dots, hyphens and apostrophes — no numbers.',
            'name.not_regex' => 'Please enter your real name.',
            'role.regex' => 'Role contains characters that are not allowed.',
            'rating.required' => 'Please select a star rating.',
            'rating.between' => 'Rating must be between 1 and 5.',
            'review.min' => 'Please write at least 10 characters.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if (SpamGuard::countLinks($this->input('review')) > 0) {
                $validator->errors()->add('review', 'Links are not allowed in reviews.');
                return;
            }

            $name = mb_strtolower($this->input('name'));
            $email = $this->input('email');

            if ($email) {
                // One review per name + email every 30 days (pending or approved)
                $exists = Review::query()
                    ->whereRaw('LOWER(name) = ?', [$name])
                    ->where('email', $email)
                    ->where('created_at', '>=', now()->subDays(30))
                    ->exists();

                if ($exists) {
                    $validator->errors()->add('email', 'A review from this name and email was already submitted recently.');
                }

                return;
            }

            // No email given: block the same name posting the same text again
            $exists = Review::query()
                ->whereRaw('LOWER(name) = ?', [$name])
                ->where('review', $this->input('review'))
                ->exists();

            if ($exists) {
                $validator->errors()->add('review', 'This review was already submitted.');
            }
        }];
    }
}
