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
            'name' => 'nama lengkap',
            'email' => 'alamat email',
            'phone' => 'nomor telepon',
            'university' => 'perguruan tinggi',
            'student_id' => 'NIM',
            'ktm' => 'KTM',
            'password' => 'kata sandi',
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
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'name.regex' => 'Nama lengkap hanya boleh berisi huruf (tanpa angka atau simbol).',

            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid (contoh: nama@contoh.com).',
            'email.max' => 'Alamat email maksimal 255 karakter.',
            'email.unique' => 'Alamat email ini sudah terdaftar.',

            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka (0-9), tanpa + atau spasi.',
            'phone.digits_between' => 'Nomor telepon harus 9 sampai 15 digit.',

            'university.required' => 'Perguruan tinggi wajib diisi.',
            'university.min' => 'Nama perguruan tinggi minimal 2 karakter.',
            'university.max' => 'Nama perguruan tinggi maksimal 255 karakter.',
            'university.regex' => 'Nama perguruan tinggi harus mengandung huruf (tidak boleh hanya angka atau simbol).',

            'student_id.required' => 'NIM wajib diisi.',
            'student_id.regex' => 'NIM hanya boleh berisi angka (0-9).',
            'student_id.digits_between' => 'NIM harus 6 sampai 20 digit.',
            'student_id.unique' => 'NIM ini sudah terdaftar.',

            'ktm.required' => 'Berkas KTM wajib diunggah.',
            'ktm.file' => 'Berkas KTM tidak valid.',
            'ktm.mimes' => 'KTM harus berformat PDF, JPG, atau PNG.',
            'ktm.max' => 'Ukuran berkas KTM maksimal 2 MB.',

            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }
}
