<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DoctorResource;
use App\Services\DoctorService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use OpenApi\Attributes as OA;

class DoctorController extends Controller
{
    public function __construct(
        protected DoctorService $doctorService
    ) {}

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
        $doctors = $this->doctorService->searchDoctors($request);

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
        return new DoctorResource($this->doctorService->getDoctorDetails($doctor));
    }
}
