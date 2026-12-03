<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\LearningTopic;
use App\Models\PersonalProfile;
use App\Models\PortfolioProject;
use App\Models\Skill;
use App\Models\SocialLink;

class PageController extends Controller
{
    public function beranda()
    {
        return view('beranda', [
            'profile'      => PersonalProfile::firstOrFail(),
            'topics'       => LearningTopic::orderBy('sort_order')->get(),
            'jumlahProyek' => PortfolioProject::count(),
        ]);
    }

    public function tentang()
    {
        return view('tentang', [
            'profile'    => PersonalProfile::firstOrFail(),
            'skills'     => Skill::orderBy('sort_order')->get(),
            'educations' => Education::orderBy('sort_order')->get(),
        ]);
    }

    public function kontak()
    {
        return view('kontak', [
            'profile' => PersonalProfile::firstOrFail(),
            'links'   => SocialLink::orderBy('sort_order')->get(),
        ]);
    }
}