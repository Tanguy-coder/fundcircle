<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collecte extends Model
{
    protected $fillable = ['adhesion_id', 'membre_id', 'collecteur_id', 'seance_id', 'montant', 'user_id'];

    public function adhesion()
    {
        return $this->belongsTo(Adhesion::class);
    }

    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    public function collecteur()
    {
        return $this->belongsTo(Collecteur::class);
    }

    public function seance()
    {
        return $this->belongsTo(Seance::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function restitution()
    {
        return $this->belongsTo(Restitution::class);
    }
}
