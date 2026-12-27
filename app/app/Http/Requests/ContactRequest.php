<?php

namespace App\Http\Requests;

use App\Models\Contact;
use App\Rules\NepaliMobile;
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
        $phone = preg_replace('/[\s\-().]+/', '', (string) SpamGuard::clean($this->input('phone')));
        $phone = preg_replace('/^(\+977|00977|977(?=[0-9]{10}$))/', '', $phone);

        $this->merge([
            'name' => SpamGuard::clean($this->input('name')),
            'email' => is_string($email = $this->input('email')) ? strtolower(trim($email)) : null,
            'phone' => $phone,
            'message' => SpamGuard::clean($this->input('message')),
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
            'email' => ['required', 'email:rfc,dns', 'max:255'],
            'phone' => [
                'bail', 'required', 'string',
                new NepaliMobile,
                Rule::unique('contacts', 'phone')->where(
                    fn ($query) => $query->where('created_at', '>=', now()->subDays(7))
                ),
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
            'phone.unique' => 'We already have a message from this number. You can send another after 7 days.',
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

            if (SpamGuard::countLinks($this->input('message')) > 2) {
                $validator->errors()->add('message', 'Please remove the links from your message.');
                return;
            }

            $name = mb_strtolower($this->input('name'));
            $email = $this->input('email');

            $duplicate = Contact::query()
                ->whereRaw('LOWER(name) = ?', [$name])
                ->where('email', $email)
                ->where('created_at', '>=', now()->subDay())
                ->exists();

            if ($duplicate) {
                $validator->errors()->add('email', 'You already sent us a message recently. We will reply soon — please wait before sending another.');
                return;
            }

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
