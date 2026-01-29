<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'type',
        'read',
        'persistent',
        'requires_action',
        'action_type',
        'action_data',
        'user_id',
    ];

    protected $casts = [
        'read' => 'boolean',
        'persistent' => 'boolean',
        'requires_action' => 'boolean',
        'action_data' => 'array',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('read', true);
    }

    public function scopePersistent($query)
    {
        return $query->where('persistent', true);
    }

    public function scopeRequiresAction($query)
    {
        return $query->where('requires_action', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForAdmins($query)
    {
        return $query->whereNull('user_id');
    }

    // Methods
    public function markAsRead()
    {
        $this->read = true;
        $this->save();
    }

    public function markAsUnread()
    {
        $this->read = false;
        $this->save();
    }

    public function isUnread()
    {
        return !$this->read;
    }

    public function isPersistent()
    {
        return $this->persistent;
    }

    public function requiresAction()
    {
        return $this->requires_action;
    }

    public function getActionData()
    {
        return $this->action_data;
    }

    // Static methods for creating common notifications
    public static function createWelcomeNotification($userId)
    {
        return self::create([
            'title' => 'Bienvenue dans notre gym!',
            'message' => 'Nous sommes ravis de vous accueillir. Explorez nos services et réservez vos premières séances.',
            'type' => 'success',
            'read' => false,
            'user_id' => $userId,
        ]);
    }

    public static function createBookingReminder($userId, $bookingDetails)
    {
        return self::create([
            'title' => 'Rappel de réservation',
            'message' => "Votre réservation est prévue dans 30 minutes: {$bookingDetails}",
            'type' => 'reminder',
            'read' => false,
            'user_id' => $userId,
        ]);
    }

    public static function createMembershipExpiryWarning($userId, $daysLeft)
    {
        return self::create([
            'title' => 'Votre abonnement expire bientôt',
            'message' => "Votre abonnement expire dans {$daysLeft} jours. Pensez à le renouveler!",
            'type' => 'warning',
            'read' => false,
            'persistent' => true,
            'user_id' => $userId,
        ]);
    }

    public static function createNewUserForAdmins($user)
    {
        return self::create([
            'title' => 'Nouvelle inscription à valider',
            'message' => "{$user->name} ({$user->email}) a demandé à s'inscrire et attend la validation d'un administrateur",
            'type' => 'warning',
            'read' => false,
            'persistent' => true,
            'requires_action' => true,
            'action_type' => 'user_validation',
            'action_data' => ['user_id' => $user->id],
            'user_id' => null, // Pour les admins
        ]);
    }
}
