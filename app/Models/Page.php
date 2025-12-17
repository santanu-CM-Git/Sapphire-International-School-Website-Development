<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    //
    protected $fillable = ['title', 'slug', 'templete_id', 'status', 'content', 'school_slug'];

    protected $casts = [
        'content' => 'array'
    ];

    public function template () {
        return $this->belongsTo(Template::class,'templete_id','id');
    }
}
