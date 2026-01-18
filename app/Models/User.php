<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Spécifiez le nom de la table
    protected $table = 'MB_users';
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_photo',
        'phone',
        'bio',
        'address',
        'city',
        'country',
    ];
    
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    // Relations
    public function events()
    {
        return $this->hasMany(Event::class, 'created_by');
    }
    
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'user_id');
    }
    
    public function registeredEvents()
    {
        return $this->belongsToMany(Event::class, 'MB_registrations', 'user_id', 'event_id')
                    ->withPivot('id', 'status', 'created_at', 'booking_reference', 'tickets_count', 'special_requests')
                    ->withTimestamps()
                    ->orderBy('MB_registrations.created_at', 'desc');
    }
    
    public function bookings()
    {
        return $this->registrations()->with('event.category');
    }
    
    // Méthodes utilitaires
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    public function isUser(): bool
    {
        return $this->role === 'user';
    }
    
    public function activeBookings()
    {
        return $this->registrations()
                    ->where('status', 'confirmed')
                    ->whereHas('event', function($q) {
                        $q->where('start_date', '>=', now());
                    });
    }
    
    public function getTotalSpentAttribute()
    {
        return $this->registrations()
                    ->where('status', 'confirmed')
                    ->with('event')
                    ->get()
                    ->sum(function($registration) {
                        return $registration->event->is_free ? 0 : $registration->event->price * $registration->tickets_count;
                    });
    }

    // Accesseurs
    public function getProfilePhotoUrlAttribute()
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }
        
        // Générer un avatar coloré basé sur le nom
        $colors = ['#3B82F6', '#8B5CF6', '#10B981', '#F59E0B', '#EF4444'];
        $color = $colors[crc32($this->name) % count($colors)];
        
        return "https://ui-avatars.com/api/?name=" . urlencode($this->name) . 
               "&color=FFFFFF&background=" . substr($color, 1) . 
               "&size=128&bold=true";
    }

    public function getInitialsAttribute()
    {
        $names = explode(' ', $this->name);
        $initials = '';
        
        foreach ($names as $name) {
            if (!empty($name)) {
                $initials .= strtoupper(substr($name, 0, 1));
            }
        }
        
        return substr($initials, 0, 2);
    }

    public function getFullAddressAttribute()
    {
        $parts = [];
        
        if (!empty($this->address)) {
            $parts[] = $this->address;
        }
        
        if (!empty($this->city)) {
            $parts[] = $this->city;
        }
        
        if (!empty($this->country)) {
            $parts[] = $this->country;
        }
        
        return implode(', ', $parts);
    }

    // Méthodes de vérification
    public function hasCompleteProfile(): bool
    {
        return !empty($this->phone) && !empty($this->address) && !empty($this->city);
    }

    // Scopes
    public function scopeWithCompletedProfile($query)
    {
        return $query->whereNotNull('phone')
                    ->whereNotNull('address')
                    ->whereNotNull('city');
    }

    public function scopeOrganizers($query)
    {
        return $query->where('role', 'organizer');
    }

    public function scopeParticipants($query)
    {
        return $query->where('role', 'user');
    }

    // Méthodes statistiques
    public function getEventsCountAttribute()
    {
        return $this->events()->count();
    }

    public function getConfirmedBookingsCountAttribute()
    {
        return $this->registrations()->where('status', 'confirmed')->count();
    }

    public function getUpcomingBookingsCountAttribute()
    {
        return $this->registrations()
                    ->where('status', 'confirmed')
                    ->whereHas('event', function($query) {
                        $query->where('start_date', '>=', now());
                    })
                    ->count();
    }

    // Méthode pour obtenir les événements favoris (si vous avez cette fonctionnalité)
    public function favoriteEvents()
    {
        return $this->belongsToMany(Event::class, 'MB_favorites', 'user_id', 'event_id')
                    ->withTimestamps()
                    ->orderBy('MB_favorites.created_at', 'desc');
    }

    // Méthode pour obtenir les notifications (si vous avez cette fonctionnalité)
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id')
                    ->orderBy('created_at', 'desc')
                    ->limit(10);
    }

    // Méthode pour obtenir les messages non lus (si vous avez cette fonctionnalité)
    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class, 'user_id')
                    ->where('read_at', null)
                    ->count();
    }

    // Méthode pour formater le numéro de téléphone
    public function getFormattedPhoneAttribute()
    {
        if (empty($this->phone)) {
            return 'Non renseigné';
        }

        // Format basique : +212 6XX-XXX-XXX
        $phone = preg_replace('/[^0-9]/', '', $this->phone);
        
        if (strlen($phone) === 10 && substr($phone, 0, 2) === '06') {
            return '+212 ' . substr($phone, 1, 2) . '-' . substr($phone, 3, 3) . '-' . substr($phone, 6, 3);
        }
        
        return $this->phone;
    }

    // Méthode pour vérifier si l'utilisateur est inscrit à un événement
    public function isRegisteredToEvent($eventId): bool
    {
        return $this->registrations()
                    ->where('event_id', $eventId)
                    ->where('status', 'confirmed')
                    ->exists();
    }

    // Méthode pour obtenir la prochaine réservation
    public function getNextBookingAttribute()
    {
        return $this->registrations()
                    ->where('status', 'confirmed')
                    ->whereHas('event', function($query) {
                        $query->where('start_date', '>=', now());
                    })
                    ->with('event')
                    ->orderBy('events.start_date', 'asc')
                    ->first();
    }
    
    
}