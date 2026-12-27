<?php

namespace App\Http\Requests;

use App\Models\Payment;
use App\Support\SpamGuard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PaymentRequest extends FormRequest
{
    public const DUPLICATE = 'This email already has a payment under review or an active membership.';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => SpamGuard::clean($this->input('name')),
            'email' => is_string($email = $this->input('email')) ? strtolower(trim($email)) : null,
            'phone' => SpamGuard::clean($this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\\p{L}\\p{M}][\\p{L}\\p{M}\\s.'’-]*$/u"],
            'email' => ['required', 'email:rfc,dns', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-()]{7,}$/'],
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'receipt.required' => 'Upload your payment receipt so we can verify it.',
            'receipt.mimes' => 'The receipt must be a JPG, PNG, WEBP or PDF file.',
            'receipt.max' => 'The receipt must be 4 MB or smaller.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if (! $validator->errors()->has('email') && Payment::blocking($this->input('email'))->exists()) {
                $validator->errors()->add('email', self::DUPLICATE);
            }
        }];
    }
}
