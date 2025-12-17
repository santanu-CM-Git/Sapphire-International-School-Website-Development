<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    //
    protected $fillable = ['name','slug','view_file','frontend_view_file'];

    public function pages () {
        return $this->hasMany(Page::class,'templete_id','id');
    }
}
