<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adhesion extends Model
{
    protected $fillable = ['membre_id', 'type_id', 'cycle_id', 'budjet', 'mise', 'date_adhesion', 'objectif', 'observaion', 'is_active', 'date_suspension', 'motif_suspension', 'totale_cotise', 'user_id'];

    protected $casts = [
        'date_adhesion' => 'date',
    ];

    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    public function cycle()
    {
        return $this->belongsTo(Cycle::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function restitutions()
    {
        return $this->hasMany(Restitution::class);
    }

    public function collectes()
    {
        return $this->hasMany(Collecte::class);
    }   
}
