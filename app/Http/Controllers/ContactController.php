<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Menampilkan halaman Contact.
     */
    public function index()
    {
        return view('pages.contact');
    }

    /**
     * Menyimpan pesan dari halaman Contact maupun footer.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'] ?? 'Pesan dari halaman kontak',
            'message' => $validated['message'],
            'status' => 'baru',
        ]);

        $successMessage = 'Pesan berhasil dikirim. Terima kasih telah menghubungi IBEX Rainwear!';

        // Jika dikirim dari footer, tetap di halaman sebelumnya.
        if ($request->input('source') === 'footer') {
            return redirect()
                ->back()
                ->with('success', $successMessage);
        }

        // Perilaku halaman Contact tetap dipertahankan.
        return redirect()
            ->route('contact')
            ->with('success', $successMessage);
    }
}
