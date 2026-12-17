<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman registrasi.
     */
    public function showRegistrationForm()
    {
        $authRegister = HomepageSection::query()
            ->where('section_key', 'auth_register')
            ->where('is_active', true)
            ->first();

        return view('auth.register', compact('authRegister'));
    }

    /**
     * Proses registrasi member IBEX.
     */
    public function register(Request $request)
    {
        // VALIDASI DATA REGISTRASI
        $validated = $request->validate([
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
                'before_or_equal:today',
            ],

            'cell_phone' => [
                'required',
                'string',
                'max:20',
            ],

            // ALAMAT PENGIRIMAN
            'address' => [
                'required',
                'string',
                'max:2000',
            ],

            'city' => [
                'required',
                'string',
                'max:120',
            ],

            'province' => [
                'required',
                'string',
                'max:120',
            ],

            'postal_code' => [
                'required',
                'string',
                'max:20',
            ],

            // PASSWORD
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
        ], [
            'first_name.required' => 'Nama depan wajib diisi.',
            'last_name.required' => 'Nama belakang wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',

            'date_of_birth.required' => 'Tanggal lahir wajib diisi.',
            'date_of_birth.before_or_equal' => 'Tanggal lahir tidak valid.',

            'cell_phone.required' => 'Nomor HP wajib diisi.',

            'address.required' => 'Alamat lengkap wajib diisi.',
            'city.required' => 'Kota/Kabupaten wajib diisi.',
            'province.required' => 'Provinsi wajib diisi.',
            'postal_code.required' => 'Kode pos wajib diisi.',

            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
        ]);

        // GABUNGKAN NAMA DEPAN DAN BELAKANG
        $fullName = trim(
            $validated['first_name'] . ' ' . $validated['last_name']
        );

        // SIMPAN USER DAN ALAMAT PENGIRIMAN
        $user = User::create([

            // DATA PRIBADI
            'name' => $fullName,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => $validated['password'],

            'date_of_birth' => $validated['date_of_birth'],
            'cell_phone' => $validated['cell_phone'],

            // DATA ALAMAT PENGIRIMAN
            // Disimpan langsung ke tabel users
            'shipping_recipient_name' => $fullName,
            'shipping_phone' => $validated['cell_phone'],
            'shipping_address' => $validated['address'],
            'shipping_city' => $validated['city'],
            'shipping_province' => $validated['province'],
            'shipping_postal_code' => $validated['postal_code'],

            // PERSETUJUAN PROMO
            'advertisement_agreement' => $request->boolean(
                'advertisement_agreement'
            ),

            // ROLE DEFAULT
            'role' => 'customer',

            // DATA CUSTOMER DEFAULT
            'total_spent' => 0,
            'agen_since' => null,
        ]);

        // LOGIN OTOMATIS
        Auth::login($user);

        $request->session()->regenerate();

        // REDIRECT
        return redirect()
            ->route('home')
            ->with(
                'success',
                'Registrasi berhasil. Selamat datang di IBEX Member!'
            );
    }
}
