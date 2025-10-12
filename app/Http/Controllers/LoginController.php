<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\user_history_login;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        $user = User::where('email', $email)->first();

        if ($user && Hash::check($password, $user->password)) {
            // Catat history login
            user_history_login::create([
                'user_id' => $user->id,
                'ip_address' => $request->ip(),
                'login_at' => now(),
            ]);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }
}
