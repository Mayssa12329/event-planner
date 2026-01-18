<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'MB_events';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'category_id',
        'created_by',
        'start_date',
        'end_date',
        'place',
        'price',
        'is_free',
        'capacity',
        'available_seats',
        'image',
        'status',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'price' => 'decimal:2',
        'is_free' => 'boolean',
        'capacity' => 'integer',
        'available_seats' => 'integer',
    ];

    /**
     * Relation avec le modèle Category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relation avec le modèle User (créateur de l'événement).
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Alias pour creator().
     */
    public function user()
    {
        return $this->creator();
    }

    /**
     * Relation avec les réservations (bookings).
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Relation avec les inscriptions (registrations).
     */
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'event_id');
    }

    /**
     * Scope pour récupérer uniquement les événements actifs.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope pour récupérer uniquement les événements archivés.
     */
    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }

    /**
     * Scope pour récupérer uniquement les événements gratuits.
     */
    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    /**
     * Scope pour récupérer uniquement les événements payants.
     */
    public function scopePaid($query)
    {
        return $query->where('is_free', false);
    }

    /**
     * Obtenir l'URL complète de l'image.
     */
    public function getImageUrlAttribute()
    {
        $image = $this->attributes['image'] ?? null;
        
        if (!$image) {
            return asset('images/default-event.jpg');
        }
        
        // Si c'est une URL externe (commence par http), la retourner telle quelle
        if (strpos($image, 'http') === 0) {
            return $image;
        }
        
        // Si c'est un chemin local, ajouter le préfixe storage
        return asset('storage/' . $image);
    }

    /**
     * Accessor pour obtenir l'URL de l'image via $event->image_url.
     * Utilisé dans les vues.
     */
    public function getImagePathAttribute()
    {
        return $this->image_url;
    }

    /**
     * Vérifier si l'événement est complet.
     */
    public function isFullAttribute()
    {
        return $this->available_seats <= 0;
    }

    /**
     * Obtenir le pourcentage de places réservées.
     */
    public function getBookingPercentageAttribute()
    {
        if ($this->capacity == 0) {
            return 0;
        }
        return (($this->capacity - $this->available_seats) / $this->capacity) * 100;
    }
}