<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ABDAD NUAUFAL PORTOFOLIO')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('tema.css') }}">
    @stack('head')
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-porto sticky-top" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand judul-utama" href="{{ route('beranda') }}">ABDAD NUAUFAL <span>PORTOFOLIO</span></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menuUtama" aria-controls="menuUtama"
                    aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="menuUtama">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda') ? 'aktif' : '' }}" href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'aktif' : '' }}" href="{{ route('tentang') }}">Tentang Saya</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('proyek') ? 'aktif' : '' }}" href="{{ route('proyek') }}">Proyek</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'aktif' : '' }}" href="{{ route('kontak') }}">Kontak Saya</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="halaman-masuk">
        @yield('content')
    </main>

    <footer class="footer-porto">
        <div class="container text-center">
            <p class="mb-1 fw-semibold">ABDAD NUAUFAL</p>
            <p class="mb-0 small">&copy; {{ date('Y') }} Portofolio Pribadi. Dibuat dengan Laravel.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, easing: 'ease-out-cubic', once: true, offset: 80 });

        // Bayangan navbar menebal saat halaman di-scroll
        const nav = document.querySelector('.navbar-porto');
        window.addEventListener('scroll', () => {
            nav.classList.toggle('scrolled', window.scrollY > 10);
        });
    </script>
    @stack('scripts')
</body>
</html>