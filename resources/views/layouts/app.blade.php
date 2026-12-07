{{-- # Mendefinisikan tipe dokumen sebagai HTML5 --}}
<!doctype html>
{{-- # Mengatur bahasa utama dokumen menjadi Bahasa Indonesia --}}
<html lang="id">
<head>
    {{-- # Pengaturan pengkodean karakter UTF-8 dan tampilan responsif di berbagai layar perangkat --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- # Menampilkan judul halaman dinamis dari masing-masing view, atau default "Beranda" --}}
    <title>@yield('title', 'Beranda') · Catering Nyonya Surya</title>

    {{-- # Memuat file stylesheet tema Volt dan CSS utama aplikasi beserta versi cache-nya --}}
    <link rel="stylesheet" href="{{ asset('vendor/volt/volt.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=ordering-4">
</head>

{{-- # Menambahkan class "admin-page" secara otomatis jika pengguna sedang membuka rute URL admin/* --}}
<body class="{{ request()->is('admin*') ? 'admin-page' : '' }}">
    {{-- # Menyimpan status pengecekan halaman admin ke dalam variabel $adminPage --}}
    @php($adminPage = request()->is('admin*'))

    {{-- # Bagian Header / Navigasi Atas (Topbar) --}}
    <header class="topbar">
        <div class="container nav-wrap">
            {{-- # Logo merek Nyonya Surya yang mengarah ke dashboard admin atau beranda website --}}
            <a class="brand" href="{{ route($adminPage ? 'admin.dashboard' : 'home') }}">
                <span class="brand-mark">NS</span>
                <span>Nyonya Surya<small>CATERING & HOSPITALITY</small></span>
            </a>

            {{-- # Menu Navigasi Utama: Berubah otomatis antara menu kelola Admin dan menu Pelanggan --}}
            <nav aria-label="Navigasi utama">
                @if($adminPage)
                    {{-- # Daftar tautan navigasi khusus halaman Admin --}}
                    <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('admin.categories.index') }}">Kategori</a>
                    <a href="{{ route('admin.menus.index') }}">Paket menu</a>
                    <a href="{{ route('admin.orders.index') }}">Pesanan</a>
                    <a href="{{ route('home') }}">Lihat website ↗</a>
                @else
                    {{-- # Daftar tautan navigasi khusus halaman Publik / Pelanggan --}}
                    <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    <a class="{{ request()->routeIs('catalog', 'menu.show') ? 'active' : '' }}" href="{{ route('catalog') }}">Paket catering</a>
                    <a href="{{ route('about') }}">Tentang & layanan</a>
                    <a href="{{ route('orders.index') }}">Pesanan saya</a>
                @endif
            </nav>

            {{-- # Bagian Kanan Header: Ikon keranjang belanja dan informasi profil akun pengguna --}}
            <div class="account">
                {{-- # Menampilkan tombol keranjang beserta total jumlah porsi di session (disembunyikan di halaman admin) --}}
                @unless($adminPage)
                    <a class="cart-link" href="{{ route('cart.index') }}">
                        Keranjang <span>{{ array_sum(session('cart', [])) }}</span>
                    </a>
                @endunless

                {{-- # Menampilkan avatar, nama, peran (Admin/Pelanggan), dan tombol keluar jika pengguna sudah login --}}
                @auth
                    <div class="profile">
                        <img class="profile-avatar" src="{{ asset(auth()->user()->role === 'admin' ? 'images/avatar-chef.svg' : 'images/avatar-customer.svg') }}" alt="" width="52" height="52">
                        <div class="user-menu">
                            <span>{{ auth()->user()->name }}</span>
                            <small class="profile-role">{{ auth()->user()->role === 'admin' ? 'Admin · Dapur Nyonya Surya' : 'Pelanggan' }}</small>

                            {{-- # Tautan cepat menuju panel Admin jika user berperan admin namun sedang melihat halaman depan --}}
                            @if(auth()->user()->role === 'admin' && !$adminPage)
                                <a href="{{ route('admin.dashboard') }}">Admin</a>
                            @endif

                            {{-- # Form tombol keluar (Logout) menggunakan metode POST dan token CSRF --}}
                            <form action="{{ route('logout') }}" method="post">
                                @csrf
                                <button class="text-button">Keluar</button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    {{-- # Bagian Konten Utama Halaman --}}
    <main class="container main-content">
        {{-- # Menampilkan notifikasi pesan sukses dari flash session (jika ada) --}}
        @if(session('success'))
            <div class="notice success" role="status">{{ session('success') }}</div>
        @endif

        {{-- # Menampilkan daftar pesan kesalahan validasi formulir (jika ada error) --}}
        @if($errors->any())
            <div class="notice danger" role="alert">
                <strong>Periksa kembali data Anda.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- # Wadah dinamis untuk merender konten utama dari masing-masing halaman anak --}}
        @yield('content')
    </main>

    {{-- # Bagian Footer Halaman: Menampilkan identitas merek dan tahun hak cipta dinamis --}}
    <footer>
        <div class="container footer-inner">
            <div class="brand">Nyonya Surya<small>Cita rasa rumahan, untuk setiap momen.</small></div>
            <span>© {{ date('Y') }} Catering Nyonya Surya</span>
        </div>
    </footer>

    {{-- # Memuat skrip JavaScript utama aplikasi dengan atribut defer --}}
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>