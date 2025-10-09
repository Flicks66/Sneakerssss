<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    protected $fillable = [
        'naam',
        'email',
        'bericht',
        'user_id',
        'status'
    ];

    /**
     * Relatie met User model (voor JOIN)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
