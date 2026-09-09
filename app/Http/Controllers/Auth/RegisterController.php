<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman register
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }


    /**
     * Proses registrasi
     */
    public function register(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate([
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
            ],

            'advertisement_agreement' => [
                'nullable',
                'boolean',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | GABUNGKAN NAMA
        |--------------------------------------------------------------------------
        |
        | Kolom "name" masih wajib di database.
        | Jadi name dibuat otomatis dari first_name + last_name.
        |
        */

        $fullName = trim(
            $request->first_name . ' ' . $request->last_name
        );


        /*
        |--------------------------------------------------------------------------
        | BUAT USER
        |--------------------------------------------------------------------------
        */

        $user = User::create([

            // Kolom name lama di database
            'name' => $fullName,

            // Data nama
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,

            // Akun
            'email' => $request->email,
            'password' => $request->password,

            // Data pribadi
            'date_of_birth' => $request->date_of_birth,
            'cell_phone' => $request->cell_phone,

            // Persetujuan promo
            'advertisement_agreement' =>
                $request->boolean('advertisement_agreement'),

            // Semua user baru otomatis Member
            'role' => 'member',

            // Belum pernah belanja
            'total_spent' => 0,

            // Belum menjadi Agen
            'agen_since' => null,
        ]);


        /*
        |--------------------------------------------------------------------------
        | LOGIN OTOMATIS
        |--------------------------------------------------------------------------
        */

        Auth::login($user);

        $request->session()->regenerate();


        /*
        |--------------------------------------------------------------------------
        | MASUK DASHBOARD MEMBER
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('dashboard.member')
            ->with(
                'success',
                'Registrasi berhasil. Selamat datang di IBEX Member!'
            );
    }
}