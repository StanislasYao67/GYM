<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'membership_type',
        'role',
        'status',
        'ban_reason',
        'banned_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'banned_at' => 'datetime',
        ];
    }

    public function memberships() { return $this->hasMany(Membership::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
    public function trainer() { return $this->belongsTo(Trainer::class); }
    public function trainings() { return $this->belongsToMany(Trainer::class); }
    
    // Nouvelles relations
    public function coach() { return $this->hasOne(Coach::class); }
    public function subscriptions() { return $this->hasMany(Subscription::class); }
    public function activeSubscription() { return $this->hasOne(Subscription::class)->where('status', 'active')->where('end_date', '>=', now()); }
    
    // Méthodes utiles
    public function isActive() { return $this->status === 'active'; }
    public function isPending() { return $this->status === 'pending'; }
    public function isBanned() { return $this->status === 'banned'; }
    public function isAdmin() { return $this->role === 'admin'; }
    public function isCoach() { return $this->coach !== null; }
    public function hasActiveSubscription() { return $this->activeSubscription !== null; }
}
