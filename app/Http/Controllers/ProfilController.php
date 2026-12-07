<?php

namespace App\Http\Controllers;

use App\Support\AturanProfil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('profil');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate(
            AturanProfil::rules($user->id),
            AturanProfil::messages()
        );

        foreach ($data as $field => $value) {
            $user->{$field} = $value;
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()
            ->route('profil.edit')
            ->with('status', 'Profil berhasil disimpan.');
    }
}