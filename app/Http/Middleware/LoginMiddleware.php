<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;

class LoginMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next)
    // {
    //     // Mengecek apakah token valid dan user terautentikasi
    //     dd(JWTAuth::parseToken()->authenticate);
    //     try {
    //         if (!JWTAuth::parseToken()->authenticate()) {
    //             return redirect()->route('/login')->with('redirectTo', $request->fullUrl());
    //         }
    //     } catch (\Exception $e) {
    //         // Jika token tidak valid atau ada error lainnya
    //         return redirect()->route('login')->with('redirectTo', $request->fullUrl());
    //     }

    //     return $next($request);
    // }

    public function handle(Request $request, Closure $next)
    {
        try {
            if (!JWTAuth::parseToken()->authenticate()) {
                return response()->failed(['Token kadaluarsa']);
            }
        } catch (\Exception $e) {
            return response()->failed('Silahkan login');
        }
    
        return $next($request);
    }
}
    
