<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman register.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi member baru.
     */
    public function register(Request $request)
    {
        $request->validate(
            [
                'first_name' => [
                    'required',
                    'string',
                    'max:100',
                ],

                'last_name' => [
                    'required',
                    'string',
                    'max:100',
                ],

                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],

                'date_of_birth' => [
                    'required',
                    'date',
                ],

                'cell_phone' => [
                    'required',
                    'string',
                    'max:20',
                ],

                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                    'regex:/[A-Z]/',
                    'regex:/[a-z]/',
                    'regex:/[0-9]/',
                    'regex:/[^A-Za-z0-9]/',
                ],

                'advertisement_agreement' => [
                    'nullable',
                    'boolean',
                ],
            ],
            [
                'password.min' => 'Kata sandi harus memiliki minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
                'password.regex' => 'Kata sandi harus mengandung huruf besar, huruf kecil, angka, dan tanda baca/simbol.',
            ]
        );

        // Gabungkan nama depan dan nama belakang untuk kolom name lama.
        $fullName = trim(
            $request->first_name . ' ' . $request->last_name
        );

        // Buat user baru.
        $user = User::create([
            'name' => $fullName,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => $request->password,
            'date_of_birth' => $request->date_of_birth,
            'cell_phone' => $request->cell_phone,
            'advertisement_agreement' => $request->boolean('advertisement_agreement'),
            'role' => 'member',
            'total_spent' => 0,
            'agen_since' => null,
        ]);

        // Login otomatis setelah registrasi berhasil.
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard.member')
            ->with(
                'success',
                'Registrasi berhasil. Selamat datang di IBEX Member!'
            );
    }
}
