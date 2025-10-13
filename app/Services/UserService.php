<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function getAllUsers()
    {
        return User::query()->get();
    }

    public function getUserById($userId)
    {
        return User::query()->find($userId);
    }

    public function createUser(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        $user->roles()->sync($data['role_ids'] ?? []);
        return $user;
    }

    public function updateUser(User $user, array $data)
    {
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        $user->roles()->sync($data['role_ids'] ?? []);
        return $user;
    }

    public function deleteUser(User $user)
    {
        $user->delete();
    }
}
