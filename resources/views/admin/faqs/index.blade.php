@extends('admin.layouts.app')

@section('title', 'FAQ Management')

@section('content')

<div class="faq-page">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="faq-header">

        <div>
            <span class="faq-eyebrow">CONTENT MANAGEMENT</span>

            <h1>FAQ Management</h1>

            <p>
                Kelola pertanyaan dan jawaban yang ditampilkan
                pada halaman FAQ IBEX Rainwear.
            </p>
        </div>

        <a href="{{ route('admin.faqs.create') }}" class="btn-add-faq">
            <span>+</span>
            Add FAQ
        </a>

    </div>


    {{-- =========================================================
        SUCCESS MESSAGE
    ========================================================== --}}
    @if(session('success'))

        <div class="alert-success">
            <div class="alert-icon">✓</div>

            <div>
                <strong>Berhasil</strong>
                <span>{{ session('success') }}</span>
            </div>
        </div>

    @endif


    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="faq-stats">

        <div class="faq-stat-card">

            <div class="stat-content">
                <span>Total FAQ</span>

                <strong>
                    {{ \App\Models\FAQ::count() }}
                </strong>
            </div>

            <div class="stat-icon">
                ?
            </div>

        </div>


        <div class="faq-stat-card">

            <div class="stat-content">
                <span>Active</span>

                <strong>
                    {{ \App\Models\FAQ::where('status', true)->count() }}
                </strong>
            </div>

            <div class="stat-icon active">
                ✓
            </div>

        </div>


        <div class="faq-stat-card">

            <div class="stat-content">
                <span>Inactive</span>

                <strong>
                    {{ \App\Models\FAQ::where('status', false)->count() }}
                </strong>
            </div>

            <div class="stat-icon inactive">
                —
            </div>

        </div>

    </div>


    {{-- =========================================================
        MAIN CARD
    ========================================================== --}}
    <div class="faq-card">

        {{-- TOP TOOLBAR --}}
        <div class="faq-toolbar">

            <form
                action="{{ route('admin.faqs.index') }}"
                method="GET"
                class="faq-search-form"
            >

                <div class="search-wrapper">

                    <svg
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="M20 20L16.65 16.65"></path>
                    </svg>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search questions..."
                    >

                </div>


                <div class="status-filter">

                    <select name="status">

                        <option value="">
                            All Status
                        </option>

                        <option
                            value="1"
                            {{ request('status') === '1' ? 'selected' : '' }}
                        >
                            Active
                        </option>

                        <option
                            value="0"
                            {{ request('status') === '0' ? 'selected' : '' }}
                        >
                            Inactive
                        </option>

                    </select>

                </div>


                <button type="submit" class="btn-filter">
                    Filter
                </button>


                @if(request()->hasAny(['search', 'status']))

                    <a
                        href="{{ route('admin.faqs.index') }}"
                        class="btn-reset"
                    >
                        Reset
                    </a>

                @endif

            </form>

        </div>


        {{-- =====================================================
            TABLE
        ====================================================== --}}
        <div class="table-wrapper">

            <table class="faq-table">

                <thead>

                    <tr>

                        <th width="70">
                            #
                        </th>

                        <th>
                            QUESTION
                        </th>

                        <th>
                            ANSWER
                        </th>

                        <th width="120">
                            STATUS
                        </th>

                        <th width="100">
                            ORDER
                        </th>

                        <th width="120">
                            ACTION
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($faqs as $index => $faq)

                        <tr>

                            {{-- NUMBER --}}
                            <td>

                                <span class="row-number">
                                    {{ $faqs->firstItem() + $index }}
                                </span>

                            </td>


                            {{-- QUESTION --}}
                            <td>

                                <div class="question-cell">

                                    <strong>
                                        {{ $faq->question }}
                                    </strong>

                                </div>

                            </td>


                            {{-- ANSWER --}}
                            <td>

                                <div class="answer-cell">

                                    {{ \Illuminate\Support\Str::limit(
                                        strip_tags($faq->answer),
                                        100
                                    ) }}

                                </div>

                            </td>


                            {{-- STATUS --}}
                            <td>

                                @if($faq->status)

                                    <span class="status-badge active">
                                        <span></span>
                                        Active
                                    </span>

                                @else

                                    <span class="status-badge inactive">
                                        <span></span>
                                        Inactive
                                    </span>

                                @endif

                            </td>


                            {{-- SORT ORDER --}}
                            <td>

                                <span class="order-number">
                                    {{ $faq->sort_order }}
                                </span>

                            </td>


                            {{-- ACTION --}}
                            <td>

                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.faqs.edit', $faq) }}"
                                        class="action-btn edit"
                                        title="Edit FAQ"
                                    >
                                        <svg
                                            width="16"
                                            height="16"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                d="M12 20h9"
                                            ></path>

                                            <path
                                                d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"
                                            ></path>
                                        </svg>
                                    </a>


                                    <form
                                        action="{{ route('admin.faqs.destroy', $faq) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus FAQ ini?');"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn delete"
                                            title="Delete FAQ"
                                        >

                                            <svg
                                                width="16"
                                                height="16"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                            >
                                                <polyline
                                                    points="3 6 5 6 21 6"
                                                ></polyline>

                                                <path
                                                    d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6"
                                                ></path>

                                                <path
                                                    d="M10 11v6"
                                                ></path>

                                                <path
                                                    d="M14 11v6"
                                                ></path>

                                                <path
                                                    d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"
                                                ></path>
                                            </svg>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="empty-state"
                            >

                                <div class="empty-icon">
                                    ?
                                </div>

                                <h3>
                                    Belum ada FAQ
                                </h3>

                                <p>
                                    Tambahkan pertanyaan dan jawaban
                                    pertama untuk website IBEX Rainwear.
                                </p>

                                <a
                                    href="{{ route('admin.faqs.create') }}"
                                    class="btn-empty-add"
                                >
                                    + Add FAQ
                                </a>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================================
            PAGINATION
        ====================================================== --}}
        @if($faqs->hasPages())

            <div class="pagination-wrapper">

                <div class="pagination-info">

                    Showing
                    <strong>{{ $faqs->firstItem() }}</strong>
                    -
                    <strong>{{ $faqs->lastItem() }}</strong>
                    of
                    <strong>{{ $faqs->total() }}</strong>
                    FAQ

                </div>


                <div class="pagination">

                    {{ $faqs->links() }}

                </div>

            </div>

        @endif

    </div>

</div>


{{-- =============================================================
    STYLE
============================================================= --}}
<style>

    .faq-page {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        padding: 10px 4px 40px;
    }


    /* HEADER */

    .faq-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 28px;
    }

    .faq-eyebrow {
        display: block;
        margin-bottom: 8px;
        color: #a10000;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.8px;
    }

    .faq-header h1 {
        margin: 0;
        color: #171717;
        font-size: 30px;
        line-height: 1.2;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .faq-header p {
        margin: 9px 0 0;
        color: #777;
        font-size: 14px;
        line-height: 1.6;
    }


    /* ADD BUTTON */

    .btn-add-faq {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 43px;
        padding: 0 18px;
        border-radius: 9px;
        background: #a60000;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
        box-shadow: 0 5px 14px rgba(166, 0, 0, .12);
    }

    .btn-add-faq:hover {
        background: #870000;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-add-faq span {
        font-size: 20px;
        font-weight: 400;
        line-height: 1;
    }


    /* SUCCESS */

    .alert-success {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
        padding: 13px 16px;
        border: 1px solid #d9eadc;
        border-radius: 10px;
        background: #f4faf5;
        color: #245b2b;
    }

    .alert-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        border-radius: 50%;
        background: #dff0e2;
        font-size: 14px;
        font-weight: 700;
    }

    .alert-success strong {
        display: block;
        font-size: 13px;
    }

    .alert-success span {
        display: block;
        margin-top: 2px;
        font-size: 12px;
        color: #5c7b61;
    }


    /* STATS */

    .faq-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    .faq-stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 105px;
        padding: 20px 22px;
        border: 1px solid #e9e9e9;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .035);
    }

    .stat-content span {
        display: block;
        margin-bottom: 7px;
        color: #888;
        font-size: 12px;
        font-weight: 500;
    }

    .stat-content strong {
        color: #171717;
        font-size: 25px;
        line-height: 1;
        font-weight: 700;
    }

    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        border-radius: 11px;
        background: #f8eeee;
        color: #a60000;
        font-size: 18px;
        font-weight: 700;
    }

    .stat-icon.active {
        background: #edf8f0;
        color: #27813b;
    }

    .stat-icon.inactive {
        background: #f3f3f3;
        color: #888;
    }


    /* MAIN CARD */

    .faq-card {
        overflow: hidden;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(0, 0, 0, .035);
    }


    /* TOOLBAR */

    .faq-toolbar {
        padding: 18px 20px;
        border-bottom: 1px solid #ededed;
        background: #fff;
    }

    .faq-search-form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-wrapper {
        position: relative;
        flex: 1;
        min-width: 230px;
    }

    .search-wrapper svg {
        position: absolute;
        top: 50%;
        left: 13px;
        transform: translateY(-50%);
        color: #999;
    }

    .search-wrapper input {
        width: 100%;
        height: 42px;
        padding: 0 14px 0 40px;
        border: 1px solid #dedede;
        border-radius: 8px;
        outline: none;
        color: #222;
        background: #fff;
        font-size: 13px;
        transition: .2s ease;
    }

    .search-wrapper input:focus {
        border-color: #a60000;
        box-shadow: 0 0 0 3px rgba(166, 0, 0, .07);
    }

    .status-filter select {
        height: 42px;
        min-width: 135px;
        padding: 0 35px 0 13px;
        border: 1px solid #dedede;
        border-radius: 8px;
        outline: none;
        color: #444;
        background: #fff;
        font-size: 13px;
        cursor: pointer;
    }

    .btn-filter,
    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        padding: 0 17px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-filter {
        border: 0;
        background: #202020;
        color: #fff;
    }

    .btn-filter:hover {
        background: #000;
    }

    .btn-reset {
        border: 1px solid #ddd;
        background: #fff;
        color: #555;
    }

    .btn-reset:hover {
        border-color: #bbb;
        color: #222;
    }


    /* TABLE */

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .faq-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .faq-table thead {
        background: #fafafa;
    }

    .faq-table th {
        padding: 14px 18px;
        border-bottom: 1px solid #e9e9e9;
        color: #858585;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .8px;
        text-align: left;
        white-space: nowrap;
    }

    .faq-table td {
        padding: 17px 18px;
        border-bottom: 1px solid #eeeeee;
        vertical-align: middle;
    }

    .faq-table tbody tr {
        transition: background .15s ease;
    }

    .faq-table tbody tr:hover {
        background: #fcfcfc;
    }

    .row-number {
        color: #999;
        font-size: 12px;
        font-weight: 600;
    }

    .question-cell strong {
        display: block;
        max-width: 330px;
        color: #252525;
        font-size: 13px;
        line-height: 1.5;
        font-weight: 600;
    }

    .answer-cell {
        max-width: 390px;
        overflow: hidden;
        color: #858585;
        font-size: 12px;
        line-height: 1.55;
        text-overflow: ellipsis;
    }


    /* STATUS */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-badge span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .status-badge.active {
        background: #edf8f0;
        color: #28783a;
    }

    .status-badge.active span {
        background: #36a34a;
    }

    .status-badge.inactive {
        background: #f2f2f2;
        color: #777;
    }

    .status-badge.inactive span {
        background: #999;
    }


    /* ORDER */

    .order-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 28px;
        padding: 0 8px;
        border-radius: 7px;
        background: #f6f6f6;
        color: #555;
        font-size: 12px;
        font-weight: 600;
    }


    /* ACTION */

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .action-buttons form {
        margin: 0;
    }

    .action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        padding: 0;
        border: 1px solid #e3e3e3;
        border-radius: 8px;
        background: #fff;
        cursor: pointer;
        transition: .18s ease;
    }

    .action-btn.edit {
        color: #555;
    }

    .action-btn.edit:hover {
        border-color: #bbb;
        background: #f7f7f7;
        color: #111;
    }

    .action-btn.delete {
        color: #b42323;
    }

    .action-btn.delete:hover {
        border-color: #e3baba;
        background: #fff5f5;
    }


    /* EMPTY */

    .empty-state {
        padding: 70px 20px !important;
        text-align: center;
    }

    .empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 55px;
        height: 55px;
        margin: 0 auto 15px;
        border-radius: 14px;
        background: #f7eeee;
        color: #a60000;
        font-size: 22px;
        font-weight: 700;
    }

    .empty-state h3 {
        margin: 0;
        color: #222;
        font-size: 16px;
    }

    .empty-state p {
        max-width: 390px;
        margin: 7px auto 18px;
        color: #888;
        font-size: 12px;
        line-height: 1.6;
    }

    .btn-empty-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 0 15px;
        border-radius: 8px;
        background: #a60000;
        color: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }


    /* PAGINATION */

    .pagination-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 17px 20px;
    }

    .pagination-info {
        color: #888;
        font-size: 12px;
    }

    .pagination-info strong {
        color: #444;
    }

    .pagination {
        display: flex;
        align-items: center;
    }

    .pagination nav {
        display: flex;
    }

    .pagination svg {
        width: 15px;
        height: 15px;
    }

    .pagination span,
    .pagination a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        margin-left: 4px;
        padding: 0 8px;
        border: 1px solid #e3e3e3;
        border-radius: 7px;
        color: #555;
        background: #fff;
        font-size: 12px;
        text-decoration: none;
    }

    .pagination a:hover {
        border-color: #bbb;
        background: #fafafa;
    }

    .pagination span[aria-current="page"] {
        border-color: #a60000;
        background: #a60000;
        color: #fff;
    }


    /* RESPONSIVE */

    @media (max-width: 900px) {

        .faq-stats {
            grid-template-columns: 1fr;
        }

        .faq-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .btn-add-faq {
            width: 100%;
        }

        .faq-search-form {
            align-items: stretch;
            flex-direction: column;
        }

        .search-wrapper,
        .status-filter,
        .status-filter select,
        .btn-filter,
        .btn-reset {
            width: 100%;
        }

        .pagination-wrapper {
            align-items: flex-start;
            flex-direction: column;
        }

    }

</style>

@endsection