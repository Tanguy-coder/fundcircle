<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollecteurProg extends Model
{
    protected $fillable = ['collecteur_id', 'type_id', 'cycle_id'];

    public function collecteur()
    {
        return $this->belongsTo(Collecteur::class);
    }

    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    public function cycle()
    {
        return $this->belongsTo(Cycle::class);
    }

    public function collectes()
    {
        return $this->hasMany(Collecte::class);
    }
}
