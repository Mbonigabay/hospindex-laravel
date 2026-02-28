<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Insurance;
use App\Models\Specialty;
use Illuminate\Http\JsonResponse;

use OpenApi\Attributes as OA;

class MetaDataController extends Controller
{
    #[OA\Get(
        path: '/v1/metadata',
        summary: 'Get API metadata',
        description: 'Retrieve metadata for filtering, including specialties, insurances, and locations.',
        tags: ['Metadata'],
        responses: [
            new OA\Response(response: 200, description: 'Successful operation'),
        ]
    )]
    public function index(): JsonResponse
    {
        return response()->json([
            'specialties' => Specialty::orderBy('name')->get(['id', 'name']),
            'insurances' => Insurance::where('is_active', true)->orderBy('name')->get(['id', 'name', 'code']),
            'locations' => [
                'cities' => array_values(array_unique(array_merge(
                    Doctor::distinct()->pluck('city')->toArray(),
                    Hospital::distinct()->pluck('city')->toArray()
                ))),
                'districts' => array_values(array_unique(array_merge(
                    Doctor::distinct()->pluck('district')->toArray(),
                    Hospital::distinct()->pluck('district')->toArray()
                ))),
            ]
        ]);
    }
}
