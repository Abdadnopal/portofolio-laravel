<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioProject extends Model
{
    protected $fillable = [
        'project_category_id',
        'title',
        'slug',
        'description',
        'icon',
        'image',
        'technologies',
        'project_url',
    ];

    // Satu proyek dimiliki satu kategori
    public function category()
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }
}