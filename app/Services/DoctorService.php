<?php

namespace App\Services;

use App\Models\Doctor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class DoctorService
{
    /**
     * Search and filter doctors.
     */
    public function searchDoctors(Request $request): LengthAwarePaginator
    {
        $perPage = $request->get('per_page', 15);

        $query = Doctor::search($request->get('search', ''))
            ->when($request->get('city'), function ($search, $city) {
                return $search->where('city', $city);
            })
            ->when($request->get('district'), function ($search, $district) {
                return $search->where('district', $district);
            });

        return $query->query(function ($query) {
            return $query->with(['specialties', 'hospitals'])->where('is_active', true);
        })->paginate($perPage);
    }

    /**
     * Get a specific doctor with relations.
     */
    public function getDoctorDetails(Doctor $doctor): Doctor
    {
        return $doctor->load(['specialties', 'hospitals']);
    }
}
