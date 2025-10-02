<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['nom', 'description'];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_roles');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'role_users');
    }

    public function roleUsers()
    {
        return $this->hasMany(RoleUser::class);
    }

    public function permissionRoles()
    {
        return $this->hasMany(PermissionRole::class);
    }
}
