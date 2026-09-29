@extends('admin.layouts.app')

@section('title', 'Detail Contact')

@section('content')

<style>
    .contact-detail-page {
        padding: 10px 4px 30px;
    }

    .contact-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }

    .contact-detail-header h4 {
        margin: 0 0 5px;
        color: #222;
        font-size: 22px;
        font-weight: 600;
    }

    .contact-detail-header p {
        margin: 0;
        color: #888;
        font-size: 13px;
    }

    .contact-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border: 1px solid #e3e3e3;
        border-radius: 8px;
        background: #fff;
        color: #444;
        font-size: 13px;
        text-decoration: none;
        transition: .15s ease;
    }

    .contact-back:hover {
        background: #f7f7f7;
        border-color: #d5d5d5;
        color: #111;
    }

    .contact-detail-card {
        height: 100%;
        border: 1px solid #e7e7e7;
        border-radius: 12px;
        background: #fff;
    }

    .contact-detail-card-body {
        padding: 25px;
    }

    .contact-section-title {
        margin: 0 0 24px;
        color: #222;
        font-size: 16px;
        font-weight: 600;
    }

    .contact-info-item {
        margin-bottom: 22px;
    }

    .contact-info-item:last-child {
        margin-bottom: 0;
    }

    .contact-label {
        display: block;
        margin-bottom: 5px;
        color: #999;
        font-size: 11px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .contact-value {
        color: #333;
        font-size: 14px;
    }

    .contact-value.name {
        color: #222;
        font-size: 17px;
        font-weight: 600;
    }

    .contact-email {
        color: #555;
        font-size: 14px;
        text-decoration: none;
    }

    .contact-email:hover {
        color: #111;
        text-decoration: underline;
    }

    .contact-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 500;
    }

    .contact-status.read {
        background: #f0f7f2;
        color: #477253;
    }

    .contact-status.unread {
        background: #fff7e8;
        color: #8a671f;
    }

    .contact-subject {
        margin-bottom: 22px;
    }

    .contact-subject-value {
        color: #222;
        font-size: 17px;
        font-weight: 600;
    }

    .contact-message-label {
        display: block;
        margin-bottom: 8px;
        color: #999;
        font-size: 11px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .contact-message {
        min-height: 210px;
        padding: 18px;
        border: 1px solid #eeeeee;
        border-radius: 9px;
        background: #fafafa;
        color: #444;
        font-size: 14px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .contact-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
        margin-top: 22px;
    }

    .contact-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 0 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
    }

    .contact-btn-dark {
        border: 1px solid #222;
        background: #222;
        color: #fff;
        text-decoration: none;
    }

    .contact-btn-dark:hover {
        background: #000;
        border-color: #000;
        color: #fff;
    }

    .contact-btn-delete {
        border: 1px solid #e0caca;
        background: #fff;
        color: #c63d3d;
    }

    .contact-btn-delete:hover {
        background: #fff6f6;
        border-color: #d9aaaa;
        color: #b52f2f;
    }

    @media (max-width: 768px) {
        .contact-detail-page {
            padding: 5px 0 25px;
        }

        .contact-detail-header {
            align-items: flex-start;
            gap: 15px;
        }

        .contact-detail-header h4 {
            font-size: 19px;
        }

        .contact-detail-header p {
            font-size: 12px;
        }

        .contact-detail-card-body {
            padding: 20px;
        }

        .contact-actions {
            justify-content: stretch;
            flex-direction: column;
        }

        .contact-actions .contact-btn,
        .contact-actions form {
            width: 100%;
        }

        .contact-actions form button {
            width: 100%;
        }
    }
</style>

<div class="container-fluid contact-detail-page">

    <div class="contact-detail-header">
        <div>
            <h4>Detail Pesan</h4>
            <p>Informasi pesan yang dikirim oleh pelanggan IBEX Rainwear.</p>
        </div>

        <a
            href="{{ route('admin.contacts.index') }}"
            class="contact-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="row g-3">

        <div class="col-lg-5">
            <div class="contact-detail-card">
                <div class="contact-detail-card-body">

                    <h5 class="contact-section-title">
                        Informasi Pengirim
                    </h5>

                    <div class="contact-info-item">
                        <span class="contact-label">Nama</span>
                        <div class="contact-value name">
                            {{ $contact->name }}
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <span class="contact-label">Email</span>
                        <a
                            href="mailto:{{ $contact->email }}"
                            class="contact-email">
                            {{ $contact->email }}
                        </a>
                    </div>

                    <div class="contact-info-item">
                        <span class="contact-label">Nomor Telepon</span>
                        <div class="contact-value">
                            {{ $contact->phone ?? '-' }}
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <span class="contact-label">Dikirim Pada</span>
                        <div class="contact-value">
                            {{ $contact->created_at->format('d F Y, H:i') }}
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <span class="contact-label">Status</span>

                        @if($contact->status)
                            <span class="contact-status read">
                                <i class="bi bi-check2"></i>
                                Sudah Dibaca
                            </span>
                        @else
                            <span class="contact-status unread">
                                <i class="bi bi-circle-fill" style="font-size: 5px;"></i>
                                Belum Dibaca
                            </span>
                        @endif
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="contact-detail-card">
                <div class="contact-detail-card-body">

                    <h5 class="contact-section-title">
                        Isi Pesan
                    </h5>

                    <div class="contact-subject">
                        <span class="contact-label">Subjek</span>

                        <div class="contact-subject-value">
                            {{ $contact->subject ?? 'Tanpa Subjek' }}
                        </div>
                    </div>

                    <div>
                        <span class="contact-message-label">Pesan</span>

                        <div class="contact-message">
                            {{ $contact->message }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="contact-actions">

        <a
            href="mailto:{{ $contact->email }}"
            class="contact-btn contact-btn-dark">
            <i class="bi bi-envelope"></i>
            Balas Email
        </a>

        <form
            action="{{ route('admin.contacts.destroy', $contact->id) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">

            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="contact-btn contact-btn-delete">
                <i class="bi bi-trash"></i>
                Hapus Pesan
            </button>

        </form>

    </div>

</div>

@endsection