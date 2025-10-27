<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Support\Facades\Log;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'username',
        'email',
        'telephone1',
        'telephone2',
        'adresse',
        'is_active',
        'membres_id',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->nom)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    /**
     * Get the user's full name
     */
    public function fullName(): string
    {
        return $this->nom . ' ' . $this->prenom;
    }

    public function membres()
    {
        return $this->belongsToMany(Membre::class);
    }

    public function cycles()
    {
        return $this->belongsToMany(Cycle::class);
    }

    public function adhesions()
    {
        return $this->hasMany(Adhesion::class);
    }

    public function restitutions()
    {
        return $this->hasMany(Restitution::class);
    }

    public function collectes()
    {
        return $this->hasMany(Collecte::class);
    }

    public function collecteurs()
    {
        return $this->hasMany(Collecteur::class);
    }

    public function collecteurProgs()
    {
        return $this->hasMany(CollecteurProg::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_users');
    }

    /**
     * Check if the user has a specific permission.
     *
     * @param string $permissionCode
     * @return bool
     */
    private ?Collection $allPermissions = null;

    public function hasPermissionTo(string $permissionCode): bool
    {
        $allPermissions = $this->getAllPermissions();

        if ($allPermissions->isEmpty()) {
            return false;
        }

        return $allPermissions->contains('code', $permissionCode);
    }

    /**
     * Get all permissions for the user, collected from all their roles.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAllPermissions(): Collection
    {
        if ($this->allPermissions === null) {
            $this->loadMissing('roles.permissions');

            $this->allPermissions = $this->roles->flatMap(function ($role) {
                return $role->permissions;
            })->unique('id');
        }

        return $this->allPermissions;
    }
}
