<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function doLogin(LoginRequest $request)
    {
        $credentials = $request->validated();
        if (Auth::attempt($credentials)) {
            // La route /api/login n'a pas de session.
            if ($request->hasSession()) {
                $request->session()->regenerate();
            }

            return redirect()->route('home');
        }

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json('eurreur');
        }

        return redirect()->route('login')
            ->withInput($request->only('email'))
            ->withErrors(['password' => 'Adresse e-mail ou mot de passe incorrect.']);
    }

    public function doRegister(RegisterRequest $request)
    {
        $credentials = $request->validated();
        $user = new User;
        $user->name = $credentials['name'];
        $user->surname = $credentials['surname'];
        $user->email = $credentials['email'];
        $user->tel = $credentials['tel'];
        $user->role_id = 2;
        $user->dateNaissance = $credentials['dateNaissance'];

        if ($credentials['password'] === $credentials['password_confirmation']) {
            $user->password = Hash::make($credentials['password']);
            $user->save();
        } else {
            return ['message' => 'Unauthorized'];
        }

        return null;

    }

    public function doLogout(Request $request) {}
}
