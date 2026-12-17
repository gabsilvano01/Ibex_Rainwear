<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ContactReplyMail;
use App\Models\Contact;
use App\Models\ContactReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    /**
     * Menampilkan daftar pesan Contact.
     */
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);

        return view('admin.contacts.index', compact('contacts'));
    }

    /**
     * Menampilkan detail pesan dan riwayat balasan.
     */
    public function show(Contact $contact)
    {
        if (strtolower((string) $contact->status) !== 'dibaca') {
            $contact->update([
                'status' => 'dibaca',
            ]);
        }

        $contact->load([
            'replies' => function ($query) {
                $query->latest();
            },
        ]);

        return view('admin.contacts.show', compact('contact'));
    }

    /**
     * Memproses balasan email dari admin.
     */
    public function reply(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:10000'],
        ], [
            'subject.required' => 'Subjek balasan wajib diisi.',
            'subject.max' => 'Subjek balasan maksimal 255 karakter.',
            'message.required' => 'Isi balasan wajib diisi.',
            'message.max' => 'Isi balasan maksimal 10.000 karakter.',
        ]);

        if (!filter_var($contact->email, FILTER_VALIDATE_EMAIL)) {
            return back()
                ->withInput()
                ->with('error', 'Alamat email pelanggan tidak valid.');
        }

        $isLogMailer = config('mail.default') === 'log';

        try {
            Mail::to($contact->email)->send(
                new ContactReplyMail(
                    contactName: $contact->name,
                    replySubject: $validated['subject'],
                    replyMessage: $validated['message'],
                )
            );
        } catch (Throwable $exception) {
            Log::error('Gagal memproses balasan email kontak.', [
                'contact_id' => $contact->id,
                'recipient' => $contact->email,
                'error' => $exception->getMessage(),
            ]);

            ContactReply::create([
                'contact_id' => $contact->id,
                'recipient_email' => $contact->email,
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'delivery_status' => 'failed',
                'sent_at' => null,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Balasan gagal diproses. Periksa log Laravel untuk detail kesalahan.');
        }

        ContactReply::create([
            'contact_id' => $contact->id,
            'recipient_email' => $contact->email,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'delivery_status' => $isLogMailer ? 'logged' : 'sent',
            'sent_at' => $isLogMailer ? null : now(),
        ]);

        if ($isLogMailer) {
            return redirect()
                ->route('admin.contacts.show', $contact->id)
                ->with('success', 'Balasan berhasil dicatat di log pengujian. Email belum dikirim ke pelanggan.');
        }

        return redirect()
            ->route('admin.contacts.show', $contact->id)
            ->with('success', 'Email balasan berhasil dikirim.');
    }

    /**
     * Menghapus pesan Contact.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()
            ->route('admin.contacts.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}