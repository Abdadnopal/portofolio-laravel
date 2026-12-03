<?php

namespace Database\Seeders;

use App\Models\PortfolioProject;
use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;

class PortfolioProjectSeeder extends Seeder
{
    public function run(): void
    {
        $web = ProjectCategory::where('slug', 'web')->first();
        $iot = ProjectCategory::where('slug', 'iot')->first();

        $data = [
            [
                'project_category_id' => $web?->id,
                'title'        => 'ParmadFinder',
                'slug'         => 'parmadfinder',
                'icon'         => 'bi-search',
                'image'        => 'images/proyek/parmadfinder.jpg',
                'technologies' => 'Isi teknologi',
                'description'  => 'ParmadFinder adalah website untuk membantu mencari barang yang hilang di sekitar kampus. Mahasiswa yang kehilangan barang bisa melaporkannya, dan siapa pun yang menemukan barang bisa menginformasikannya di website yang sama. Dengan begitu, pemilik barang dan penemu barang lebih mudah dipertemukan tanpa harus bertanya dari satu orang ke orang lain.',
            ],
            [
                'project_category_id' => $web?->id,
                'title'        => 'ParmadTic',
                'slug'         => 'parmadtic',
                'icon'         => 'bi-ticket-perforated',
                'image'        => 'images/proyek/parmadtic.jpg',
                'technologies' => 'Isi teknologi',
                'description'  => 'ParmadTic adalah website edukasi tentang bahaya judi online. Website ini dibuat untuk memberi pemahaman kepada mahasiswa dan masyarakat tentang apa itu judi online, mengapa berbahaya, serta dampaknya bagi keuangan, kesehatan mental, dan kehidupan sosial. Tujuannya meningkatkan kesadaran agar lebih waspada dan tidak terjebak.',
            ],
            [
                'project_category_id' => $web?->id,
                'title'        => 'CampusCare',
                'slug'         => 'campuscare',
                'icon'         => 'bi-heart-pulse',
                'image'        => 'images/proyek/campuscare.jpg',
                'technologies' => 'Isi teknologi',
                'description'  => 'CampusCare adalah website pelaporan fasilitas kampus. Jika ada fasilitas yang rusak, misalnya kursi, lampu, atau perangkat lain, mahasiswa bisa langsung melaporkannya lewat website agar diteruskan ke petugas kebersihan atau OB. Laporan jadi lebih cepat sampai dan kerusakan bisa segera ditangani sehingga lingkungan kampus tetap nyaman.',
            ],
            [
                'project_category_id' => $iot?->id,
                'title'        => 'IoT Lampu Otomatis',
                'slug'         => 'iot-lampu-otomatis',
                'icon'         => 'bi-lightbulb',
                'image'        => 'images/proyek/iot-lampu.jpg',
                'technologies' => 'ESP32, Sensor Cahaya, Prototipe',
                'description'  => 'IoT Lampu Otomatis adalah prototipe lampu yang menyala dan mati secara otomatis berdasarkan cahaya yang terdeteksi sensor. Saat lingkungan gelap lampu menyala, dan saat terang lampu mati. Proyek ini menjadi latihan dasar membangun perangkat Internet of Things dan bisa dikembangkan untuk menghemat listrik.',
            ],
        ];

        foreach ($data as $item) {
            PortfolioProject::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}