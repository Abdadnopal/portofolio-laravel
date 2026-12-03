<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalProfile extends Model
{
    protected $fillable = ['name', 'greeting', 'roles', 'intro', 'about', 'photo', 'address', 'phone', 'email'];
}