<?php

namespace App\Services;

use App\Models\Role;

use Illuminate\Database\Eloquent\Model;



class RoleService extends BaseService

{

    public function __construct(Role $model)

    {

        $this->model = $model;

    }



    public function getAllRoles()

    {

        return $this->model->all();

    }



    public function getRoleById($roleId)

    {

        return $this->model->with('permissions')->find($roleId);

    }



    public function create(array $data)

    {

        $role = parent::create([

            'nom' => $data['nom'],

            'description' => $data['description'] ?? null,

        ]);

        $role->permissions()->sync($data['permission_ids'] ?? []);

        return $role;

    }



    public function update(Model $role, array $data)

    {

        parent::update($role, [

            'nom' => $data['nom'],

            'description' => $data['description'] ?? null,

        ]);

        $role->permissions()->sync($data['permission_ids'] ?? []);

        return $role;

    }



    public function delete(Model $role)

    {

        $role->permissions()->detach(); // Detach permissions before deleting the role

        parent::delete($role);

    }

}
