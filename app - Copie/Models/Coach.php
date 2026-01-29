<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coach extends Model
{
    protected $fillable = [
        'user_id',
        'specialization',
        'bio',
        'experience_years',
        'rating',
        'reviews_count',
        'hourly_rate',
        'available',
        'languages',
        'certifications'
    ];

    protected $casts = [
        'available' => 'boolean',
        'languages' => 'array',
        'certifications' => 'array',
        'rating' => 'decimal:2',
        'hourly_rate' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFullNameAttribute()
    {
        return $this->user->name;
    }

    public function getEmailAttribute()
    {
        return $this->user->email;
    }
}
