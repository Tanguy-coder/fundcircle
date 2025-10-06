<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService
{
    public static function createOrUpdateUser(array $data): User
    {
        $user = isset($data['id']) ? User::findOrFail($data['id']) : new User();

        $user->nom = $data['nom'];
        $user->prenom = $data['prenom'];
        $user->username = $data['username'];
        $user->email = $data['email'];
        $user->telephone1 = $data['telephone1'];
        $user->telephone2 = $data['telephone2'];
        $user->adresse = $data['adresse'];
        $user->is_active = $data['is_active'];
        $user->membres_id = $data['membres_id'];

        if (isset($data['password']) && !empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        if (isset($data['role_ids'])) {
            $user->roles()->sync($data['role_ids']);
        }

        return $user;
    }

    public static function deleteUser(int $userId): void
    {
        $user = User::findOrFail($userId);
        $user->delete();
    }
}