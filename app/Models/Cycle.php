<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cycle extends Model
{
    protected $fillable = ['libelle', 'date_debut', 'date_fin', 'is_active', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function adhesions()
    {
        return $this->hasMany(Adhesion::class);
    }

    public function collecteurProgs()
    {
        return $this->hasMany(CollecteurProg::class);
    }

    public function seances()
    {
        return $this->hasMany(Seance::class);
    }

    public function collectes()
    {
        return $this->hasMany(Collecte::class);
    }
}
