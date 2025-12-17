<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{
    //
    protected $fillable = ['title', 'content'];
    protected $casts = [
        'content' => 'array'
    ];

    // Ensure content is always returned as an array
    public function getContentAttribute($value)
    {
        if (is_string($value)) {
            return json_decode($value, true) ?? [];
        }
        return $value ?? [];
    }
}
