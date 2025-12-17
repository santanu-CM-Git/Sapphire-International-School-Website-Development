<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoMeta extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_slug',
        'slug',
        'title',
        'description',
        'keywords',
        'head_html',
        'json_ld',
    ];
}


