<?php

namespace App\Helpers\User;

use App\Helpers\Nivor;
use App\Http\Resources\UserResource;
use App\Models\UserModel;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;

/**
 * Helper khusus untuk authentifikasi pengguna
 *
 * @author Wahyu Agung <wahyuagung26@gmail.com>
 */
class AuthHelper extends Nivor
{

    
    /**
     * Proses validasi email dan password
     * jika terdaftar pada database dilanjutkan generate token JWT
     *
     * @param  string  $email
     * @param  string  $password
     * @return void
     */
    public static function login($email, $password)
    {
        try {
            $credentials = ['email' => $email, 'password' => $password];
            
            // Mencoba untuk mendapatkan token dengan kredensial yang diberikan
            if (! $token = JWTAuth::attempt($credentials)) {
                return [
                    'status' => false,
                    'error' => ['Kombinasi email dan password yang kamu masukkan salah'],
                ];
            }
    
            // Mendapatkan pengguna berdasarkan email setelah login
            $userModel = UserModel::where('email', $email)->first();
            $user = $userModel->role->name;
            // Cek role pengguna dan tentukan redirectTo default
            $redirectTo = '/home-siswa'; // Default untuk role selain Admin dan Teacher
            if ($user === 'Admin') {
                $redirectTo = '/'; // Arahkan ke dashboard Admin
            } elseif ($user === 'Teacher') {
                $redirectTo = '/home-guru'; // Arahkan ke halaman Guru
            }
    
            // Periksa apakah ada session redirectTo
            $redirectToAfterLogin = session('redirectTo', $redirectTo); // Ambil dari session, jika ada, kalau tidak pakai default    
            // Mengembalikan status berhasil login beserta token dan redirect route
            return [
                'status' => true,
                'data' => [
                    'token' => self::createNewToken($token),
                    'redirectTo' => $redirectToAfterLogin, // Redirect sesuai dengan session atau role
                ],
            ];
        } catch (JWTException $e) {
            return [
                'status' => false,
                'error' => ['Could not create token.'],
            ];
        }
    }
    
    /**
     * Get the token array structure.
     *
     * @param  string  $token
     * @return \Illuminate\Http\JsonResponse
     */
    protected static function createNewToken($token)
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'user' => new UserResource(auth()->user()),
        ];
    }

    public static function logout()
    {
        try {
            $token = JWTAuth::parseToken()->getToken();
            if (!$token) {
                return [
                    'status' => false,
                    'error' => ['Token not provided.'],
                ];
            }
    
            JWTAuth::invalidate($token);

            return [
                'status' => true,
                'message' => 'Logout Success!',
            ];
        } catch (TokenInvalidException $e) {
            return [
                'status' => false,
                'error' => ['Token is invalid. Could not log out.'],
            ];
        } catch (TokenExpiredException $e) {
            return [
                'status' => false,
                'error' => ['Token is expired. Please log in again.'],
            ];
        } catch (JWTException $e) {
            return [
                'status' => false,
                'error' => ['Could not log out due to an error with the token.'],
            ];
        }
    }
    
    
    
}
