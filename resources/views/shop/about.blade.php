{{-- # Mewarisi struktur layout utama dari layouts/app.blade.php --}}
@extends('layouts.app')

{{-- # Menentukan judul tab browser untuk halaman Tentang & Pelayanan --}}
@section('title', 'Tentang & pelayanan')

{{-- # Mengisi bagian konten utama halaman --}}
@section('content')
    {{-- # Section Hero Tentang: Menampilkan profil singkat dan filosofi Catering Nyonya Surya --}}
    <section class="about-hero">
        <span class="eyebrow">TENTANG NYONYA SURYA</span>
        <h1>Rasa rumahan.<br>Kehangatan dalam setiap sajian.</h1>
        <p>
            Catering Nyonya Surya hadir untuk membantu menyiapkan hidangan bagi momen kebersamaan Anda. 
            Melalui website ini, Anda dapat memilih paket, menentukan kebutuhan acara, dan memantau pesanan dengan mudah.
        </p>
    </section>

    {{-- # Judul pembuka untuk bagian daftar kategori layanan --}}
    <div class="section-heading">
        <h2>Layanan untuk momen Anda.</h2>
    </div>

    {{-- # Grid 3 Kolom: Menampilkan tiga jenis layanan utama catering --}}
    <div class="three-columns">
        {{-- # Kartu layanan pertama: Paket Nasi Kotak --}}
        <article class="panel">
            <span class="step-number">01</span>
            <h3>Nasi kotak</h3>
            <p>Hidangan praktis untuk rapat, kegiatan kantor, dan acara keluarga.</p>
        </article>

        {{-- # Kartu layanan kedua: Paket Prasmanan --}}
        <article class="panel">
            <span class="step-number">02</span>
            <h3>Prasmanan</h3>
            <p>Pilihan sajian bersama untuk perayaan dan acara istimewa.</p>
        </article>

        {{-- # Kartu layanan ketiga: Paket Snack Box --}}
        <article class="panel">
            <span class="step-number">03</span>
            <h3>Snack box</h3>
            <p>Kudapan untuk menemani pertemuan dan waktu kebersamaan.</p>
        </article>
    </div>

    {{-- # Section Banner Ajakan (CTA): Mengarahkan pengunjung menuju halaman katalog menu --}}
    <section class="warm-banner">
        <div>
            <h2>Pesan dalam beberapa langkah.</h2>
            <p>Pilih paket, isi kebutuhan acara, lalu pantau status pesanan Anda.</p>
        </div>
        {{-- # Tombol navigasi menuju rute catalog --}}
        <a class="btn btn-primary" href="{{ route('catalog') }}">Lihat katalog →</a>
    </section>
@endsection