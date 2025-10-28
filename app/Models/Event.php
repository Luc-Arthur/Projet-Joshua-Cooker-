<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'main_image_path',
        'organizers',
        'sponsors',
        'status',
    ];

    /**
     * Un Événement a Plusieurs Lignes de Programme.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(EventSchedule::class);
    }

    /**
     * Un Événement a Plusieurs Images de Galerie.
     * C'EST LA MÉTHODE MANQUANTE.
     */
    public function galleryImages(): HasMany
    {
        return $this->hasMany(EventGallery::class);
    }

    /**
     * Scope une requête pour inclure uniquement les événements à venir.
     */
    public function scopeUpcoming($query)
    {
        return $query->whereHas('schedules', function ($subQuery) {
            $subQuery->where('date', '>=', now());
        });
    }
}
