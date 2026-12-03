@extends('layouts.main')

@section('title', 'Tentang Saya | ' . $profile->name)

@section('content')
    <section id="tentang" class="section-pad bg-lembut">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="judul-section">Profil Singkat</h2>
                <div class="garis-judul"></div>
            </div>

            <div class="row align-items-center g-5">
                <div class="col-md-4 text-center" data-aos="fade-right">
                    <img src="{{ asset($profile->photo) }}" alt="Foto {{ $profile->name }}" class="foto-tentang">
                </div>
                <div class="col-md-8" data-aos="fade-left" data-aos-delay="150">
                    <p class="teks-tentang">{{ $profile->about }}</p>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        @foreach($skills as $skill)
                            <span class="badge-skill">{{ $skill->name }}</span>
                        @endforeach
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
                @foreach($educations as $edu)
                    <div class="timeline-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 250 }}">
                        <div class="timeline-kartu">
                            <span class="timeline-tahun">{{ $edu->period }}</span>
                            <h4>{{ $edu->institution }}</h4>
                            <p class="mb-0">{{ $edu->emoji }} {{ $edu->level }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection