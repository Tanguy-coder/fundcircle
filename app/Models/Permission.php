<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['nom', 'code', 'description'];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'permission_roles');
    }

    public function permissionRoles()
    {
        return $this->hasMany(PermissionRole::class);
    }




}
