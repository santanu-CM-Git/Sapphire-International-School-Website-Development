<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    //
    protected $fillable = ['title', 'slug', 'image', 'video', 'description', 'status', 'order', 'featured'];

    public function getImageAttribute($value)
    {
        if (!$value) {
            return null;
        }

        // Return the full asset path
        return asset('storage/' . $value);
    }

    public function getVideoAttribute($value)
    {
        if (!$value) {
            return null;
        }

        // Return the full asset path
        return asset('storage/' . $value);
    }

    public function getDescriptionAttribute($value)
    {
        return htmlspecialchars_decode($value);
    }

    /**
     * Scope a query to only include featured stories.
     */
    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    /**
     * Scope a query to only include active stories.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

}
