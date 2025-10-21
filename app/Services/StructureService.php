<?php

namespace App\Services;

use App\Models\Structure;
use Illuminate\Http\UploadedFile;

class StructureService
{
    /**
     * Update or create the structure information.
     *
     * @param array $data The validated data from the form.
     * @param \Illuminate\Http\UploadedFile|null $newLogo The uploaded logo file.
     * @return \App\Models\Structure
     */
    public function saveStructure(array $data, ?UploadedFile $newLogo): Structure
    {
        // Convert name to uppercase
        if (isset($data['nom'])) {
            $data['nom'] = strtoupper($data['nom']);
        }

        // Handle file upload
        if ($newLogo) {
            $data['logo'] = $newLogo->store('logos', 'public');
        }

        // Update or create the single record for the structure
        $structure = Structure::updateOrCreate(['id' => 1], $data);

        return $structure;
    }
}
