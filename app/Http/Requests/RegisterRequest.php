<?php

namespace App\Http\Requests;

use App\Models\Account;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize the input before validation so email uniqueness is case-insensitive.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'min:2', 'max:255', 'regex:/^[\pL\s.\'-]+$/u'],
            'email' => [
                'bail',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(Account::class, 'email')->where(
                    fn ($query) => $query->where(
                        fn ($nested) => $nested->whereNull('verification_status')
                            ->orWhere('verification_status', '!=', 'rejected')
                    )
                ),
            ],
            'phone' => ['bail', 'required', 'string', 'regex:/^[0-9]+$/', 'digits_between:9,15'],
            'university' => ['bail', 'required', 'string', 'min:2', 'max:255', 'regex:/\pL/u'],
            'student_id' => [
                'bail',
                'required',
                'string',
                'regex:/^[0-9]+$/',
                'digits_between:6,20',
                Rule::unique(Account::class, 'nim')->where(
                    fn ($query) => $query->where(
                        fn ($nested) => $nested->whereNull('verification_status')
                            ->orWhere('verification_status', '!=', 'rejected')
                    )
                ),
            ],
            'ktm' => ['bail', 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'password' => ['bail', 'required', 'string', Password::min(8), 'confirmed'],
        ];
    }

    /**
     * Get the human readable names for the validated attributes.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'full name',
            'email' => 'email address',
            'phone' => 'phone number',
            'university' => 'university',
            'student_id' => 'student ID (NIM)',
            'ktm' => 'KTM',
            'password' => 'password',
        ];
    }

    /**
     * Get the custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Full name is required.',
            'name.min' => 'Full name must be at least 2 characters.',
            'name.max' => 'Full name must not exceed 255 characters.',
            'name.regex' => 'Full name must contain letters only (no numbers or symbols).',

            'email.required' => 'Email address is required.',
            'email.email' => 'Email address must be a valid email format (e.g. name@example.com).',
            'email.max' => 'Email address must not exceed 255 characters.',
            'email.unique' => 'This email address is already registered.',

            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Phone number must be numbers only (0-9), without + or spaces.',
            'phone.digits_between' => 'Phone number must be between 9 and 15 digits.',

            'university.required' => 'University is required.',
            'university.min' => 'University must be at least 2 characters.',
            'university.max' => 'University must not exceed 255 characters.',
            'university.regex' => 'University must contain letters (cannot be numbers or symbols only).',

            'student_id.required' => 'Student ID (NIM) is required.',
            'student_id.regex' => 'Student ID (NIM) must be numbers only (0-9).',
            'student_id.digits_between' => 'Student ID (NIM) must be between 6 and 20 digits.',
            'student_id.unique' => 'This student ID (NIM) is already registered.',

            'ktm.required' => 'KTM file is required.',
            'ktm.file' => 'KTM must be a valid uploaded file.',
            'ktm.mimes' => 'KTM must be a PDF, JPG, or PNG file.',
            'ktm.max' => 'KTM file must not be larger than 2 MB.',

            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
