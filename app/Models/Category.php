<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'MB_categories';

    /**
     * IMPORTANT: Désactiver la protection de masse pour déboguer
     * Si cela fonctionne, le problème vient de $fillable
     */
    protected $guarded = []; // Permet tout
    
    // OU utilisez ceci à la place:
    /*
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'status',
    ];
    */

    /**
     * Relation avec le modèle Event.
     */
    public function events()
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Obtenir le nombre d'événements actifs dans cette catégorie.
     */
    public function getActiveEventsCountAttribute()
    {
        return $this->events()->where('status', 'active')->count();
    }
}