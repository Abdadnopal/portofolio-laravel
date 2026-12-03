@extends('layouts.main')

@section('title', 'Kontak Saya | ABDAD NUAUFAL')

@section('content')
    <section id="kontak" class="section-pad bg-lembut">
        <div class="container">

            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="judul-section">Kontak Saya</h2>
                <div class="garis-judul"></div>
                <p class="sub-section mt-3">Silakan gunakan informasi di bawah ini atau kirimkan pesan langsung kepada saya.</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="kotak-kontak">
                        <div class="info-item">
                            <div class="info-ikon"><i class="bi bi-geo-alt-fill"></i></div>
                            <div><h3>Alamat</h3><p>Cipayung, Jakarta Timur, Indonesia</p></div>
                        </div>
                        <div class="info-item">
                            <div class="info-ikon"><i class="bi bi-telephone-fill"></i></div>
                            <div><h3>Telepon</h3><p>+62 855-9118-9349</p></div>
                        </div>
                        <div class="info-item mb-0">
                            <div class="info-ikon"><i class="bi bi-envelope-fill"></i></div>
                            <div><h3>Email</h3><p>abdadnaufal123@gmail.com</p></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="kotak-kontak">
                        <form action="">
                            <div class="grup-input">
                                <label for="nama">Nama Anda:</label>
                                <input type="text" id="nama" placeholder="Masukkan nama Anda...">
                            </div>
                            <div class="grup-input">
                                <label for="pesan">Pesan:</label>
                                <textarea id="pesan" placeholder="Tulis pesan Anda di sini..." rows="5"></textarea>
                            </div>
                            <button type="submit" class="btn btn-porto w-100">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection