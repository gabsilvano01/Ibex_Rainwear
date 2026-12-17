@extends('admin.layouts.app')

@section('title', 'Kategori - IBEX Admin')

@push('styles')
    @vite('resources/css/admin/categories.css')
@endpush

@section('content')

<div class="category-page">

    {{-- HEADER --}}
    <div class="category-header">

        <div>
            <span class="category-eyebrow">
                PRODUCT CATEGORIES
            </span>

            <h1>Kategori</h1>

            <p>
                Kelola kategori produk IBEX Rainwear
            </p>
        </div>

        <a
            href="{{ route('admin.categories.create') }}"
            class="btn-add-category"
        >
            <i class="bi bi-plus-lg"></i>
            Tambah Kategori
        </a>

    </div>


    {{-- SUCCESS --}}
    @if(session('success'))

        <div class="category-alert success">

            <div class="alert-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <span>
                {{ session('success') }}
            </span>

            <button
                type="button"
                onclick="this.parentElement.remove()"
            >
                <i class="bi bi-x-lg"></i>
            </button>

        </div>

    @endif


    {{-- ERROR --}}
    @if($errors->any())

        <div class="category-alert error">

            <div class="alert-icon">
                <i class="bi bi-exclamation-circle-fill"></i>
            </div>

            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>

        </div>

    @endif


    {{-- CARD --}}
    <div class="category-card">

        {{-- CARD HEADER --}}
        <div class="category-card-header">

            <div>

                <h2>Daftar Kategori</h2>

                <p>
                    {{ $categories->total() }}
                    {{ $categories->total() == 1 ? 'kategori' : 'kategori' }}
                </p>

            </div>

        </div>


        {{-- TABLE --}}
        <div class="category-table-wrapper">

            <table class="category-table">

                <thead>

                    <tr>

                        <th class="col-no">
                            NO
                        </th>

                        <th class="col-image">
                            GAMBAR
                        </th>

                        <th>
                            KATEGORI
                        </th>

                        <th>
                            SLUG
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th class="col-action">
                            AKSI
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($categories as $index => $category)

                        <tr>

                            {{-- NO --}}
                            <td class="number-cell">
                                {{ $categories->firstItem() + $index }}
                            </td>


                            {{-- GAMBAR --}}
                            <td>

                                <div class="category-image">

                                    @if(
                                        $category->image &&
                                        file_exists(
                                            public_path(
                                                'storage/categories/' . $category->image
                                            )
                                        )
                                    )

                                        <img
                                            src="{{ asset('storage/categories/' . $category->image) }}"
                                            alt="{{ $category->name }}"
                                            loading="lazy"
                                        >

                                    @else

                                        <div class="category-image-empty">
                                            <i class="bi bi-image"></i>
                                        </div>

                                    @endif

                                </div>

                            </td>


                            {{-- CATEGORY --}}
                            <td>

                                <div class="category-name">

                                    <strong>
                                        {{ $category->name }}
                                    </strong>

                                    @if($category->description)

                                        <span>
                                            {{ $category->description }}
                                        </span>

                                    @endif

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

                                    <span class="status-badge active">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Active
                                    </span>

                                @else

                                    <span class="status-badge inactive">
                                        <i class="bi bi-x-circle-fill"></i>
                                        Inactive
                                    </span>

                                @endif

                            </td>


                            {{-- ACTION --}}
                            <td>

                                <div class="category-actions">

                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route('admin.categories.edit', $category) }}"
                                        class="action-btn edit"
                                        title="Edit kategori"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>


                                    {{-- DELETE --}}
                                    <form
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn delete"
                                            title="Hapus kategori"
                                        >
                                            <i class="bi bi-trash3"></i>
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="empty-category"
                            >

                                <div class="empty-icon">
                                    <i class="bi bi-folder2-open"></i>
                                </div>

                                <h3>
                                    Belum ada kategori
                                </h3>

                                <p>
                                    Tambahkan kategori pertama untuk produk IBEX Rainwear.
                                </p>

                                <a
                                    href="{{ route('admin.categories.create') }}"
                                    class="btn-add-category small"
                                >
                                    <i class="bi bi-plus-lg"></i>
                                    Tambah Kategori
                                </a>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($categories->hasPages())

            <div class="category-pagination">

                {{ $categories->links() }}

            </div>

        @endif

    </div>

</div>

@endsection