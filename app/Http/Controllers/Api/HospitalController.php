<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HospitalResource;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use OpenApi\Attributes as OA;

class HospitalController extends Controller
{
    #[OA\Get(
        path: '/v1/hospitals',
        summary: 'List all hospitals',
        description: 'Retrieve a paginated list of hospitals with optional search and filtering.',
        tags: ['Hospitals'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', description: 'Search by name or description', required: false, schema: new OA\Schema(type: 'string')),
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
        $query = Hospital::search($request->get('search', ''))
            ->when($request->get('city'), function ($search, $city) {
                return $search->where('city', $city);
            })
            ->when($request->get('district'), function ($search, $district) {
                return $search->where('district', $district);
            });

        $hospitals = $query->query(function ($query) {
            return $query->with(['insurances'])->withCount('doctors')->where('is_active', true);
        })->paginate($request->get('per_page', 15));

        return HospitalResource::collection($hospitals);
    }

    #[OA\Get(
        path: '/v1/hospitals/{hospital}',
        summary: 'Get hospital details',
        description: 'Retrieve detailed information about a specific hospital.',
        tags: ['Hospitals'],
        parameters: [
            new OA\Parameter(name: 'hospital', in: 'path', description: 'Hospital ID', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful operation'),
            new OA\Response(response: 404, description: 'Hospital not found'),
        ]
    )]
    public function show(Hospital $hospital): HospitalResource
    {
        return new HospitalResource($hospital->load(['insurances', 'doctors']));
    }
}
