<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Restitution extends Model
{
    use HasFactory;

    protected $fillable = [
        'adhesion_id',
        'montant',
        'date_restitution',
        'observation',
        'user_id',
    ];

    public function adhesion(): BelongsTo
    {
        return $this->belongsTo(Adhesion::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}