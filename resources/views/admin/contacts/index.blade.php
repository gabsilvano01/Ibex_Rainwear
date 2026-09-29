@extends('admin.layouts.app')

@section('title', 'Contact')

@section('content')

<style>
    .contact-page {
        padding: 10px 4px 30px;
    }

    .contact-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }

    .contact-header h4 {
        margin: 0 0 5px;
        color: #222;
        font-size: 22px;
        font-weight: 600;
    }

    .contact-header p {
        margin: 0;
        color: #888;
        font-size: 13px;
    }

    .contact-total {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        background: #fff;
        color: #555;
        font-size: 12px;
    }

    .contact-card {
        overflow: hidden;
        border: 1px solid #e7e7e7;
        border-radius: 12px;
        background: #fff;
    }

    .contact-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .contact-table {
        width: 100%;
        min-width: 850px;
        margin: 0;
        border-collapse: collapse;
    }

    .contact-table th {
        padding: 14px 18px;
        border-bottom: 1px solid #e8e8e8;
        background: #fafafa;
        color: #777;
        font-size: 11px;
        font-weight: 600;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .3px;
        white-space: nowrap;
    }

    .contact-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f0f0f0;
        color: #333;
        font-size: 13px;
        vertical-align: middle;
    }

    .contact-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .contact-table tbody tr:hover {
        background: #fcfcfc;
    }

    .contact-number {
        width: 55px;
        color: #aaa !important;
    }

    .contact-name {
        color: #222;
        font-weight: 500;
        white-space: nowrap;
    }

    .contact-email {
        color: #777;
        font-size: 12px;
        white-space: nowrap;
    }

    .contact-subject {
        max-width: 240px;
        overflow: hidden;
        color: #444;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .contact-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 500;
        white-space: nowrap;
    }

    .contact-status.read {
        background: #f0f7f2;
        color: #477253;
    }

    .contact-status.unread {
        background: #fff7e8;
        color: #8a671f;
    }

    .contact-date {
        color: #999;
        font-size: 12px;
        white-space: nowrap;
    }

    .contact-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .contact-actions form {
        margin: 0;
    }

    .contact-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid #e3e3e3;
        border-radius: 7px;
        background: #fff;
        color: #555;
        text-decoration: none;
        cursor: pointer;
        transition: .15s ease;
    }

    .contact-action:hover {
        border-color: #ccc;
        background: #f7f7f7;
        color: #111;
    }

    .contact-action.delete:hover {
        border-color: #e7caca;
        background: #fff6f6;
        color: #c63d3d;
    }

    .contact-pagination {
        display: flex;
        justify-content: flex-end;
        padding: 14px 18px;
        border-top: 1px solid #eee;
    }

    .contact-pagination .pagination {
        margin: 0;
    }

    .contact-empty {
        padding: 70px 20px;
        text-align: center;
    }

    .contact-empty-icon {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #f6f6f6;
        color: #999;
        font-size: 23px;
    }

    .contact-empty h5 {
        margin: 0 0 5px;
        color: #333;
        font-size: 15px;
        font-weight: 600;
    }

    .contact-empty p {
        margin: 0;
        color: #999;
        font-size: 12px;
    }

    .contact-alert {
        margin-bottom: 18px;
        border: 0;
        border-radius: 8px;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .contact-page {
            padding: 5px 0 25px;
        }

        .contact-header {
            align-items: flex-start;
            gap: 15px;
        }

        .contact-header h4 {
            font-size: 19px;
        }

        .contact-header p {
            font-size: 12px;
        }

        .contact-total {
            padding: 7px 10px;
        }
    }
</style>

<div class="container-fluid contact-page">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show contact-alert" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger contact-alert" role="alert">
            <strong>Terdapat kesalahan:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="contact-header">
        <div>
            <h4>Contact Messages</h4>
            <p>Kelola pesan dari pelanggan IBEX Rainwear.</p>
        </div>

        <div class="contact-total">
            <i class="bi bi-envelope"></i>
            <span>{{ $contacts->total() }} Pesan</span>
        </div>
    </div>

    <div class="contact-card">

        @if($contacts->count())

            <div class="contact-table-wrap">
                <table class="contact-table">

                    <thead>
                        <tr>
                            <th width="55">#</th>
                            <th width="180">Nama</th>
                            <th width="220">Email</th>
                            <th>Subjek</th>
                            <th width="130">Status</th>
                            <th width="120">Tanggal</th>
                            <th width="90">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($contacts as $contact)
                            <tr>

                                <td class="contact-number">
                                    {{ $contacts->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="contact-name">
                                        {{ $contact->name }}
                                    </div>
                                </td>

                                <td>
                                    <div class="contact-email">
                                        {{ $contact->email }}
                                    </div>
                                </td>

                                <td>
                                    <div class="contact-subject">
                                        {{ $contact->subject ?? '-' }}
                                    </div>
                                </td>

                                <td>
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
                                </td>

                                <td>
                                    <span class="contact-date">
                                        {{ $contact->created_at->format('d M Y') }}
                                    </span>
                                </td>

                                <td>
                                    <div class="contact-actions">

                                        <a
                                            href="{{ route('admin.contacts.show', $contact->id) }}"
                                            class="contact-action"
                                            title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <form
                                            action="{{ route('admin.contacts.destroy', $contact->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="contact-action delete"
                                                title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            @if($contacts->hasPages())
                <div class="contact-pagination">
                    {{ $contacts->links() }}
                </div>
            @endif

        @else

            <div class="contact-empty">

                <div class="contact-empty-icon">
                    <i class="bi bi-envelope"></i>
                </div>

                <h5>Belum ada pesan</h5>

                <p>
                    Pesan dari pelanggan akan muncul di sini.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection