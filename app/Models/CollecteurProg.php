<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollecteurProg extends Model
{
    use HasFactory;

    protected $fillable = [
        'collecteur_id',
        'type_id',
        'cycle_id',
        'user_id',
    ];

    public function collecteur(): BelongsTo
    {
        return $this->belongsTo(Collecteur::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(Cycle::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}