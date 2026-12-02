<?php

namespace App\Http\Requests\Auth;

use App\Models\Member;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:100'],
            'identifier' => ['required', 'string', 'max:30', 'unique:users,identifier', 'unique:members,identity_number'],
            'member_type' => ['required', Rule::in([Member::TYPE_SISWA, Member::TYPE_GURU, Member::TYPE_STAF])],
            'department_or_class' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'identifier.required' => 'NISN atau NIP wajib diisi.',
            'identifier.unique' => 'NISN / NIP tersebut sudah terdaftar.',
            'department_or_class.required' => 'Kelas atau unit kerja wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }
}
