<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi!',
            'password.required' => 'Password wajib diisi!',
        ]);

        $users = [
            ['username' => 'admin', 'password' => '12345'],
            ['username' => 'user', 'password' => 'abcd'],
        ];

        foreach ($users as $user) {
            if ($request->username == $user['username'] && $request->password == $user['password']) {
                return redirect()->route('dashboard')->with('username', $user['username']);
            }
        }
        return back()->withErrors(['loginError' => 'Username atau Password salah!']);
    }

    public function showDashboard()
    {
        $username = session('username');

        if (!$username) {
            return redirect()->route('login');
        }

        return view('dashboard', ['username' => $username]);

    }
}
