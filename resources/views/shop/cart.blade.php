{{-- # Mewarisi struktur layout utama dari layouts/app.blade.php --}}
@extends('layouts.app')

{{-- # Menentukan judul tab browser untuk halaman Keranjang --}}
@section('title', 'Keranjang')

{{-- # Mengisi bagian konten utama halaman --}}
@section('content')
    {{-- # Bagian Header Halaman: Menampilkan judul dan keterangan singkat keranjang --}}
    <div class="page-heading">
        <span class="eyebrow">LANGKAH PERTAMA MENUJU MOMEN ISTIMEWA</span>
        <h1>Keranjang Anda.</h1>
        <p>Atur pilihan sajian sebelum melanjutkan pemesanan.</p>
    </div>

    {{-- # Perulangan untuk mendeteksi paket yang sudah dihapus dari database/katalog --}}
    @foreach($missing as $missingId)
        <div class="notice danger">
            <p>Paket yang sebelumnya dipilih telah dihapus dari katalog.</p>
            {{-- # Form penghapusan ID item yang sudah tidak valid dari session keranjang --}}
            <form method="post" action="{{ route('cart.destroy', $missingId) }}">
                @csrf
                @method('DELETE')
                <button class="text-button">Hapus dari keranjang</button>
            </form>
        </div>
    @endforeach

    {{-- # Kondisi pengecekan apakah keranjang belanja dalam keadaan kosong --}}
    @if($items->isEmpty())
        {{-- # Tampilan empty state jika belum ada paket di dalam keranjang --}}
        <div class="empty-state">
            <h2>Keranjang masih kosong.</h2>
            <p>Temukan paket yang cocok untuk acara Anda.</p>
            <a class="btn btn-primary" href="{{ route('catalog') }}">Jelajahi paket →</a>
        </div>
    @else
        {{-- # Peringatan jika terdapat item di keranjang yang statusnya sedang tidak tersedia --}}
        @if($unavailable)
            <div class="notice danger">
                Ada paket yang tidak tersedia atau telah dihapus. Hapus paket tersebut atau kosongkan pilihan yang tersisa sebelum memesan kembali.
            </div>
        @endif

        {{-- # Grid utama keranjang: Kolom kiri daftar item dan kolom kanan ringkasan total --}}
        <div class="checkout-grid">
            {{-- # Panel daftar paket menu yang dipilih pelanggan --}}
            <div class="panel">
                {{-- # Melakukan iterasi setiap item menu di dalam keranjang --}}
                @foreach($items as $item)
                    <article class="cart-row">
                        {{-- # Menampilkan gambar menu --}}
                        <img src="{{ $item['menu']->imageUrl() }}" alt="{{ $item['menu']->name }}">

                        {{-- # Informasi nama paket, harga satuan, status ketersediaan, dan tombol hapus --}}
                        <div class="cart-description">
                            <h3>{{ $item['menu']->name }}</h3>
                            <p>Rp {{ number_format($item['menu']->price, 0, ',', '.') }} / porsi</p>

                            {{-- # Menampilkan label status jika menu tidak tersedia --}}
                            @unless($item['menu']->is_available)
                                <span class="status status-dibatalkan">Tidak tersedia</span>
                            @endunless

                            {{-- # Form untuk menghapus paket tertentu dari keranjang menggunakan method DELETE --}}
                            <form action="{{ route('cart.destroy', $item['menu']->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="text-button danger-text">Hapus paket</button>
                            </form>
                        </div>

                        {{-- # Bagian pengaturan jumlah porsi dan subtotal harga per item --}}
                        <div>
                            {{-- # Form untuk memperbarui jumlah porsi menu menggunakan method PATCH --}}
                            <form action="{{ route('cart.update', $item['menu']) }}" method="post" class="quantity-form">
                                @csrf
                                @method('PATCH')
                                <label>
                                    <span class="visually-hidden">Jumlah {{ $item['menu']->name }}</span>
                                    <input class="form-control quantity" type="number" name="quantity" min="1" max="9999" value="{{ $item['quantity'] }}" required>
                                </label>
                                <button class="text-button">Perbarui</button>
                            </form>
                            {{-- # Menampilkan subtotal harga (harga satuan dikali jumlah porsi) --}}
                            <strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                        </div>
                    </article>
                @endforeach

                {{-- # Tautan navigasi kembali ke halaman katalog untuk menambah paket lain --}}
                <a class="quiet-link" href="{{ route('catalog') }}">← Tambah paket lainnya</a>
            </div>

            {{-- # Panel samping (aside) berisi ringkasan total porsi dan total tagihan --}}
            <aside class="panel summary">
                <span class="eyebrow">PILIHAN ANDA</span>
                <h2>Ringkasan pesanan</h2>
                {{-- # Menghitung total keseluruhan porsi dari semua item di keranjang --}}
                <div class="summary-line">
                    <span>Jumlah porsi</span>
                    <strong>{{ $items->sum('quantity') }}</strong>
                </div>
                {{-- # Menampilkan total biaya keseluruhan pesanan --}}
                <div class="summary-total">
                    <span>Total</span>
                    <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>

                {{-- # Tombol lanjut checkout hanya tampil jika semua item tersedia --}}
                @unless($unavailable)
                    <a class="btn btn-primary" href="{{ route('checkout') }}">Lanjut pemesanan →</a>
                @endunless

                <p class="muted">Periksa jumlah dan pilihan paket sebelum melanjutkan.</p>
            </aside>
        </div>
    @endif
@endsection