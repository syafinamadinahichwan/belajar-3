<?php

namespace App\Support;

use Illuminate\Validation\Rule;

class AturanProfil
{
    public static function rules(?int $id = null): array
    {
        $username = Rule::unique('users', 'username');
        $email = Rule::unique('users', 'email');

        if ($id !== null) {
            $username->ignore($id);
            $email->ignore($id);
        }

        return [
            'name' => ['required', 'string', 'max:255'],

            'username' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'alpha_dash',
                $username,
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                $email,
            ],

            'address' => ['required', 'string', 'max:1000'],

            'phone' => [
                'required',
                'string',
                'max:30',
                'regex:/^[0-9+()\s-]{8,30}$/',
            ],
        ];
    }

    public static function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah digunakan.',
            'username.alpha_dash' =>
                'Username tanpa spasi; gunakan huruf, angka, minus, atau garis bawah.',
            'phone.regex' => 'Format nomor telepon belum sesuai.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ];
    }
}