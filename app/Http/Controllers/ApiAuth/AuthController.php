<?php

namespace App\Http\Controllers\ApiAuth;

use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function login(){

        validator(request()->all(),[
            'email'=>'required|email',
            'password'=>'required'
        ]);
        $user=User::where('email',request('email'))->first();
        if(Hash::check(request('password'),$user->getAuthPassword())){
            return [
            $token=$user->createToken('token')->plainTextToken
        ];
        }
    }
    public function logout(){
            auth()->logout();

    }
}
