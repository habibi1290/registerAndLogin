<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class registerController extends Controller {

    public function store(Request $request) {

        $request->validate([
            'name' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                ->symbols()
                ->numbers()
                ->mixedCase(),
            ],
        ]);

        User::create([
            'name' => $request->name,
            'lastname' =>$request->lastname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return redirect()->route('login')->with('success','Registrierung erfolgreich! Du kannst dich jetzt einloggen.' );
    }
}
