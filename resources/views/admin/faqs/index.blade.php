
@extends('admin.layouts.app')

@section('title', 'FAQ Management')

@section('content')
<div class="ibex-faq-page">

    {{-- PAGE HEADER --}}
    <div class="faq-page-header">
        <div class="faq-heading">
            <div class="faq-breadcrumb">
                <span>Content Management</span>
                <span class="breadcrumb-divider">/</span>
                <span>FAQ</span>
            </div>

            <h1>FAQ Management</h1>
            <p>Kelola pertanyaan dan jawaban untuk pelanggan IBEX Rainwear.</p>
        </div>

        <a href="{{ route('admin.faqs.create') }}" class="faq-primary-button">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            <span>Add New FAQ</span>
        </a>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="faq-alert faq-alert-success" role="status">
            <span class="faq-alert-icon">✓</span>
            <div>
                <strong>Berhasil</strong>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="faq-alert faq-alert-error" role="alert">
            <span class="faq-alert-icon">!</span>
            <div>
                <strong>Terjadi kesalahan</strong>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- STATISTICS --}}
    <div class="faq-stat-grid">
        <article class="faq-stat-card">
            <div class="faq-stat-information">
                <span class="faq-stat-label">Total FAQ</span>
                <strong class="faq-stat-number">
                    {{ \App\Models\FAQ::count() }}
                </strong>
                <span class="faq-stat-description">Seluruh pertanyaan tersimpan</span>
            </div>

            <div class="faq-stat-icon faq-icon-red">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3"/>
                    <path d="M12 17h.01"/>
                    <circle cx="12" cy="12" r="9"/>
                </svg>
            </div>
        </article>

        <article class="faq-stat-card">
            <div class="faq-stat-information">
                <span class="faq-stat-label">FAQ Aktif</span>
                <strong class="faq-stat-number">
                    {{ \App\Models\FAQ::where('status', true)->count() }}
                </strong>
                <span class="faq-stat-description">Ditampilkan kepada pelanggan</span>
            </div>

            <div class="faq-stat-icon faq-icon-green">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m5 12 4 4L19 6"/>
                </svg>
            </div>
        </article>

        <article class="faq-stat-card">
            <div class="faq-stat-information">
                <span class="faq-stat-label">FAQ Nonaktif</span>
                <strong class="faq-stat-number">
                    {{ \App\Models\FAQ::where('status', false)->count() }}
                </strong>
                <span class="faq-stat-description">Tidak ditampilkan di frontend</span>
            </div>

            <div class="faq-stat-icon faq-icon-gray">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12h14"/>
                    <circle cx="12" cy="12" r="9"/>
                </svg>
            </div>
        </article>
    </div>

    {{-- MAIN CONTENT --}}
    <section class="faq-content-card">

        <div class="faq-content-heading">
            <div>
                <h2>Daftar Pertanyaan</h2>
                <p>Kelola informasi yang sering ditanyakan pelanggan.</p>
            </div>

            <span class="faq-total-pill">
                {{ $faqs->total() }} data
            </span>
        </div>

        {{-- SEARCH AND FILTER --}}
        <div class="faq-filter-panel">
            <form
                action="{{ route('admin.faqs.index') }}"
                method="GET"
                class="faq-filter-form"
            >
                <label class="faq-search-box">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>
                    </svg>

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari pertanyaan FAQ..."
                        aria-label="Cari pertanyaan FAQ"
                    >
                </label>

                <label class="faq-status-select">
                    <span class="faq-filter-label">Status</span>

                    <select name="status" aria-label="Filter status FAQ">
                        <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>
                            Semua Status
                        </option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </label>

                <button type="submit" class="faq-filter-button">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 5h16M7 12h10m-7 7h4"/>
                    </svg>
                    Filter
                </button>

                @if(request()->hasAny(['search', 'status']))
                    <a
                        href="{{ route('admin.faqs.index') }}"
                        class="faq-reset-button"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- TABLE --}}
        <div class="faq-table-scroll">
            <table class="faq-table">
                <thead>
                    <tr>
                        <th class="faq-column-number">NO.</th>
                        <th>PERTANYAAN</th>
                        <th>JAWABAN</th>
                        <th>STATUS</th>
                        <th>URUTAN</th>
                        <th class="faq-column-action">AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($faqs as $index => $faq)
                        <tr>
                            <td>
                                <span class="faq-row-number">
                                    {{ ($faqs->firstItem() ?? 1) + $index }}
                                </span>
                            </td>

                            <td>
                                <div class="faq-question-cell">
                                    <span class="faq-question-marker"></span>
                                    <div>
                                        <strong>{{ $faq->question }}</strong>
                                        <small>
                                            FAQ ID: {{ $faq->id }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <p class="faq-answer-preview">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($faq->answer), 105) }}
                                </p>
                            </td>

                            <td>
                                @if($faq->status)
                                    <span class="faq-status-badge faq-status-active">
                                        <span></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="faq-status-badge faq-status-inactive">
                                        <span></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="faq-order-value">
                                    {{ $faq->sort_order ?? 0 }}
                                </span>
                            </td>

                            <td>
                                <div class="faq-row-actions">
                                    <a
                                        href="{{ route('admin.faqs.edit', $faq) }}"
                                        class="faq-action-button faq-edit-button"
                                        title="Edit FAQ"
                                        aria-label="Edit FAQ {{ $faq->question }}"
                                    >
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 20h9"/>
                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                        </svg>
                                    </a>

                                    <form
                                        action="{{ route('admin.faqs.destroy', $faq) }}"
                                        method="POST"
                                        class="faq-delete-form"
                                        onsubmit="return confirm('Yakin ingin menghapus FAQ ini? Tindakan ini tidak dapat dibatalkan.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="faq-action-button faq-delete-button"
                                            title="Hapus FAQ"
                                            aria-label="Hapus FAQ {{ $faq->question }}"
                                        >
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M3 6h18"/>
                                                <path d="M8 6V4h8v2"/>
                                                <path d="m19 6-1 14H6L5 6"/>
                                                <path d="M10 11v5m4-5v5"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="faq-empty-cell">
                                <div class="faq-empty-state">
                                    <div class="faq-empty-icon">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3"/>
                                            <path d="M12 17h.01"/>
                                            <circle cx="12" cy="12" r="9"/>
                                        </svg>
                                    </div>

                                    <h3>
                                        @if(request()->hasAny(['search', 'status']))
                                            FAQ tidak ditemukan
                                        @else
                                            Belum ada FAQ
                                        @endif
                                    </h3>

                                    <p>
                                        @if(request()->hasAny(['search', 'status']))
                                            Coba ubah kata kunci pencarian atau filter status.
                                        @else
                                            Mulai tambahkan pertanyaan dan jawaban untuk membantu pelanggan IBEX Rainwear.
                                        @endif
                                    </p>

                                    @if(request()->hasAny(['search', 'status']))
                                        <a
                                            href="{{ route('admin.faqs.index') }}"
                                            class="faq-empty-button faq-empty-secondary"
                                        >
                                            Reset Filter
                                        </a>
                                    @else
                                        <a
                                            href="{{ route('admin.faqs.create') }}"
                                            class="faq-empty-button"
                                        >
                                            + Tambah FAQ Pertama
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($faqs->hasPages())
            <div class="faq-pagination-panel">
                <div class="faq-pagination-information">
                    Menampilkan
                    <strong>{{ $faqs->firstItem() }}</strong>
                    –
                    <strong>{{ $faqs->lastItem() }}</strong>
                    dari
                    <strong>{{ $faqs->total() }}</strong>
                    FAQ
                </div>

                <div class="faq-pagination-links">
                    {{ $faqs->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    </section>

    {{-- MANAGEMENT NOTE --}}
    <div class="faq-management-note">
        <div class="faq-note-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v5m0-8h.01"/>
            </svg>
        </div>

        <div>
            <strong>Informasi pengelolaan FAQ</strong>
            <p>
                FAQ berstatus aktif dapat ditampilkan di frontend sesuai dengan
                implementasi halaman FAQ website. Gunakan urutan tampilan untuk
                mengatur prioritas pertanyaan.
            </p>
        </div>
    </div>
</div>

<style>
/* =========================================================
   IBEX FAQ MANAGEMENT
   Semua selector dibatasi pada halaman FAQ agar tidak
   mengganggu tampilan halaman admin lainnya.
========================================================= */

.ibex-faq-page {
    --faq-red: #a60000;
    --faq-red-dark: #850000;
    --faq-text: #202124;
    --faq-muted: #777b84;
    --faq-border: #e9e9ec;
    --faq-surface: #ffffff;
    width: 100%;
    max-width: 1600px;
    margin: 0 auto;
    padding: 8px 4px 34px;
    color: var(--faq-text);
    font-family: inherit;
    box-sizing: border-box;
}

.ibex-faq-page *,
.ibex-faq-page *::before,
.ibex-faq-page *::after {
    box-sizing: border-box;
}

.ibex-faq-page svg {
    width: 20px;
    height: 20px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* HEADER */

.ibex-faq-page .faq-page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 24px;
    margin-bottom: 27px;
}

.ibex-faq-page .faq-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 9px;
    margin-bottom: 10px;
    color: #92949a;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .3px;
}

.ibex-faq-page .breadcrumb-divider {
    color: #c7c7cb;
}

.ibex-faq-page .faq-breadcrumb span:last-child {
    color: var(--faq-red);
}

.ibex-faq-page .faq-heading h1 {
    margin: 0;
    color: #191a1d;
    font-size: clamp(25px, 2.1vw, 31px);
    font-weight: 750;
    line-height: 1.25;
    letter-spacing: -.7px;
}

.ibex-faq-page .faq-heading p {
    margin: 9px 0 0;
    color: var(--faq-muted);
    font-size: 13px;
    line-height: 1.7;
}

.ibex-faq-page .faq-primary-button {
    display: inline-flex;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 44px;
    padding: 0 19px;
    border: 1px solid var(--faq-red);
    border-radius: 9px;
    background: var(--faq-red);
    box-shadow: 0 5px 13px rgba(166, 0, 0, .12);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
}

.ibex-faq-page .faq-primary-button svg {
    width: 17px;
    height: 17px;
}

.ibex-faq-page .faq-primary-button:hover {
    transform: translateY(-1px);
    background: var(--faq-red-dark);
    box-shadow: 0 7px 16px rgba(166, 0, 0, .18);
    color: #fff;
}

/* ALERTS */

.ibex-faq-page .faq-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 20px;
    padding: 14px 16px;
    border: 1px solid;
    border-radius: 10px;
}

.ibex-faq-page .faq-alert-success {
    border-color: #d7eadc;
    background: #f4faf5;
    color: #246b39;
}

.ibex-faq-page .faq-alert-error {
    border-color: #f0d1d1;
    background: #fff6f6;
    color: #9d2929;
}

.ibex-faq-page .faq-alert-icon {
    display: inline-flex;
    flex: 0 0 28px;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .8);
    font-size: 14px;
    font-weight: 800;
}

.ibex-faq-page .faq-alert strong {
    display: block;
    margin-bottom: 3px;
    font-size: 12px;
}

.ibex-faq-page .faq-alert p {
    margin: 0;
    font-size: 12px;
    line-height: 1.6;
}

/* STATISTICS */

.ibex-faq-page .faq-stat-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 23px;
}

.ibex-faq-page .faq-stat-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    min-width: 0;
    min-height: 130px;
    padding: 22px 23px;
    border: 1px solid var(--faq-border);
    border-radius: 13px;
    background: var(--faq-surface);
    box-shadow: 0 3px 13px rgba(18, 18, 18, .025);
    transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
}

.ibex-faq-page .faq-stat-card:hover {
    transform: translateY(-2px);
    border-color: #dedee2;
    box-shadow: 0 7px 20px rgba(18, 18, 18, .045);
}

.ibex-faq-page .faq-stat-information {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.ibex-faq-page .faq-stat-label {
    margin-bottom: 11px;
    color: #737780;
    font-size: 12px;
    font-weight: 600;
}

.ibex-faq-page .faq-stat-number {
    color: #202124;
    font-size: 30px;
    font-weight: 750;
    line-height: 1;
    letter-spacing: -.8px;
}

.ibex-faq-page .faq-stat-description {
    margin-top: 10px;
    color: #9698a0;
    font-size: 10px;
    line-height: 1.5;
}

.ibex-faq-page .faq-stat-icon {
    display: flex;
    flex: 0 0 47px;
    align-items: center;
    justify-content: center;
    width: 47px;
    height: 47px;
    border-radius: 12px;
}

.ibex-faq-page .faq-stat-icon svg {
    width: 23px;
    height: 23px;
}

.ibex-faq-page .faq-icon-red {
    background: #fff0f0;
    color: var(--faq-red);
}

.ibex-faq-page .faq-icon-green {
    background: #edf8f0;
    color: #238246;
}

.ibex-faq-page .faq-icon-gray {
    background: #f1f2f4;
    color: #777b84;
}

/* MAIN CARD */

.ibex-faq-page .faq-content-card {
    overflow: hidden;
    border: 1px solid var(--faq-border);
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 4px 17px rgba(18, 18, 18, .025);
}

.ibex-faq-page .faq-content-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 23px 23px 20px;
}

.ibex-faq-page .faq-content-heading h2 {
    margin: 0;
    color: #222327;
    font-size: 16px;
    font-weight: 750;
    letter-spacing: -.2px;
}

.ibex-faq-page .faq-content-heading p {
    margin: 6px 0 0;
    color: #8b8d94;
    font-size: 11px;
    line-height: 1.6;
}

.ibex-faq-page .faq-total-pill {
    display: inline-flex;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    min-height: 28px;
    padding: 0 10px;
    border: 1px solid #ededf0;
    border-radius: 7px;
    background: #fafafa;
    color: #6c6e75;
    font-size: 10px;
    font-weight: 700;
}

/* FILTER */

.ibex-faq-page .faq-filter-panel {
    padding: 15px 23px;
    border-top: 1px solid #f0f0f2;
    border-bottom: 1px solid #ededf0;
    background: #fcfcfd;
}

.ibex-faq-page .faq-filter-form {
    display: flex;
    align-items: flex-end;
    gap: 10px;
    flex-wrap: wrap;
}

.ibex-faq-page .faq-search-box {
    position: relative;
    display: flex;
    flex: 1 1 250px;
    align-items: center;
    min-width: 0;
}

.ibex-faq-page .faq-search-box svg {
    position: absolute;
    left: 13px;
    width: 17px;
    height: 17px;
    color: #9b9da4;
    pointer-events: none;
}

.ibex-faq-page .faq-search-box input {
    width: 100%;
    height: 41px;
    padding: 0 13px 0 39px;
    border: 1px solid #e0e1e5;
    border-radius: 8px;
    outline: none;
    background: #fff;
    color: #292a2e;
    font-family: inherit;
    font-size: 12px;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.ibex-faq-page .faq-search-box input::placeholder {
    color: #a1a2a9;
}

.ibex-faq-page .faq-search-box input:focus,
.ibex-faq-page .faq-status-select select:focus {
    border-color: var(--faq-red);
    box-shadow: 0 0 0 3px rgba(166, 0, 0, .07);
}

.ibex-faq-page .faq-status-select {
    display: flex;
    flex: 0 0 155px;
    flex-direction: column;
    gap: 5px;
}

.ibex-faq-page .faq-filter-label {
    color: #777981;
    font-size: 10px;
    font-weight: 700;
}

.ibex-faq-page .faq-status-select select {
    width: 100%;
    height: 41px;
    padding: 0 11px;
    border: 1px solid #e0e1e5;
    border-radius: 8px;
    outline: none;
    background: #fff;
    color: #41434a;
    font-family: inherit;
    font-size: 12px;
    cursor: pointer;
}

.ibex-faq-page .faq-filter-button,
.ibex-faq-page .faq-reset-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 41px;
    padding: 0 15px;
    border: 1px solid #dedfe3;
    border-radius: 8px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: background .2s ease, border-color .2s ease;
}

.ibex-faq-page .faq-filter-button {
    border-color: #25262a;
    background: #25262a;
    color: #fff;
}

.ibex-faq-page .faq-filter-button svg {
    width: 16px;
    height: 16px;
}

.ibex-faq-page .faq-filter-button:hover {
    border-color: #000;
    background: #000;
}

.ibex-faq-page .faq-reset-button {
    background: #fff;
    color: #666871;
}

.ibex-faq-page .faq-reset-button:hover {
    border-color: #c7c8ce;
    background: #f6f6f7;
    color: #222;
}

/* TABLE */

.ibex-faq-page .faq-table-scroll {
    width: 100%;
    overflow-x: auto;
}

.ibex-faq-page .faq-table {
    width: 100%;
    min-width: 850px;
    border-collapse: separate;
    border-spacing: 0;
    text-align: left;
}

.ibex-faq-page .faq-table thead {
    background: #f8f8fa;
}

.ibex-faq-page .faq-table th {
    height: 44px;
    padding: 12px 17px;
    border-bottom: 1px solid #e9e9ed;
    color: #858790;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .8px;
    white-space: nowrap;
}

.ibex-faq-page .faq-table td {
    padding: 17px;
    border-bottom: 1px solid #f0f0f2;
    vertical-align: middle;
}

.ibex-faq-page .faq-table tbody tr {
    background: #fff;
    transition: background .15s ease;
}

.ibex-faq-page .faq-table tbody tr:hover {
    background: #fdfbfb;
}

.ibex-faq-page .faq-table tbody tr:last-child td {
    border-bottom: 0;
}

.ibex-faq-page .faq-column-number {
    width: 68px;
}

.ibex-faq-page .faq-column-action {
    width: 105px;
}

.ibex-faq-page .faq-row-number {
    color: #999ba2;
    font-size: 11px;
    font-weight: 700;
}

.ibex-faq-page .faq-question-cell {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    min-width: 185px;
    max-width: 330px;
}

.ibex-faq-page .faq-question-marker {
    flex: 0 0 7px;
    width: 7px;
    height: 7px;
    margin-top: 5px;
    border-radius: 50%;
    background: var(--faq-red);
}

.ibex-faq-page .faq-question-cell strong {
    display: block;
    color: #28292d;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.ibex-faq-page .faq-question-cell small {
    display: block;
    margin-top: 5px;
    color: #a0a1a8;
    font-size: 9px;
}

.ibex-faq-page .faq-answer-preview {
    display: -webkit-box;
    max-width: 310px;
    margin: 0;
    overflow: hidden;
    color: #777982;
    font-size: 11px;
    line-height: 1.7;
    overflow-wrap: anywhere;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
}

/* STATUS BADGES */

.ibex-faq-page .faq-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.ibex-faq-page .faq-status-badge > span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.ibex-faq-page .faq-status-active {
    background: #edf8f0;
    color: #24783e;
}

.ibex-faq-page .faq-status-active > span {
    background: #2b9b50;
}

.ibex-faq-page .faq-status-inactive {
    background: #f0f0f2;
    color: #777982;
}

.ibex-faq-page .faq-status-inactive > span {
    background: #92949b;
}

.ibex-faq-page .faq-order-value {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 31px;
    min-height: 28px;
    padding: 0 8px;
    border: 1px solid #eeeeef;
    border-radius: 7px;
    background: #fafafa;
    color: #55575e;
    font-size: 11px;
    font-weight: 700;
}

/* ROW ACTIONS */

.ibex-faq-page .faq-row-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.ibex-faq-page .faq-delete-form {
    display: inline-flex;
    margin: 0;
}

.ibex-faq-page .faq-action-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 33px;
    height: 33px;
    padding: 0;
    border: 1px solid #e7e7eb;
    border-radius: 8px;
    background: #fff;
    text-decoration: none;
    cursor: pointer;
    transition: background .18s ease, border-color .18s ease, color .18s ease;
}

.ibex-faq-page .faq-action-button svg {
    width: 15px;
    height: 15px;
}

.ibex-faq-page .faq-edit-button {
    color: #555861;
}

.ibex-faq-page .faq-edit-button:hover {
    border-color: #c9cacf;
    background: #f4f4f6;
    color: #202124;
}

.ibex-faq-page .faq-delete-button {
    color: #b42323;
}

.ibex-faq-page .faq-delete-button:hover {
    border-color: #edcaca;
    background: #fff2f2;
    color: #8c1111;
}

/* EMPTY STATE */

.ibex-faq-page .faq-empty-cell {
    padding: 0 !important;
}

.ibex-faq-page .faq-empty-state {
    display: flex;
    align-items: center;
    flex-direction: column;
    padding: 57px 20px 61px;
    text-align: center;
}

.ibex-faq-page .faq-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 55px;
    height: 55px;
    margin-bottom: 16px;
    border: 1px solid #f4dddd;
    border-radius: 15px;
    background: #fff4f4;
    color: var(--faq-red);
}

.ibex-faq-page .faq-empty-icon svg {
    width: 25px;
    height: 25px;
}

.ibex-faq-page .faq-empty-state h3 {
    margin: 0;
    color: #25262a;
    font-size: 15px;
    font-weight: 750;
}

.ibex-faq-page .faq-empty-state p {
    max-width: 390px;
    margin: 8px 0 18px;
    color: #858790;
    font-size: 11px;
    line-height: 1.8;
}

.ibex-faq-page .faq-empty-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    padding: 0 15px;
    border: 1px solid var(--faq-red);
    border-radius: 8px;
    background: var(--faq-red);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
}

.ibex-faq-page .faq-empty-button:hover {
    background: var(--faq-red-dark);
    color: #fff;
}

.ibex-faq-page .faq-empty-secondary {
    border-color: #dedfe3;
    background: #fff;
    color: #50525a;
}

.ibex-faq-page .faq-empty-secondary:hover {
    border-color: #c8c9ce;
    background: #f7f7f8;
    color: #222;
}

/* PAGINATION */

.ibex-faq-page .faq-pagination-panel {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 17px 23px;
    border-top: 1px solid #ededf0;
}

.ibex-faq-page .faq-pagination-information {
    color: #858790;
    font-size: 10px;
    line-height: 1.7;
}

.ibex-faq-page .faq-pagination-information strong {
    color: #41434a;
    font-weight: 800;
}

.ibex-faq-page .faq-pagination-links {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    min-width: 0;
}

.ibex-faq-page .faq-pagination-links nav {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 4px;
}

.ibex-faq-page .faq-pagination-links nav > div:first-child {
    display: none;
}

.ibex-faq-page .faq-pagination-links nav > div:last-child > span,
.ibex-faq-page .faq-pagination-links nav > div:last-child > a {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 4px;
}

.ibex-faq-page .faq-pagination-links a,
.ibex-faq-page .faq-pagination-links span[aria-current="page"] span,
.ibex-faq-page .faq-pagination-links span[aria-disabled="true"] span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 31px;
    height: 31px;
    padding: 0 8px;
    border: 1px solid #e5e5e9;
    border-radius: 7px;
    background: #fff;
    color: #60626a;
    font-size: 10px;
    text-decoration: none;
}

.ibex-faq-page .faq-pagination-links a:hover {
    border-color: #c8c9cf;
    background: #f8f8f9;
}

.ibex-faq-page .faq-pagination-links span[aria-current="page"] span {
    border-color: var(--faq-red);
    background: var(--faq-red);
    color: #fff;
}

.ibex-faq-page .faq-pagination-links span[aria-disabled="true"] span {
    color: #b6b7bd;
}

/* MANAGEMENT NOTE */

.ibex-faq-page .faq-management-note {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-top: 19px;
    padding: 16px 18px;
    border: 1px solid #e9e9ed;
    border-radius: 11px;
    background: #fff;
}

.ibex-faq-page .faq-note-icon {
    display: flex;
    flex: 0 0 31px;
    align-items: center;
    justify-content: center;
    width: 31px;
    height: 31px;
    border-radius: 9px;
    background: #fff0f0;
    color: var(--faq-red);
}

.ibex-faq-page .faq-note-icon svg {
    width: 17px;
    height: 17px;
}

.ibex-faq-page .faq-management-note strong {
    display: block;
    margin-bottom: 4px;
    color: #42444b;
    font-size: 11px;
    font-weight: 750;
}

.ibex-faq-page .faq-management-note p {
    margin: 0;
    color: #82848c;
    font-size: 10px;
    line-height: 1.8;
}

/* ACCESSIBILITY */

.ibex-faq-page a:focus-visible,
.ibex-faq-page button:focus-visible,
.ibex-faq-page input:focus-visible,
.ibex-faq-page select:focus-visible {
    outline: 3px solid rgba(166, 0, 0, .22);
    outline-offset: 2px;
}

/* RESPONSIVE */

@media (max-width: 1050px) {
    .ibex-faq-page .faq-stat-card {
        padding: 19px;
    }

    .ibex-faq-page .faq-stat-icon {
        flex-basis: 41px;
        width: 41px;
        height: 41px;
    }

    .ibex-faq-page .faq-stat-number {
        font-size: 27px;
    }
}

@media (max-width: 760px) {
    .ibex-faq-page {
        padding-right: 0;
        padding-left: 0;
    }

    .ibex-faq-page .faq-page-header {
        align-items: stretch;
        flex-direction: column;
        gap: 17px;
    }

    .ibex-faq-page .faq-primary-button {
        align-self: flex-start;
    }

    .ibex-faq-page .faq-stat-grid {
        grid-template-columns: 1fr;
        gap: 11px;
    }

    .ibex-faq-page .faq-stat-card {
        min-height: 105px;
        padding: 17px 19px;
    }

    .ibex-faq-page .faq-stat-number {
        font-size: 25px;
    }

    .ibex-faq-page .faq-content-heading {
        padding: 19px 16px;
    }

    .ibex-faq-page .faq-filter-panel {
        padding: 15px 16px;
    }

    .ibex-faq-page .faq-filter-form {
        align-items: stretch;
        flex-direction: column;
    }

    .ibex-faq-page .faq-search-box,
    .ibex-faq-page .faq-status-select {
        flex: 1 1 auto;
        width: 100%;
    }

    .ibex-faq-page .faq-filter-button,
    .ibex-faq-page .faq-reset-button {
        width: 100%;
    }

    .ibex-faq-page .faq-pagination-panel {
        align-items: flex-start;
        flex-direction: column;
        padding: 16px;
    }

    .ibex-faq-page .faq-pagination-links {
        width: 100%;
        justify-content: flex-start;
    }

    .ibex-faq-page .faq-management-note {
        padding: 14px;
    }
}

@media (max-width: 420px) {
    .ibex-faq-page .faq-heading h1 {
        font-size: 25px;
    }

    .ibex-faq-page .faq-content-heading h2 {
        font-size: 14px;
    }

    .ibex-faq-page .faq-total-pill {
        font-size: 9px;
    }
}
</style>
@endsection