<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class menu extends Model
{
    //
    use HasFactory;

    protected $fillable = ['title', 'sub_title', 'page_slug', 'order', 'status', 'url', 'icon', 'school_slug'];

    public function sub_menus()
    {
        return $this->hasMany(sub_menu::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'school_slug', 'slug');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function scopeGrouped($query)
    {
        return $query->groupBy('title');
    }

}
