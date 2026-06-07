<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | Controller ini menangani registrasi user baru beserta validasinya.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     * Kita arahkan ke dashboard mahasiswa karena yang daftar pasti mahasiswa
     *
     * @var string
     */
    protected $redirectTo = '/mahasiswa/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            // 'confirmed' = harus ada field password_confirmation
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'mahasiswa', // SEMUA YANG REGISTER JADI MAHASISWA
        ]);

        // Langsung login setelah register
        // auth()->login($user); 
        // Sebenernya RegistersUsers trait udah auto login
        
        return $user;
    }

    /**
     * Override method registered()
     * Dipanggil SETELAH user berhasil register
     * Kita redirect manual ke dashboard mahasiswa
     */
    protected function registered(Request $request, $user)
    {
        // Redirect ke dashboard mahasiswa dengan pesan selamat datang
        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Selamat datang ' . $user->name . '! Akun mahasiswa berhasil dibuat.');
    }
}