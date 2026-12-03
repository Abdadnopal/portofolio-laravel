@extends('layouts.main')

@section('title', 'Tentang Saya | ABDAD NUAUFAL')

@section('content')
    <section id="tentang" class="section-pad bg-lembut">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="judul-section">Profil Singkat</h2>
                <div class="garis-judul"></div>
            </div>

            <div class="row align-items-center g-5">
                <div class="col-md-4 text-center" data-aos="fade-right">
                    <img src="{{ asset('IMG_20260816_060651_757.jpg.jpeg') }}" alt="Foto Abdad" class="foto-tentang">
                </div>
                <div class="col-md-8" data-aos="fade-left" data-aos-delay="150">
                    <p class="teks-tentang">Nama saya Abdad Nuaufal, saya adalah mahasiswa aktif semester 3 di Universitas Paramadina. Saya memiliki minat yang besar dalam bidang teknologi dan pemrograman, dan saya selalu berusaha untuk mengembangkan keterampilan saya di bidang ini. Selain itu, saya juga aktif dalam berbagai kegiatan UKM dan HIMA di kampus, yang membantu saya mengembangkan kemampuan sosial dan kepemimpinan.</p>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <span class="badge-skill">HTML & CSS</span>
                        <span class="badge-skill">Bootstrap</span>
                        <span class="badge-skill">PHP & Laravel</span>
                        <span class="badge-skill">ESP32 / IoT</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="judul-section">Riwayat Pendidikan</h2>
                <div class="garis-judul"></div>
            </div>

            <div class="timeline">
                <div class="timeline-item" data-aos="fade-up">
                    <div class="timeline-kartu">
                        <span class="timeline-tahun">2022 - 2025</span>
                        <h4>SMA PGRI 4 JAKARTA</h4>
                        <p class="mb-0">🏫 SMA</p>
                    </div>
                </div>
                <div class="timeline-item" data-aos="fade-up" data-aos-delay="250">
                    <div class="timeline-kartu">
                        <span class="timeline-tahun">2025 - Sekarang</span>
                        <h4>Universitas Paramadina</h4>
                        <p class="mb-0">🏛️ Universitas</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection