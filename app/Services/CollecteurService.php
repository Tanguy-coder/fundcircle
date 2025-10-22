<?php

namespace App\Services;

use App\Models\Collecteur;
use Illuminate\Database\Eloquent\Model;

class CollecteurService extends BaseService
{
    public function __construct(Collecteur $model)
    {
        $this->model = $model;
    }

    public function getAllCollecteurs()
    {
        return $this->model->with('user')->get();
    }

    public function getCollecteurById($collecteurId)
    {
        return $this->model->with('user')->find($collecteurId);
    }

    private function prepareData(array $data): array
    {
        // Convert specific fields to uppercase
        $uppercaseFields = ['nom', 'prenom'];
        foreach ($uppercaseFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = strtoupper($data[$field]);
            }
        }

        return $data;
    }

    public function create(array $data)
    {
        $data = $this->prepareData($data);
        return parent::create($data);
    }

    public function update(Model $collecteur, array $data)
    {
        $data = $this->prepareData($data);
        return parent::update($collecteur, $data);
    }
}
