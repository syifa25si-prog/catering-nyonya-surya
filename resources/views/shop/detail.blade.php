{{-- # Mewarisi struktur layout utama dari layouts/app.blade.php --}}
@extends('layouts.app')

{{-- # Menentukan judul tab browser secara dinamis berdasarkan nama paket menu --}}
@section('title', $menu->name)

{{-- # Mengisi bagian konten utama halaman --}}
@section('content')
    {{-- # Tautan navigasi untuk kembali ke halaman katalog menu --}}
    <a class="back-link" href="{{ route('catalog') }}">← Kembali ke katalog</a>

    {{-- # Grid Utama Halaman Detail: Menampilkan foto menu di sisi kiri dan detail pemesanan di sisi kanan --}}
    <section class="detail-grid">
        {{-- # Bagian Gambar Paket: Menampilkan foto hidangan menggunakan method imageUrl() dari model Menu --}}
        <div class="detail-image">
            <img src="{{ $menu->imageUrl() }}" alt="{{ $menu->name }}">
        </div>

        {{-- # Bagian Informasi & Formulir Pemesanan Paket --}}
        <div class="detail-copy">
            {{-- # Menampilkan nama kategori menu melalui relasi Eloquent $menu->category --}}
            <span class="eyebrow">{{ $menu->category->name }}</span>
            {{-- # Menampilkan nama lengkap paket menu --}}
            <h1>{{ $menu->name }}</h1>
            {{-- # Badge informasi status ketersediaan paket --}}
            <span class="status status-selesai">Tersedia untuk dipesan</span>
            {{-- # Menampilkan deskripsi lengkap isi dan rincian paket catering --}}
            <p class="description">{{ $menu->description }}</p>

            {{-- # Menampilkan harga satuan per porsi dengan format ribuan Rupiah --}}
            <div class="price">
                Rp {{ number_format($menu->price, 0, ',', '.') }}<small> / porsi</small>
            </div>

            {{-- # Form Penambahan ke Keranjang: Mengirim jumlah porsi menu ke rute cart.store (POST) --}}
            <form method="post" action="{{ route('cart.store', $menu) }}" class="stack">
                {{-- # Token keamanan CSRF wajib untuk pengiriman form POST di Laravel --}}
                @csrf
                {{-- # Input jumlah porsi dengan batas minimal 1 dan nilai awal otomatis 1 porsi --}}
                <label>
                    Jumlah porsi
                    <input class="form-control quantity" name="quantity" type="number" min="1" max="9999" value="{{ old('quantity', 1) }}" required>
                </label>
                {{-- # Tombol submit untuk memasukkan paket ke dalam keranjang belanja --}}
                <button class="btn btn-primary">Tambahkan ke keranjang →</button>
            </form>

            {{-- # Keterangan tambahan mengenai pengisian jadwal dan alamat acara --}}
            <p class="muted">Tanggal acara dan alamat diisi saat checkout.</p>
        </div>
    </section>
@endsection