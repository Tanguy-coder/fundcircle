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
        'membre_id',
        'montant',
        'date',
        'details',
        'user_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function adhesion(): BelongsTo
    {
        return $this->belongsTo(Adhesion::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }
}