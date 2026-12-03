@extends('layouts.main')

@section('title', $profile->name . ' | Portofolio')

@section('content')
    <section id="beranda" class="hero">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7 order-2 order-lg-1 text-center text-lg-start">
                    <p class="hero-sapa" data-aos="fade-down">{{ $profile->greeting }}</p>
                    <h1 class="hero-judul" data-aos="fade-right" data-aos-delay="150">
                        Saya <span class="nama">{{ $profile->name }}</span>
                    </h1>
                    <p class="hero-ketik" data-aos="fade-right" data-aos-delay="300">
                        <span id="teks-ketik"></span><span class="kursor"></span>
                    </p>
                    <p class="hero-teks mx-auto mx-lg-0" data-aos="fade-right" data-aos-delay="450">
                        {{ $profile->intro }}
                    </p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start" data-aos="fade-up" data-aos-delay="600">
                        <a href="{{ route('proyek') }}" class="btn btn-porto">Lihat Proyek</a>
                        <a href="{{ route('kontak') }}" class="btn btn-garis">Hubungi Saya</a>
                    </div>
                </div>

                <div class="col-lg-5 order-1 order-lg-2 text-center" data-aos="zoom-in" data-aos-delay="200">
                    <div class="foto-wrap">
                        <img src="{{ asset($profile->photo) }}" alt="Foto {{ $profile->name }}" class="foto-hero">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="judul-section">Yang Sedang Saya Pelajari</h2>
                <div class="garis-judul"></div>
            </div>

            <div class="row g-4">
                @foreach($topics as $topic)
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 200 }}">
                        <div class="kartu-belajar">
                            <div class="ikon-bulat"><i class="bi {{ $topic->icon }}"></i></div>
                            <h3>{{ $topic->title }}</h3>
                            <p class="mb-0">{{ $topic->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="cta-box text-center" data-aos="zoom-in">
                <h2 class="fw-bold">Mau lihat hasil karya saya?</h2>
                <p class="mb-4">Ada {{ $jumlahProyek }} proyek yang bisa kamu lihat, dari aplikasi sampai alat IoT.</p>
                <a href="{{ route('proyek') }}" class="btn btn-cta">Jelajahi Proyek <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Daftar tulisan mengetik berasal dari database (kolom roles)
    @php $daftarRole = array_map('trim', explode(',', $profile->roles)); @endphp
    const daftar = @json($daftarRole);
    const el = document.getElementById('teks-ketik');
    let kata = 0, huruf = 0, hapus = false;

    function ketik() {
        const teks = daftar[kata];
        el.textContent = teks.substring(0, huruf);
        let jeda = hapus ? 50 : 110;

        if (!hapus && huruf === teks.length) { hapus = true; jeda = 1400; }
        else if (hapus && huruf === 0) { hapus = false; kata = (kata + 1) % daftar.length; jeda = 400; }
        else { huruf += hapus ? -1 : 1; }

        setTimeout(ketik, jeda);
    }
    ketik();
</script>
@endpush