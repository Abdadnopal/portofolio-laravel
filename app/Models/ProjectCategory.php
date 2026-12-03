<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectCategory extends Model
{
    protected $fillable = ['name', 'slug'];

    // Satu kategori punya banyak proyek
    public function projects()
    {
        return $this->hasMany(PortfolioProject::class);
    }
}