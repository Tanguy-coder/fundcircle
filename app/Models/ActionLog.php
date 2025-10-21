<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class ActionLog extends Model
{
    protected $fillable = ['user_id', 'username', 'action', 'description'];

    /**
     * Get the user-friendly text for the action.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function actionText(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->action) {
                'LOGIN_SUCCESS' => 'Connexion réussie',
                'LOGIN_FAILED' => 'Connexion échouée',
                default => (function () {
                    if (Str::startsWith($this->action, 'MODEL-')) {
                        $parts = explode('_', $this->action);
                        $actionType = array_pop($parts); // e.g., 'CREATED'
                        $modelPart = implode('_', $parts); // e.g., 'MODEL-TYPE'
                        $modelName = Str::after($modelPart, 'MODEL-'); // e.g., 'TYPE'

                        $translatedAction = match ($actionType) {
                            'CREATED' => 'Création',
                            'UPDATED' => 'Mise à jour',
                            'DELETED' => 'Suppression',
                            default => $actionType,
                        };

                        return "{$translatedAction} sur Modèle " . Str::title($modelName);
                    }
                    return $this->action; // Fallback for other actions
                })(),
            },
        );
    }

    /**
     * Get the bootstrap badge class for the action.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function badgeClass(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->action) {
                'LOGIN_SUCCESS' => 'badge-success',
                'LOGIN_FAILED', 'MODEL_DELETED' => 'badge-danger',
                'MODEL_CREATED' => 'badge-primary',
                'MODEL_UPDATED' => 'badge-info',
                default => 'badge-secondary',
            },
        );
    }
}