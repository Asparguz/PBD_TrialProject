<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('user')) {
            return redirect()->route('barang.index');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = DB::table('user as u')
            ->leftJoin('role as r', 'r.idrole', '=', 'u.idrole')
            ->select(
                'u.iduser',
                'u.username',
                'u.password',
                'u.idrole',
                'r.nama_role'
            )
            ->where('u.username', $credentials['username'])
            ->first();

        $passwordValid = false;
        if ($user) {
            $storedPassword = (string) $user->password;
            $inputPassword  = (string) $credentials['password'];

            if (str_starts_with($storedPassword, '$2y$') || str_starts_with($storedPassword, '$2a$')) {
                $passwordValid = Hash::check($inputPassword, $storedPassword);
            } else {
                $passwordValid = hash_equals($storedPassword, $inputPassword)
                    || hash_equals($storedPassword, hash('sha256', $inputPassword));
            }
        }

        if (!$user || !$passwordValid) {
            return redirect()
                ->back()
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password salah.');
        }

        $request->session()->regenerate();
        session([
            'user' => [
                'iduser'    => $user->iduser,
                'username'  => $user->username,
                'idrole'    => $user->idrole,
                'nama_role' => $user->nama_role ?? 'User',
            ],
        ]);

        return redirect()
            ->intended(route('barang.index'))
            ->with('success', "Selamat datang kembali, {$user->username}!");
    }

    public function logout(Request $request)
    {
        $request->session()->forget('user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
