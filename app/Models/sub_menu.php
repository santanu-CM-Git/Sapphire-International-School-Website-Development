<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class sub_menu extends Model
{
    //
    use HasFactory;

    protected $fillable = ['menu_id', 'title', 'sub_title', 'page_slug', 'url', 'icon', 'order', 'status'];

    public function menu()
    {
        return $this->belongsTo(menu::class);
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
    public function scopeGroupedByMenu($query)
    {
        return $query->groupBy('menu_id');
    }
    public function scopeGroupedByMenuAndTitle($query)
    {
        return $query->groupBy('menu_id', 'title');
    }
    public function scopeGroupedByMenuAndSubTitle($query)
    {
        return $query->groupBy('menu_id', 'sub_title');
    }
    public function scopeGroupedByMenuAndPageSlug($query)
    {
        return $query->groupBy('menu_id', 'page_slug');
    }
}
