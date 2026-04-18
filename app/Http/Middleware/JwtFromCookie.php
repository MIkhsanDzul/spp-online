<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;
use Illuminate\Support\Facades\Cookie;
use App\Models\Siswa;
use App\Models\User;

class JwtFromCookie
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->cookie('jwt_token');

        // Tebakan awal untuk arah redirect jika token tidak ada
        $isOrangTuaUrl = $request->is('orang-tua') || $request->is('orang-tua/*');
        $loginRoute = $isOrangTuaUrl ? 'login-parent' : 'login.admin';

        if (!$token) {
            return $this->tolakAkses($request, $loginRoute, 'Silakan login terlebih dahulu.');
        }

        try {
            // 1. Baca Token secara paksa
            JWTAuth::setToken($token);
            $payload = JWTAuth::getPayload();

            // 2. Ambil ID/NISN dan Role dari Token
            $userId = $payload->get('sub');
            $role = $payload->get('role'); // Akan berisi "orangtua" jika dari portal siswa

            $user = null;

            // 3. PENCARIAN MANUAL (BYPASS JWT GUARDS)
            if ($role === 'orangtua' || $isOrangTuaUrl) {
                // Cari data di tabel siswas menggunakan NISN
                $user = Siswa::where('nisn', $userId)->first();
                
                if ($user) {
                    // Paksa Laravel mengenali siswa ini!
                    auth()->guard('siswa')->setUser($user);
                }
                $loginRoute = 'login-parent'; // Pastikan kalau gagal dilempar ke sini
                
            } else {
                // Cari data di tabel users (Admin) menggunakan ID
                $user = User::find($userId);
                
                if ($user) {
                    // Paksa Laravel mengenali admin ini!
                    auth()->setUser($user);
                }
                $loginRoute = 'login.admin'; // Pastikan kalau gagal dilempar ke sini
            }

            // 4. Jika datanya sudah dihapus dari database
            if (!$user) {
                return $this->tolakAkses($request, $loginRoute, 'Data pengguna tidak ditemukan di database.');
            }

        } catch (Exception $e) {
            // Jika token kedaluwarsa atau rusak
            return $this->tolakAkses($request, $loginRoute, 'Sesi Anda telah habis, silakan login kembali.');
        }

        // 5. Loloskan Request + Pasang Gembok Cache
        $response = $next($request);
        
        return $response->header('Cache-Control', 'nocache, no-store, max-age=0, must-revalidate')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
    }

    // Fungsi bantuan agar kode lebih rapi
    private function tolakAkses($request, $route, $pesan)
    {
        $cookie = Cookie::forget('jwt_token');
        
        if ($request->expectsJson()) {
            return response()->json(['error' => $pesan], 401)->withCookie($cookie);
        }
        return redirect()->route($route)->with('error', $pesan)->withCookie($cookie);
    }
}