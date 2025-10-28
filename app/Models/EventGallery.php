<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventGallery extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'event_id',
        'image_path',
        'caption',
    ];

    /**
     * Une image de galerie appartient à un seul événement.
     * C'est la relation inverse de "hasMany".
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
