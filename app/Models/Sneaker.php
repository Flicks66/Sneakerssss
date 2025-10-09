<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Sneaker extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'size',
        'description',
        'price',
        'image',
    ];

    /**
     * Many-to-many relatie met Contactpersonen
     */
    public function contactpersonen(): BelongsToMany
    {
        return $this->belongsToMany(Contactpersoon::class, 'contactpersoon_sneaker')
            ->withTimestamps();
    }
}
