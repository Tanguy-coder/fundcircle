<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    protected $fillable = ['user_id', 'cycle_id', 'date', 'is_active'];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cycle()
    {
        return $this->belongsTo(Cycle::class);
    }

    public function collectes()
    {
        return $this->hasMany(Collecte::class);
    }

    public function collecteurProgs()
    {
        return $this->hasMany(CollecteurProg::class);
    }
}
