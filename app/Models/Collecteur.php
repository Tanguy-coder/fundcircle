<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collecteur extends Model
{
    protected $fillable = ['nom', 'prenom', 'email', 'telephone1', 'telephone2', 'is_active', 'user_id'];

    protected $appends = ['nom_complet'];

    public function getNomCompletAttribute()
    {
        return $this->nom . ' ' . $this->prenom;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function collecteurProgs()
    {
        return $this->hasMany(CollecteurProg::class);
    }

    public function collectes()
    {
        return $this->hasMany(Collecte::class);
    }
}
