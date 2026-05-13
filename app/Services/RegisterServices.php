<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterServices
{
    public function registerUser(array $data)
    {
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);
        return $user;


    }
}
