<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restitution extends Model
{
    protected $fillable = ['adhesion_id', 'membre_id', 'montant', 'date', 'details', 'user_id'];

    public function adhesion()
    {
        return $this->belongsTo(Adhesion::class);
    }

    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function collectes()
    {
        return $this->hasMany(Collecte::class);
    }

}
