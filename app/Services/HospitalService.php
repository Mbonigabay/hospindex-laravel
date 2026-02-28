<?php

namespace App\Services;

use App\Models\Hospital;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class HospitalService
{
    /**
     * Search and filter hospitals.
     */
    public function searchHospitals(Request $request): LengthAwarePaginator
    {
        $perPage = $request->get('per_page', 15);

        $query = Hospital::search($request->get('search', ''))
            ->when($request->get('city'), function ($search, $city) {
                return $search->where('city', $city);
            })
            ->when($request->get('district'), function ($search, $district) {
                return $search->where('district', $district);
            });

        return $query->query(function ($query) {
            return $query->with(['insurances'])->withCount('doctors')->where('is_active', true);
        })->paginate($perPage);
    }

    /**
     * Get a specific hospital with relations.
     */
    public function getHospitalDetails(Hospital $hospital): Hospital
    {
        return $hospital->load(['insurances', 'doctors']);
    }
}
