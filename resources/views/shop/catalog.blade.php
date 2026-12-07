{{-- # Mewarisi struktur layout utama dari layouts/app.blade.php --}}
@extends('layouts.app')

{{-- # Menentukan judul tab browser untuk halaman Katalog Paket Catering --}}
@section('title', 'Paket catering')

{{-- # Mengisi bagian konten utama halaman --}}
@section('content')
    {{-- # Bagian Header Halaman: Menampilkan judul utama dan subjudul katalog --}}
    <div class="page-heading">
        <span class="eyebrow">DIBUAT DENGAN HATI, DINIKMATI BERSAMA</span>
        <h1>Temukan sajian favorit Anda.</h1>
        <p>Pilihan paket untuk melengkapi setiap momen.</p>
    </div>

    {{-- # Form Filter dan Pencarian: Mengirim parameter kata kunci (q) dan kategori (category) ke rute catalog --}}
    <form class="filter-bar" method="get" action="{{ route('catalog') }}">
        {{-- # Input pencarian nama paket atau hidangan berdasarkan query string q --}}
        <label class="search-field">
            <span class="visually-hidden">Cari paket</span>
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari nama paket atau hidangan…" maxlength="100">
        </label>

        {{-- # Dropdown pilihan kategori menu dari data $categories --}}
        <label>
            <span class="visually-hidden">Kategori</span>
            <select class="form-select" name="category">
                <option value="">Semua kategori</option>
                {{-- # Melakukan iterasi daftar kategori dan menandai kategori yang sedang aktif dipilih --}}
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>

        {{-- # Tombol submit untuk menjalankan filter pencarian --}}
        <button class="btn btn-primary">Cari paket</button>

        {{-- # Menampilkan tombol Reset hanya jika pengguna sedang melakukan pencarian atau filter kategori --}}
        @if(request('q') || request('category'))
            <a href="{{ route('catalog') }}">Reset</a>
        @endif
    </form>

    {{-- # Menyisipkan komponen navigasi cepat kategori dari folder components --}}
    @include('components.category-chips')

    {{-- # Menampilkan total jumlah paket catering yang ditemukan oleh pagination --}}
    <p class="muted">{{ $menus->total() }} paket tersedia · Gambar merupakan ilustrasi penyajian.</p>

    {{-- # Grid Daftar Paket Menu: Menampilkan kartu menu atau pesan kosong jika tidak ditemukan --}}
    <div class="menu-grid">
        {{-- # Iterasi koleksi paginasi $menus untuk merender komponen menu-card --}}
        @forelse($menus as $menu)
            @include('components.menu-card')
        @empty
            {{-- # Tampilan empty state apabila kata kunci atau kategori tidak menghasilkan data --}}
            <div class="empty-state">
                <h3>Belum ada paket yang cocok.</h3>
                <p>Coba kata kunci lain atau pilih semua kategori.</p>
                <a class="btn btn-primary" href="{{ route('catalog') }}">Lihat semua paket</a>
            </div>
        @endforelse
    </div>

    {{-- # Bagian Navigasi Halaman (Pagination) menggunakan template Bootstrap 5 --}}
    <div class="pagination-wrap">
        {{ $menus->links('pagination::bootstrap-5') }}
    </div>
@endsection