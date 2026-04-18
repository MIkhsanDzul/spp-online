<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Exception;
use App\Models\Siswa;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth()->guard('api')->attempt($credentials)) {
            return response()->json(['error' => 'Email atau Password salah'], 401);
        }

        // Buat cookie bernama 'jwt_token' yang berlaku selama 60 menit
        $cookie = cookie('jwt_token', $token, 60, null, null, false, true); // true = HttpOnly

        return response()->json([
            'message' => 'Login Berhasil',
            'user' => auth()->guard('api')->user()
        ])->withCookie($cookie);
    }

    public function logout()
    {
        try {
            // Coba hancurkan token di server (Blacklist)
            if (auth()->guard('siswa')->check()) {
                auth()->guard('siswa')->logout();
            } elseif (auth()->guard('api')->check()) {
                auth()->guard('api')->logout();
            }
        } catch (Exception $e) {
            // Abaikan jika token sudah expired/invalid agar tidak memicu Error 500
            // Sistem akan tetap melanjutkan proses penghapusan cookie di bawah
            // Debugging
            \Log::debug('Error logout: ' . $e->getMessage());
            \Log::debug('Error logout trace: ' . $e->getTraceAsString());
        }

        // Hancurkan Cookie di browser
        $cookie = Cookie::forget('jwt_token');

        return response()->json([
            'message' => 'Berhasil logout'
        ])->withCookie($cookie);
    }

    public function loginParent(Request $request)
    {
        $siswa = Siswa::where('nisn', $request->nisn)->where('nis', $request->nis)->first();

        if (!$siswa) {
            return response()->json(['error' => 'NISN atau NIS tidak valid!'], 401);
        }

        $token = auth()->guard('siswa')->login($siswa);
        $cookie = cookie('jwt_token', $token, 60, null, null, false, true);

        return response()->json([
            'message' => 'Login Berhasil',
            'redirect' => route('parent.dashboard') // Pastikan nama route ini sama dengan di web.php
        ])->withCookie($cookie);
    }

    public function logoutParent()
    {
        try {
            if (auth()->guard('siswa')->check()) {
                auth()->guard('siswa')->logout();
            }
        } catch (Exception $e) {
            \Log::debug('Error logout parent: ' . $e->getMessage());
            \Log::debug('Error logout parent trace: ' . $e->getTraceAsString());
        }

        // Hancurkan Cookie di browser
        $cookie = Cookie::forget('jwt_token');

        return response()->json([
            'message' => 'Berhasil logout'
        ])->withCookie($cookie);
    }
}
