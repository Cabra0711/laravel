<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Services\RegisterServices;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    private readonly RegisterServices $registerServices;
    public function __construct(RegisterServices $registerServices){
        $this->registerServices = $registerServices;
    }

    public function register(Request $request)
    {
        $data = $request->validate(['name', 'password', 'email']);
        $result = $this->registerServices->registerUser();

        if ($result === null)
        {
            return response()->json('el usuario no pudo ser registrado', 404);
        }
        else{
            return response()->json($result, 201);
        }
    }
}
