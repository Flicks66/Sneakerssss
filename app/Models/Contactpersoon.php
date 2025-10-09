<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Contactpersoon extends Model
{
    protected $table = 'contactpersonen';

    protected $fillable = [
        'naam',
        'telefoonnummer',
        'email',
        'bedrijf',
        'notities',
        'user_id'
    ];

    /**
     * Relatie met User model (voor JOIN)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Many-to-many relatie met Sneakers (verkopers)
     */
    public function sneakers(): BelongsToMany
    {
        return $this->belongsToMany(Sneaker::class, 'contactpersoon_sneaker')
            ->withTimestamps();
    }
}
