<?php

namespace App\Services;

use App\Models\Membre;
use Illuminate\Database\Eloquent\Model;

class MembreService extends BaseService
{
    public function __construct(Membre $model)
    {
        $this->model = $model;
    }

    public function getAllMembres()
    {
        return $this->model->with('user', 'type')->get();
    }

    public function getMembreById($membreId)
    {
        return $this->model->with('user', 'type')->find($membreId);
    }

    private function prepareData(array $data): array
    {
        // Set empty strings to null for specific fields
        $nullableFields = ['email', 'date_naissance', 'beneficiaire', 'telephone1'];
        foreach ($nullableFields as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        // Convert specific fields to uppercase
        $uppercaseFields = ['nom', 'prenom', 'beneficiaire'];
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

    public function update(Model $membre, array $data)
    {
        $data = $this->prepareData($data);
        return parent::update($membre, $data);
    }
}
