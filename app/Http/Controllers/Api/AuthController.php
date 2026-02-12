<?php

namespace App\Http\Controllers\Api;

use App\Helpers\User\AuthHelper;
use App\Http\Requests\AuthRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    /**
     * Method untuk handle proses login & generate token JWT
     *
     * @author Wahyu Agung <wahyuagung26@email.com>
     *
     * @return void
     */
    public function login(AuthRequest $request)
    {
        /**
         * Menampilkan pesan error ketika validasi gagal
         * pengaturan validasi bisa dilihat pada class app/Http/request/User/UpdateRequest
         */
        if (isset($request->validator) && $request->validator->fails()) {
            return response()->failed($request->validator->errors(), 422);
        }
    
        $key = 'login-attempt:' . $request->ip();
        $attempts = RateLimiter::attempts($key);
    
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $waitTime = ($attempts - 5 + 1) * 30;
            RateLimiter::hit($key, $waitTime);
            return response()->failed([
                'message' => 'Terlalu banyak percobaan, coba lagi nanti.',
                'retry_after' => $waitTime,
            ], 429);
        }
    
        $credentials = $request->only('email', 'password');
        $login = AuthHelper::login($credentials['email'], $credentials['password']);
    
        if (!$login['status']) {
            RateLimiter::hit($key, 30);
            return response()->failed($login['error'], 422);
        }
    
        RateLimiter::clear($key);
        return response()->success($login['data']);
    }

    /**
     * Mengambil profile user yang sedang login
     *
     * @return void
     */
    public function profile()
    {
        return response()->success(new UserResource(auth()->user()));
    }

    /**
     * Mengambil profile user yang sedang login
     *
     * @return void
     */
    public function logout()
    {

        $logout = AuthHelper::logout();

        if (! $logout['status']) {
            return response()->failed($logout['error'], 422);
        }

        return response()->success([], 'Logout Success !');

    }
}
