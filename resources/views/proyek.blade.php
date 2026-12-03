@extends('layouts.main')

@section('title', 'Proyek Saya | ABDAD NUAUFAL')

@section('content')
    <section id="proyek" class="section-pad bg-lembut">
        <div class="container">

            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="judul-section">Proyek Saya</h2>
                <div class="garis-judul"></div>
                <p class="sub-section mt-3">Beberapa karya yang pernah saya buat.</p>
            </div>

            <div class="row g-4">
                @forelse($proyek as $item)
                    <div class="col-12 col-md-6"
                         data-aos="fade-up"
                         data-aos-delay="{{ ($loop->index % 2) * 200 }}">
                        <div class="card kartu-proyek">

                            <div class="gambar-proyek">
                                <span class="nomor-proyek">0{{ $loop->iteration }}</span>
                                @if($item->image && file_exists(public_path($item->image)))
                                    <img src="{{ asset($item->image) }}" alt="Gambar {{ $item->title }}">
                                @else
                                    <div class="gambar-placeholder"><i class="bi {{ $item->icon ?? 'bi-folder' }}"></i></div>
                                @endif
                            </div>

                            <div class="card-body p-4">
                                <h3 class="card-title h4">{{ $item->title }}</h3>
                                <p class="card-text">{{ $item->description }}</p>

                                <div class="d-flex flex-wrap gap-2 mb-4">
                                    @foreach(array_filter(array_map('trim', explode(',', $item->technologies ?? ''))) as $tek)
                                        <span class="label-teknologi">{{ $tek }}</span>
                                    @endforeach
                                </div>

                                <a href="#" class="btn btn-porto">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">Belum ada proyek.</p>
                @endforelse
            </div>

        </div>
    </section>
@endsection