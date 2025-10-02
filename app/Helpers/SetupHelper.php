<?php

namespace App\Helpers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class SetupHelper
{
    /**
     * Run all setup tasks in the correct order.
     * @return string
     */
    public static function setupApplication()
    {
        $messages = [];
        $messages[] = self::initializePermissions();
        $messages[] = self::createSuperAdminRole();
        $messages[] = self::createSuperUser();

        return implode('<br>', $messages);
    }

    /**
     * Initialize permissions from the config file into the database.
     */
    public static function initializePermissions()
    {
        $permissions = config('permission.permissions');

        if (empty($permissions)) {
            $message = 'No permissions found in config/permission.php';
            Log::warning($message);
            return $message;
        }

        $count = 0;
        foreach ($permissions as $permissionData) {
            try {
                Permission::updateOrCreate(
                    ['code' => $permissionData['code']], // Unique key
                    [
                        'nom' => $permissionData['nom'],
                        'description' => $permissionData['description'],
                    ]
                );
                $count++;
            } catch (\Exception $e) {
                Log::error("Failed to initialize permission: {$permissionData['nom']}", ['error' => $e->getMessage()]);
            }
        }

        $message = "{$count} permissions initialized successfully.";
        Log::info($message);
        return $message;
    }

    /**
     * Create the SUPER-ADMIN role and assign all permissions to it.
     */
    public static function createSuperAdminRole()
    {
        try {
            $superAdminRole = Role::updateOrCreate(
                ['nom' => 'SUPER-ADMIN'],
                ['description' => 'Accès total à toutes les fonctionnalités de l\'application']
            );

            $permissions = Permission::all();
            $superAdminRole->permissions()->sync($permissions->pluck('id'));

            $message = 'Role SUPER-ADMIN created/updated and all permissions assigned.';
            Log::info($message);
            return $message;

        } catch (\Exception $e) {
            $errorMessage = 'Failed to create SUPER-ADMIN role.';
            Log::error($errorMessage, ['error' => $e->getMessage()]);
            return $errorMessage . ' Check logs for details.';
        }
    }

    /**
     * Create a specific Super User and assign the SUPER-ADMIN role.
     */
    public static function createSuperUser()
    {
        try {
            $superAdminRole = Role::where('nom', 'SUPER-ADMIN')->first();
            if (!$superAdminRole) {
                $message = 'SUPER-ADMIN role not found. Please run createSuperAdminRole first.';
                Log::error($message);
                return $message;
            }

            $user = User::updateOrCreate(
                ['email' => 'erezamgnonegue@gmail.com'], // Unique key
                [
                    'nom' => 'GNONEGUE',
                    'prenom' => 'Erézam Daniel',
                    'username' => 'superuser',
                    'telephone1' => '92880737',
                    'telephone2' => '99286048',
                    'password' => Hash::make('superpass'),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            $user->roles()->sync([$superAdminRole->id]);

            $message = 'User superuser created/updated and assigned SUPER-ADMIN role.';
            Log::info($message);
            return $message;

        } catch (\Exception $e) {
            $errorMessage = 'Failed to create super user.';
            Log::error($errorMessage, ['error' => $e->getMessage()]);
            return $errorMessage . ' Check logs for details.';
        }
    }
}
