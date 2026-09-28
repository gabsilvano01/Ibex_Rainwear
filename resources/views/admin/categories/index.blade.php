@extends('admin.layouts.app')

@section('content')

<div class="category-page">

    {{-- =========================
        HEADER
    ========================== --}}
    <div class="page-header">

        <div>
            <div class="eyebrow">PRODUCT CATEGORIES</div>

            <h1>Kategori</h1>

            <p>
                Kelola kategori produk IBEX Rainwear
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="btn-add">
            <i class="bi bi-plus-lg"></i>
            Tambah Kategori
        </a>

    </div>


    {{-- =========================
        ALERT
    ========================== --}}
    @if(session('success'))

        <div class="alert-success">
            <i class="bi bi-check-circle"></i>

            <span>
                {{ session('success') }}
            </span>
        </div>

    @endif


    {{-- =========================
        CATEGORY TABLE
    ========================== --}}
    <div class="category-card">

        <div class="card-header">

            <div>
                <h3>Daftar Kategori</h3>

                <span>
                    {{ $categories->total() }} kategori
                </span>
            </div>

        </div>


        @if($categories->count())

            <div class="table-wrapper">

                <table class="category-table">

                    <thead>

                        <tr>
                            <th width="70">No</th>
                            <th>Kategori</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($categories as $category)

                            <tr>

                                {{-- NO --}}
                                <td class="number">
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>


                                {{-- CATEGORY --}}
                                <td>

                                    <div class="category-name">

                                        @if($category->image)

                                            <img src="{{ asset('storage/' . $category->image) }}"
                                                 alt="{{ $category->name }}">

                                        @else

                                            <div class="category-icon">
                                                <i class="bi bi-grid"></i>
                                            </div>

                                        @endif

                                        <div>
                                            <strong>
                                                {{ $category->name }}
                                            </strong>

                                            @if($category->description)

                                                <small>
                                                    {{ \Illuminate\Support\Str::limit($category->description, 55) }}
                                                </small>

                                            @endif
                                        </div>

                                    </div>

                                </td>


                                {{-- SLUG --}}
                                <td>

                                    <span class="slug">
                                        {{ $category->slug }}
                                    </span>

                                </td>


                                {{-- STATUS --}}
                                <td>

                                    @if($category->status)

                                        <span class="status active">
                                            Active
                                        </span>

                                    @else

                                        <span class="status inactive">
                                            Inactive
                                        </span>

                                    @endif

                                </td>


                                {{-- ACTION --}}
                                <td>

                                    <div class="actions">

                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="action edit"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>


                                        <form action="{{ route('admin.categories.destroy', $category) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action delete"
                                                    title="Hapus">
                                                <i class="bi bi-trash3"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            @if($categories->hasPages())

                <div class="pagination-wrapper">
                    {{ $categories->links() }}
                </div>

            @endif


        @else

            {{-- EMPTY --}}
            <div class="empty-state">

                <div class="empty-icon">
                    <i class="bi bi-grid"></i>
                </div>

                <h4>Belum ada kategori</h4>

                <p>
                    Tambahkan kategori pertama untuk mulai mengelompokkan produk.
                </p>

                <a href="{{ route('admin.categories.create') }}"
                   class="btn-add empty-btn">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Kategori
                </a>

            </div>

        @endif

    </div>

</div>


<style>

/* ==================================================
   CATEGORY PAGE
================================================== */

.category-page {
    max-width: 1180px;
    margin: 0 auto;
    padding: 10px 10px 50px;
    color: #161616;
}


/* ==================================================
   HEADER
================================================== */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 30px;
    margin-bottom: 30px;
}

.eyebrow {
    font-size: 10px;
    letter-spacing: 2.2px;
    font-weight: 600;
    color: #999;
    margin-bottom: 7px;
}

.page-header h1 {
    margin: 0;
    font-size: 25px;
    line-height: 1.2;
    font-weight: 600;
    letter-spacing: -.4px;
}

.page-header p {
    margin: 7px 0 0;
    font-size: 13px;
    color: #999;
}


/* ==================================================
   ADD BUTTON
================================================== */

.btn-add {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 36px;
    padding: 0 15px;
    border-radius: 8px;
    background: #b00000;
    color: #fff;
    text-decoration: none;
    border: none;
    font-size: 12px;
    font-weight: 600;
    transition: .2s ease;
}

.btn-add:hover {
    background: #920000;
    color: #fff;
}

.btn-add i {
    font-size: 13px;
}


/* ==================================================
   ALERT
================================================== */

.alert-success {
    display: flex;
    align-items: center;
    gap: 9px;
    background: #f1f8f2;
    color: #397044;
    border: 1px solid #dfeee1;
    border-radius: 9px;
    padding: 11px 14px;
    margin-bottom: 18px;
    font-size: 12px;
}

.alert-success i {
    font-size: 14px;
}


/* ==================================================
   CARD
================================================== */

.category-card {
    background: #fff;
    border: 1px solid #ededed;
    border-radius: 14px;
    overflow: hidden;
}


/* ==================================================
   CARD HEADER
================================================== */

.card-header {
    padding: 21px 24px;
    border-bottom: 1px solid #eeeeee;
    background: #fff;
}

.card-header h3 {
    margin: 0 0 4px;
    font-size: 14px;
    font-weight: 600;
}

.card-header span {
    font-size: 11px;
    color: #999;
}


/* ==================================================
   TABLE
================================================== */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.category-table {
    width: 100%;
    border-collapse: collapse;
}

.category-table thead th {
    padding: 13px 20px;
    background: #fafafa;
    border-bottom: 1px solid #ededed;
    color: #999;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    text-align: left;
    white-space: nowrap;
}

.category-table tbody td {
    padding: 15px 20px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
    font-size: 12px;
}

.category-table tbody tr:last-child td {
    border-bottom: none;
}

.category-table tbody tr {
    transition: background .15s ease;
}

.category-table tbody tr:hover {
    background: #fcfcfc;
}


/* ==================================================
   NUMBER
================================================== */

.number {
    color: #aaa;
    font-size: 11px !important;
}


/* ==================================================
   CATEGORY NAME
================================================== */

.category-name {
    display: flex;
    align-items: center;
    gap: 12px;
}

.category-name img,
.category-icon {
    width: 42px;
    height: 42px;
    border-radius: 9px;
    flex-shrink: 0;
}

.category-name img {
    object-fit: cover;
}

.category-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f5f5;
    color: #999;
    font-size: 15px;
}

.category-name strong {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #222;
}

.category-name small {
    display: block;
    max-width: 250px;
    margin-top: 4px;
    color: #aaa;
    font-size: 10px;
}


/* ==================================================
   SLUG
================================================== */

.slug {
    color: #888;
    font-size: 11px;
    font-family: monospace;
}


/* ==================================================
   STATUS
================================================== */

.status {
    display: inline-flex;
    align-items: center;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 600;
}

.status.active {
    background: #f0f8f1;
    color: #34733b;
}

.status.inactive {
    background: #f4f4f4;
    color: #888;
}


/* ==================================================
   ACTIONS
================================================== */

.actions {
    display: flex;
    align-items: center;
    gap: 6px;
}

.actions form {
    margin: 0;
}

.action {
    width: 31px;
    height: 31px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    border: 1px solid #e9e9e9;
    background: #fff;
    color: #777;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.action i {
    font-size: 12px;
}

.action.edit:hover {
    color: #b00000;
    border-color: #e3b5b5;
    background: #fff8f8;
}

.action.delete:hover {
    color: #b00000;
    border-color: #e3b5b5;
    background: #fff8f8;
}


/* ==================================================
   PAGINATION
================================================== */

.pagination-wrapper {
    padding: 18px 22px;
    border-top: 1px solid #eeeeee;
}

.pagination-wrapper .pagination {
    margin: 0;
}

.pagination-wrapper .page-link {
    font-size: 11px;
    color: #555;
    border-color: #eee;
}

.pagination-wrapper .page-item.active .page-link {
    background: #b00000;
    border-color: #b00000;
}


/* ==================================================
   EMPTY
================================================== */

.empty-state {
    text-align: center;
    padding: 75px 20px;
}

.empty-icon {
    width: 55px;
    height: 55px;
    margin: 0 auto 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f7f7f7;
    color: #aaa;
    border-radius: 12px;
    font-size: 21px;
}

.empty-state h4 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
}

.empty-state p {
    margin: 7px auto 20px;
    max-width: 360px;
    font-size: 12px;
    color: #999;
    line-height: 1.6;
}

.empty-btn {
    display: inline-flex;
}


/* ==================================================
   RESPONSIVE
================================================== */

@media (max-width: 768px) {

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .category-card {
        border-radius: 11px;
    }

    .category-table thead th,
    .category-table tbody td {
        padding-left: 14px;
        padding-right: 14px;
    }

}

</style>

@endsection