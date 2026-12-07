<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AturanProfil;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make(
            $data,
            array_merge(AturanProfil::rules(), [
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                ],
            ]),
            AturanProfil::messages()
        );
    }

    protected function create(array $data)
    {
        $user = new User();

        foreach (['name', 'username', 'email', 'address', 'phone'] as $field) {
            $user->{$field} = $data[$field];
        }

        $user->roles = json_encode(['USER']);
        $user->status = 'ACTIVE';
        $user->password = Hash::make($data['password']);

        $user->save();

        return $user;
    }
}