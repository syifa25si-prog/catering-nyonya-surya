{{-- # Mewarisi struktur layout utama dari layouts/app.blade.php --}}
@extends('layouts.app')

{{-- # Menentukan judul tab browser untuk halaman Form Pemesanan (Checkout) --}}
@section('title', 'Form pemesanan')

{{-- # Mengisi bagian konten utama halaman --}}
@section('content')
    {{-- # Tautan navigasi untuk kembali ke halaman keranjang belanja --}}
    <a class="back-link" href="{{ route('cart.index') }}">← Kembali ke keranjang</a>

    {{-- # Bagian Header Halaman: Menampilkan judul dan keterangan langkah checkout --}}
    <div class="page-heading">
        <span class="eyebrow">TINGGAL SATU LANGKAH LAGI</span>
        <h1>Lengkapi detail acara Anda.</h1>
        <p>Pastikan informasi pemesanan sudah sesuai.</p>
    </div>

    {{-- # Form Pemesanan Utama: Mengirim data detail acara dan pesanan ke rute checkout.store (POST) --}}
    <form action="{{ route('checkout.store') }}" method="post" class="checkout-grid" data-checkout>
        {{-- # Token keamanan CSRF wajib pada setiap pengiriman form POST Laravel --}}
        @csrf
        {{-- # Token unik dari session untuk mencegah pengiriman form ganda (double submit) --}}
        <input type="hidden" name="checkout_token" value="{{ session('checkout_token') }}">

        {{-- # Panel Kiri: Formulir pengisian biodata pemesan dan detail pelaksanaan acara --}}
        <div class="panel stack">
            <h2>Informasi pemesanan</h2>

            {{-- # Input nama lengkap pemesan dengan nilai default diambil dari akun yang sedang login --}}
            <label>
                Nama pelanggan
                <input class="form-control" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required maxlength="100" autocomplete="name">
            </label>

            {{-- # Input nomor telepon/WhatsApp pemesan yang dapat dihubungi --}}
            <label>
                Nomor telepon
                <input class="form-control" type="tel" name="phone" value="{{ old('phone') }}" required maxlength="25" placeholder="08xxxxxxxxxx" autocomplete="tel">
            </label>

            {{-- # Input alamat lengkap pengiriman catering (minimal 10 karakter) --}}
            <label>
                Alamat lengkap
                <textarea class="form-control" name="address" rows="3" minlength="10" maxlength="2000" required autocomplete="street-address">{{ old('address') }}</textarea>
            </label>

            {{-- # Input tanggal pelaksanaan acara dengan batas minimal hari ini (tidak bisa tanggal lampau) --}}
            <label>
                Tanggal acara
                <input class="form-control" type="date" name="event_date" value="{{ old('event_date') }}" min="{{ now()->toDateString() }}" required>
            </label>

            {{-- # Input catatan khusus untuk pesanan (bersifat opsional) --}}
            <label>
                Catatan tambahan <small>(opsional)</small>
                <textarea class="form-control" name="notes" rows="3" maxlength="2000" placeholder="Tuliskan kebutuhan khusus untuk acara Anda">{{ old('notes') }}</textarea>
            </label>
        </div>

        {{-- # Panel Kanan (Aside): Ringkasan rincian paket menu yang dipesan dan total biaya --}}
        <aside class="panel summary">
            <span class="eyebrow">SAJIAN UNTUK ACARA ANDA</span>
            <h2>Ringkasan pesanan</h2>

            {{-- # Perulangan menampilkan rincian nama paket, jumlah porsi, harga satuan, dan subtotal tiap item --}}
            @foreach($items as $item)
                <div class="summary-line">
                    <span>
                        {{ $item['menu']->name }}
                        <small>{{ $item['quantity'] }} × Rp {{ number_format($item['menu']->price, 0, ',', '.') }}</small>
                    </span>
                    <strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                </div>
            @endforeach

            {{-- # Menampilkan total keseluruhan biaya yang harus dibayarkan --}}
            <div class="summary-total">
                <span>Total</span>
                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
            </div>

            {{-- # Tombol submit untuk memproses dan menyimpan pesanan ke database --}}
            <button class="btn btn-primary">Konfirmasi pesanan →</button>
            <p class="muted">Pesanan akan berstatus Menunggu sampai diproses oleh admin.</p>
        </aside>
    </form>
@endsection