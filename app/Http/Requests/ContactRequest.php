<?php

namespace App\Http\Requests;

use App\Models\Contact;
use App\Support\SpamGuard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ContactRequest extends FormRequest
{
    public const OPTIONS = ['Zumba Classes', 'Yoga Classes', 'Membership Pricing', 'General Inquiry'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => SpamGuard::clean($this->input('name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => SpamGuard::clean($this->input('phone')),
            'message' => SpamGuard::clean($this->input('message')),
        ]);
    }

    public function rules(): array
    {
        return [
            // Letters (any language, incl. Nepali/Devanagari), spaces, . ' - only. No digits.
            'name' => [
                'required', 'string', 'min:2', 'max:100',
                "regex:/^[\p{L}\p{M}][\p{L}\p{M}\s.'’-]*$/u",
                'not_regex:/(.)\1{4,}/u', // blocks "aaaaaa"
            ],
            'email' => ['required', 'email:rfc,dns', 'max:255'],
            'phone' => [
                'required', 'string', 'max:20',
                'regex:/^\+?[0-9\s\-()]+$/',
                function ($attribute, $value, $fail) {
                    $digits = strlen(preg_replace('/\D/', '', (string) $value));
                    if ($digits < 7 || $digits > 15) {
                        $fail('Please enter a valid phone number (7–15 digits).');
                    }
                },
            ],
            'interested_in' => ['required', Rule::in(self::OPTIONS)],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Name can only contain letters, spaces, dots, hyphens and apostrophes — no numbers.',
            'name.not_regex' => 'Please enter your real name.',
            'phone.regex' => 'Phone can only contain digits, spaces, +, - and parentheses.',
            'email.email' => 'Please enter a valid email address.',
            'interested_in.required' => 'Please choose what you are interested in.',
            'interested_in.in' => 'Please choose one of the listed options.',
            'message.min' => 'Please write at least 10 characters so we can help you properly.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            // Too many links is a classic spam signal
            if (SpamGuard::countLinks($this->input('message')) > 2) {
                $validator->errors()->add('message', 'Please remove the links from your message.');
                return;
            }

            $name = mb_strtolower($this->input('name'));
            $email = $this->input('email');

            // Same name + email already sent a message in the last 24 hours
            $duplicate = Contact::query()
                ->whereRaw('LOWER(name) = ?', [$name])
                ->where('email', $email)
                ->where('created_at', '>=', now()->subDay())
                ->exists();

            if ($duplicate) {
                $validator->errors()->add('email', 'You already sent us a message recently. We will reply soon — please wait before sending another.');
                return;
            }

            // Spammers rotate names, so also cap messages per email (3 / day)
            $perEmail = Contact::query()
                ->where('email', $email)
                ->where('created_at', '>=', now()->subDay())
                ->count();

            if ($perEmail >= 3) {
                $validator->errors()->add('email', 'Too many messages from this email today. Please try again tomorrow.');
            }
        }];
    }
}
