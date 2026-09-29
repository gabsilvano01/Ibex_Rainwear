@extends('admin.layouts.app')

@section('title', 'Information')

@section('content')

<div class="ibex-information-page">

    {{-- =====================================================
         PAGE HEADER
    ====================================================== --}}
    <div class="ibex-page-header">

        <div>
            <h1>Information</h1>

            <p>
                Kelola informasi yang ditampilkan pada halaman
                informasi IBEX Rainwear.
            </p>
        </div>

    </div>


    {{-- =====================================================
         SUCCESS MESSAGE
    ====================================================== --}}
    @if(session('success'))

        <div class="ibex-alert">

            <i class="bi bi-check-circle"></i>

            <span>
                {{ session('success') }}
            </span>

        </div>

    @endif


    {{-- =====================================================
         SUMMARY
    ====================================================== --}}
    <div class="ibex-summary">

        <div class="ibex-summary-card">

            <div class="ibex-summary-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div>
                <span>Total Information</span>

                <strong>
                    {{ $pages->count() }}
                </strong>
            </div>

        </div>


        <div class="ibex-summary-card">

            <div class="ibex-summary-icon active">
                <i class="bi bi-check-circle"></i>
            </div>

            <div>
                <span>Active</span>

                <strong>
                    {{ $pages->where('status', true)->count() }}
                </strong>
            </div>

        </div>


        <div class="ibex-summary-card">

            <div class="ibex-summary-icon inactive">
                <i class="bi bi-eye-slash"></i>
            </div>

            <div>
                <span>Inactive</span>

                <strong>
                    {{ $pages->where('status', false)->count() }}
                </strong>
            </div>

        </div>

    </div>


    {{-- =====================================================
         INFORMATION TABLE
    ====================================================== --}}
    <div class="ibex-card">

        <div class="ibex-card-header">

            <div>

                <h2>Information Pages</h2>

                <p>
                    Pilih halaman yang ingin kamu kelola.
                </p>

            </div>

        </div>


        <div class="ibex-table-wrapper">

            <table class="ibex-table">

                <thead>

                    <tr>

                        <th width="70">
                            #
                        </th>

                        <th>
                            Information
                        </th>

                        <th>
                            Slug
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Order
                        </th>

                        <th width="100">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($pages as $index => $page)

                        <tr>

                            {{-- Number --}}
                            <td>
                                {{ $index + 1 }}
                            </td>


                            {{-- Title --}}
                            <td>

                                <div class="ibex-information-name">

                                    <div class="ibex-information-icon">

                                        @switch($page->slug)

                                            @case('shipping-information')
                                                <i class="bi bi-truck"></i>
                                                @break

                                            @case('size-guide')
                                                <i class="bi bi-rulers"></i>
                                                @break

                                            @case('terms-conditions')
                                                <i class="bi bi-file-earmark-text"></i>
                                                @break

                                            @case('privacy-policy')
                                                <i class="bi bi-shield-check"></i>
                                                @break

                                            @case('cancellation-return')
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                                @break

                                            @default
                                                <i class="bi bi-file-text"></i>

                                        @endswitch

                                    </div>


                                    <div>

                                        <strong>
                                            {{ $page->title }}
                                        </strong>

                                        <small>
                                            Information Page
                                        </small>

                                    </div>

                                </div>

                            </td>


                            {{-- Slug --}}
                            <td>

                                <span class="ibex-slug">
                                    /{{ $page->slug }}
                                </span>

                            </td>


                            {{-- Status --}}
                            <td>

                                @if($page->status)

                                    <span class="ibex-status active">

                                        <span></span>

                                        Active

                                    </span>

                                @else

                                    <span class="ibex-status inactive">

                                        <span></span>

                                        Inactive

                                    </span>

                                @endif

                            </td>


                            {{-- Sort Order --}}
                            <td>
                                {{ $page->sort_order }}
                            </td>


                            {{-- Action --}}
                            <td>

                                <a
                                    href="{{ route('admin.information.edit', $page) }}"
                                    class="ibex-edit-button"
                                >

                                    <i class="bi bi-pencil"></i>

                                    Edit

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="ibex-empty"
                            >

                                <i class="bi bi-file-earmark-text"></i>

                                <strong>
                                    Belum ada Information
                                </strong>

                                <span>
                                    Data information belum tersedia.
                                </span>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<style>

/* =========================================================
   PAGE
========================================================= */

.ibex-information-page {
    padding: 32px 35px 50px;
}


/* =========================================================
   HEADER
========================================================= */

.ibex-page-header {
    margin-bottom: 25px;
}


.ibex-page-header h1 {
    margin: 0;

    color: #171717;

    font-size: 28px;
    font-weight: 700;

    letter-spacing: -.5px;
}


.ibex-page-header p {
    margin: 6px 0 0;

    color: #999;

    font-size: 13px;
}


/* =========================================================
   ALERT
========================================================= */

.ibex-alert {
    margin-bottom: 22px;

    padding: 13px 16px;

    display: flex;
    align-items: center;

    gap: 9px;

    border: 1px solid #dcefe1;

    border-radius: 9px;

    background: #f5fbf6;

    color: #28763b;

    font-size: 12px;
}


.ibex-alert i {
    font-size: 15px;
}


/* =========================================================
   SUMMARY
========================================================= */

.ibex-summary {
    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 15px;

    margin-bottom: 22px;
}


.ibex-summary-card {
    min-height: 90px;

    padding: 18px;

    display: flex;
    align-items: center;

    gap: 13px;

    background: #fff;

    border: 1px solid #e8e8e8;

    border-radius: 12px;
}


.ibex-summary-icon {
    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    border-radius: 10px;

    background: #f3f3f3;

    color: #555;

    font-size: 17px;
}


.ibex-summary-icon.active {
    background: #f1f8f3;

    color: #27813c;
}


.ibex-summary-icon.inactive {
    background: #f6f6f6;

    color: #999;
}


.ibex-summary-card span {
    display: block;

    margin-bottom: 4px;

    color: #999;

    font-size: 11px;
}


.ibex-summary-card strong {
    color: #171717;

    font-size: 22px;
}


/* =========================================================
   CARD
========================================================= */

.ibex-card {
    background: #fff;

    border: 1px solid #e7e7e7;

    border-radius: 12px;

    overflow: hidden;
}


/* =========================================================
   CARD HEADER
========================================================= */

.ibex-card-header {
    padding: 20px 23px;

    border-bottom: 1px solid #eeeeee;
}


.ibex-card-header h2 {
    margin: 0;

    color: #222;

    font-size: 16px;
    font-weight: 600;
}


.ibex-card-header p {
    margin: 5px 0 0;

    color: #999;

    font-size: 11px;
}


/* =========================================================
   TABLE
========================================================= */

.ibex-table-wrapper {
    width: 100%;

    overflow-x: auto;
}


.ibex-table {
    width: 100%;

    border-collapse: collapse;
}


.ibex-table th {
    padding: 13px 18px;

    background: #fafafa;

    border-bottom: 1px solid #ededed;

    color: #999;

    font-size: 9px;
    font-weight: 700;

    letter-spacing: .8px;

    text-align: left;

    text-transform: uppercase;
}


.ibex-table td {
    padding: 15px 18px;

    border-bottom: 1px solid #f0f0f0;

    color: #555;

    font-size: 12px;

    vertical-align: middle;
}


.ibex-table tbody tr:last-child td {
    border-bottom: 0;
}


.ibex-table tbody tr:hover {
    background: #fcfcfc;
}


/* =========================================================
   INFORMATION NAME
========================================================= */

.ibex-information-name {
    display: flex;
    align-items: center;

    gap: 11px;
}


.ibex-information-icon {
    width: 35px;
    height: 35px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    border-radius: 8px;

    background: #f5f5f5;

    color: #555;

    font-size: 14px;
}


.ibex-information-name strong {
    display: block;

    color: #222;

    font-size: 12px;
    font-weight: 600;
}


.ibex-information-name small {
    display: block;

    margin-top: 3px;

    color: #aaa;

    font-size: 9px;
}


/* =========================================================
   SLUG
========================================================= */

.ibex-slug {
    padding: 5px 8px;

    border-radius: 5px;

    background: #f7f7f7;

    color: #888;

    font-family: monospace;

    font-size: 10px;
}


/* =========================================================
   STATUS
========================================================= */

.ibex-status {
    display: inline-flex;
    align-items: center;

    gap: 6px;

    padding: 5px 8px;

    border-radius: 20px;

    font-size: 9px;
    font-weight: 600;
}


.ibex-status span {
    width: 5px;
    height: 5px;

    border-radius: 50%;
}


.ibex-status.active {
    background: #eff8f1;

    color: #27783a;
}


.ibex-status.active span {
    background: #27783a;
}


.ibex-status.inactive {
    background: #f4f4f4;

    color: #999;
}


.ibex-status.inactive span {
    background: #aaa;
}


/* =========================================================
   EDIT BUTTON
========================================================= */

.ibex-edit-button {
    height: 31px;

    padding: 0 10px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 6px;

    border: 1px solid #dedede;

    border-radius: 6px;

    background: #fff;

    color: #555;

    text-decoration: none;

    font-size: 10px;
    font-weight: 600;

    transition: .18s ease;
}


.ibex-edit-button:hover {
    border-color: #b00000;

    background: #b00000;

    color: #fff;
}


/* =========================================================
   EMPTY
========================================================= */

.ibex-empty {
    height: 220px;

    text-align: center;
}


.ibex-empty i {
    display: block;

    margin-bottom: 10px;

    color: #ccc;

    font-size: 28px;
}


.ibex-empty strong {
    display: block;

    color: #444;

    font-size: 13px;
}


.ibex-empty span {
    display: block;

    margin-top: 4px;

    color: #aaa;

    font-size: 11px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .ibex-information-page {
        padding: 25px 20px 40px;
    }

    .ibex-summary {
        grid-template-columns: 1fr;
    }

}

</style>

@endsection