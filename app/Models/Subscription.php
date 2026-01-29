<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'membership_id',
        'plan',
        'type',
        'start_date',
        'end_date',
        'status',
        'price',
        'renewal_date',
        'auto_renew'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'renewal_date' => 'date',
        'price' => 'decimal:2',
        'auto_renew' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function membership()
    {
        return $this->belongsTo(Membership::class);
    }

    public function isActive()
    {
        return $this->status === 'active' && $this->end_date >= now();
    }

    public function getDaysLeftAttribute()
    {
        return now()->diffInDays($this->end_date, false);
    }
}
