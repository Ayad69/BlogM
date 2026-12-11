<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Admin;
use App\Models\Blogueur;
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
            $user = Auth::user();

            if ($user->isBlogueur()) {
                $blogueur = new Blogueur($user->getAttributes());

                return view('dashboard', compact('blogueur'));
            } else {
                $admin = new Admin($user->getAttributes());

                return response()->json([
                    'role' => 'admin',
                    'user' => $admin,
                ]);
            }

        }

        return response()->json('eurreur');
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
