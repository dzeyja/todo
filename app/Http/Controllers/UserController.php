<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function login(Request $request) {
        $request->validate([
            'username'=>'required|string',
            'password'=>'required|string'
        ]);

        $user = User::where('username', $request->username)->first();

        if(!$user) {
            return response()->json([
                'message'=>'Пользователь не найден'
            ], 404);
        };

        if ($user->password !== $request->password) {
            return response()->json([
                'message'=>'Неверный пароль'
            ], 401);
        };
        

        return response()->json([
            'message'=>'Успешно',
            'user'=>$user,
        ]);
    }
}
