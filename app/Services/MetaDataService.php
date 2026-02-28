<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Insurance;
use App\Models\Specialty;

class MetaDataService
{
    /**
     * Get metadata for filtering.
     */
    public function getMetaData(): array
    {
        return [
            'specialties' => Specialty::orderBy('name')->get(['id', 'name']),
            'insurances' => Insurance::where('is_active', true)->orderBy('name')->get(['id', 'name', 'code']),
            'locations' => [
                'cities' => $this->getUniqueCities(),
                'districts' => $this->getUniqueDistricts(),
            ]
        ];
    }

    /**
     * Get unique cities from both Doctors and Hospitals.
     */
    private function getUniqueCities(): array
    {
        return array_values(array_unique(array_merge(
            Doctor::distinct()->pluck('city')->toArray(),
            Hospital::distinct()->pluck('city')->toArray()
        )));
    }

    /**
     * Get unique districts from both Doctors and Hospitals.
     */
    private function getUniqueDistricts(): array
    {
        return array_values(array_unique(array_merge(
            Doctor::distinct()->pluck('district')->toArray(),
            Hospital::distinct()->pluck('district')->toArray()
        )));
    }
}
