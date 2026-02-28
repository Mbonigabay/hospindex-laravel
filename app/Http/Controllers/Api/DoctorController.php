<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DoctorResource;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use OpenApi\Attributes as OA;

class DoctorController extends Controller
{
    #[OA\Get(
        path: '/v1/doctors',
        summary: 'List all doctors',
        description: 'Retrieve a paginated list of doctors with optional search and filtering.',
        tags: ['Doctors'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', description: 'Search by name or bio', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'city', in: 'query', description: 'Filter by city', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'district', in: 'query', description: 'Filter by district', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'per_page', in: 'query', description: 'Items per page', required: false, schema: new OA\Schema(type: 'integer', default: 15)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful operation'),
        ]
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Doctor::search($request->get('search', ''))
            ->when($request->get('city'), function ($search, $city) {
                return $search->where('city', $city);
            })
            ->when($request->get('district'), function ($search, $district) {
                return $search->where('district', $district);
            });

        $doctors = $query->query(function ($query) {
            return $query->with(['specialties', 'hospitals'])->where('is_active', true);
        })->paginate($request->get('per_page', 15));

        return DoctorResource::collection($doctors);
    }

    #[OA\Get(
        path: '/v1/doctors/{doctor}',
        summary: 'Get doctor details',
        description: 'Retrieve detailed information about a specific doctor.',
        tags: ['Doctors'],
        parameters: [
            new OA\Parameter(name: 'doctor', in: 'path', description: 'Doctor ID', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful operation'),
            new OA\Response(response: 404, description: 'Doctor not found'),
        ]
    )]
    public function show(Doctor $doctor): DoctorResource
    {
        return new DoctorResource($doctor->load(['specialties', 'hospitals']));
    }
}
