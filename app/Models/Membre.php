<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
    protected $fillable = ['matricule', 'nom', 'prenom', 'date_naissance', 'sexe', 'beneficiaire', 'tuteur', 'cni', 'address', 'email', 'telephone1', 'telephone2', 'date_inscription', 'is_active', 'user_id', 'type_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    public function adhesions()
    {
        return $this->hasMany(Adhesion::class);
    }

    public function restitutions()
    {
        return $this->hasMany(Restitution::class);
    }

    public function collectes()
    {
        return $this->hasMany(Collecte::class);
    }

    public function tuteur()
    {
        return $this->belongsTo(Membre::class, 'tuteur', 'matricule');
    }

}
