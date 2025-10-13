<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Collecte extends Model
{
    use HasFactory;

    protected $fillable = [
        'adhesion_id',
        'membre_id',
        'collecteur_id',
        'seance_id',
        'montant',
        'user_id',
    ];

    public function adhesion(): BelongsTo
    {
        return $this->belongsTo(Adhesion::class);
    }

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }

    public function collecteur(): BelongsTo
    {
        return $this->belongsTo(Collecteur::class);
    }

    public function seance(): BelongsTo
    {
        return $this->belongsTo(Seance::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}