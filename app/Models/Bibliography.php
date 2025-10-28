<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bibliography extends Model
{
    protected $fillable = ['title', 'description', 'image_path', 'display_order'];
}
