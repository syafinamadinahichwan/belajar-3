<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $pengguna = User::firstOrNew([
            'email' => 'adminpa1@bsi.ac.id',
        ]);

        $bentrok = User::where('username', 'admin');

        if ($pengguna->exists) {
            $bentrok->where('id', '<>', $pengguna->id);
        }

        if ($bentrok->exists()) {
            throw new \RuntimeException(
                'Username admin sudah dipakai akun lain. Periksa tabel users.'
            );
        }

        $pengguna->name = 'Administrator';
        $pengguna->username = 'admin';
        $pengguna->roles = json_encode(['ADMIN']);
        $pengguna->password = Hash::make('admin');
        $pengguna->address = 'Jl Raya Jatiwaringin No. 101';
        $pengguna->phone = '081851851851';
        $pengguna->status = 'ACTIVE';

        $pengguna->save();

        $this->command->info('Akun Administrator berhasil disimpan.');
    }
}