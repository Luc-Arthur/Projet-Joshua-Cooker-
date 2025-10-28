<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'title',
        'date',
        'location_name',
        'price_info',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Une Ligne de Programme appartient à Un seul Événement.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
