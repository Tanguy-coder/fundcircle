<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class UserService extends BaseService
{
    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function getAllUsers()
    {
        return $this->model->query()->get();
    }

    public function getUserById($userId)
    {
        return $this->model->query()->find($userId);
    }

    public function create(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        $user = parent::create($data);
        $user->roles()->sync($data['role_ids'] ?? []);
        return $user;
    }

    public function update(Model $user, array $data)
    {
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user = parent::update($user, $data);
        $user->roles()->sync($data['role_ids'] ?? []);
        return $user;
    }

    public function delete(Model $user)
    {
        $user->roles()->detach(); // Detach roles before deleting the user
        parent::delete($user);
    }
}
