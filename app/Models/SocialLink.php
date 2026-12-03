<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = ['platform', 'username', 'url', 'icon', 'css_class', 'sort_order'];
}