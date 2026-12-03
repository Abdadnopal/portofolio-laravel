<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;

class ProjectController extends Controller
{
    // Menampilkan daftar semua proyek
    public function index()
    {
        $proyek = PortfolioProject::orderBy('id')->get();

        return view('proyek', compact('proyek'));
    }
}