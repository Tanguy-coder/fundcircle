<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $fillable = ['libelle', 'is_active'];

    public function adhesions()
    {
        return $this->hasMany(Adhesion::class);
    }

    public function collecteurProgs()
    {
        return $this->hasMany(CollecteurProg::class);
    }

    public function membres()
    {
        return $this->hasMany(Membre::class);
    }
}
