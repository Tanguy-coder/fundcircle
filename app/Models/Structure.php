<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Structure extends Model
{
    protected $fillable = [
        'id',
        'nom',
        'logo',
        'email',
        'telephone1',
        'telephone2',
        'siteweb',
        'adresse',
        'devise',
    ];
}
