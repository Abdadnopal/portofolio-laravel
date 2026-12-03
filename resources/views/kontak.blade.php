@extends('layouts.main')

@section('title', 'Kontak Saya | ' . $profile->name)

@section('content')
    <section id="kontak" class="section-pad bg-lembut">
        <div class="container">

            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="judul-section">Kontak Saya</h2>
                <div class="garis-judul"></div>
                <p class="sub-section mt-3">Hubungi saya lewat informasi di bawah ini atau lewat media sosial.</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="kotak-kontak">
                        <div class="info-item">
                            <div class="info-ikon"><i class="bi bi-geo-alt-fill"></i></div>
                            <div><h3>Alamat</h3><p>{{ $profile->address }}</p></div>
                        </div>
                        <div class="info-item">
                            <div class="info-ikon"><i class="bi bi-telephone-fill"></i></div>
                            <div><h3>Telepon</h3><p>{{ $profile->phone }}</p></div>
                        </div>
                        <div class="info-item mb-0">
                            <div class="info-ikon"><i class="bi bi-envelope-fill"></i></div>
                            <div><h3>Email</h3><p>{{ $profile->email }}</p></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="kotak-kontak">
                        <h3 class="judul-sosmed">Ikuti dan Hubungi Saya</h3>

                        @foreach($links as $link)
                            <a href="{{ $link->url }}" target="_blank" rel="noopener" class="kartu-sosmed">
                                <div class="ikon-sosmed {{ $link->css_class }}"><i class="bi {{ $link->icon }}"></i></div>
                                <div class="flex-grow-1">
                                    <strong>{{ $link->platform }}</strong>
                                    <span>{{ $link->username }}</span>
                                </div>
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection