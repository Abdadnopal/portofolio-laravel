<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\LearningTopic;
use App\Models\PersonalProfile;
use App\Models\Skill;
use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class ProfileContentSeeder extends Seeder
{
    public function run(): void
    {
        PersonalProfile::updateOrCreate(['id' => 1], [
            'name'     => 'Abdad Nuaufal',
            'greeting' => '👋 Halo, welcome to my website',
            'roles'    => 'IT Student, Learning Programmer, Web & IoT Enthusiast',
            'intro'    => 'Mahasiswa IT yang sedang belajar menjadi programmer. Di website ini kamu bisa melihat profil dan proyek-proyek yang pernah saya buat.',
            'about'    => 'Nama saya Abdad Nuaufal, saya adalah mahasiswa aktif semester 3 di Universitas Paramadina. Saya memiliki minat yang besar dalam bidang teknologi dan pemrograman, dan saya selalu berusaha untuk mengembangkan keterampilan saya di bidang ini. Selain itu, saya juga aktif dalam berbagai kegiatan UKM dan HIMA di kampus, yang membantu saya mengembangkan kemampuan sosial dan kepemimpinan.',
            'photo'    => 'IMG_20260816_060651_757.jpg.jpeg',
            'address'  => 'Cipayung, Jakarta Timur, Indonesia',
            'phone'    => '+62 855-9118-9349',
            'email'    => 'abdadnaufal123@gmail.com',
        ]);

        $educations = [
            ['level' => 'SMA', 'institution' => 'SMA PGRI 4 JAKARTA', 'period' => '2022 - 2025', 'emoji' => '🏫', 'sort_order' => 1],
            ['level' => 'Universitas', 'institution' => 'Universitas Paramadina', 'period' => '2025 - Sekarang', 'emoji' => '🏛️', 'sort_order' => 2],
        ];
        foreach ($educations as $e) {
            Education::updateOrCreate(['institution' => $e['institution']], $e);
        }

        foreach (['HTML & CSS', 'Bootstrap', 'PHP & Laravel', 'ESP32 / IoT'] as $i => $nama) {
            Skill::updateOrCreate(['name' => $nama], ['sort_order' => $i + 1]);
        }

        $topics = [
            ['title' => 'Web Development', 'icon' => 'bi-code-slash', 'description' => 'Membuat website dengan HTML, CSS, Bootstrap, dan Laravel.', 'sort_order' => 1],
            ['title' => 'Internet of Things', 'icon' => 'bi-cpu', 'description' => 'Merakit alat pintar dengan ESP32 dan berbagai sensor.', 'sort_order' => 2],
            ['title' => 'Organisasi Kampus', 'icon' => 'bi-people', 'description' => 'Aktif di UKM dan HIMA untuk melatih kerja sama dan kepemimpinan.', 'sort_order' => 3],
        ];
        foreach ($topics as $t) {
            LearningTopic::updateOrCreate(['title' => $t['title']], $t);
        }

        $links = [
            ['platform' => 'Instagram', 'username' => '@notppaall', 'url' => 'https://www.instagram.com/notppaall', 'icon' => 'bi-instagram', 'css_class' => 'ig', 'sort_order' => 1],
            ['platform' => 'GitHub', 'username' => 'Abdadnopal', 'url' => 'https://github.com/Abdadnopal', 'icon' => 'bi-github', 'css_class' => 'gh', 'sort_order' => 2],
        ];
        foreach ($links as $l) {
            SocialLink::updateOrCreate(['platform' => $l['platform']], $l);
        }
    }
}