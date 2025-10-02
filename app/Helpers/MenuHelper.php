<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class MenuHelper
{
    public static function getUserMenus()
    {
        $menu = config('menu');
        $user = Auth::user();

        if (!$user) {
            return [];
        }

        // Assuming the user has a method to get all permissions.
        // This is common with packages like spatie/laravel-permission.
        $permissions = $user->getAllPermissions()->pluck('code')->toArray();

        $hasPermission = function ($requiredPermissions) use ($permissions) {
            if (empty($requiredPermissions)) {
                return true; // No specific permission required.
            }
            // Check if user has at least one of the required permissions.
            return count(array_intersect($permissions, $requiredPermissions)) > 0;
        };

        $filteredMenu = [];
        foreach ($menu as $item) {
            // Case 1: Item has a submenu
            if (!empty($item['submenu'])) {
                $filteredSubmenus = array_filter($item['submenu'], function ($submenuItem) use ($hasPermission) {
                    return $hasPermission($submenuItem['allowedTo'] ?? []);
                });

                // If the submenu is not empty after filtering, add the parent menu item.
                if (!empty($filteredSubmenus)) {
                    $item['submenu'] = array_values($filteredSubmenus); // Reset array keys
                    $filteredMenu[] = $item;
                }
            }
            // Case 2: Item is a direct link
            else {
                if ($hasPermission($item['allowedTo'] ?? [])) {
                    $filteredMenu[] = $item;
                }
            }
        }

        return $filteredMenu;
    }
}
