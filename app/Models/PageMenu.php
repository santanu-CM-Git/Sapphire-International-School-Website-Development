<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'sub_title',
        'page_slug',
        'order',
        'status'
    ];

    protected $casts = [
        'status' => 'string',
        'page_slug' => 'string',
    ];

    // Scope for active menus
    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    // Scope for ordering
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
