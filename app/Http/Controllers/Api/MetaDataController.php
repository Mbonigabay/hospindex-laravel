<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Insurance;
use App\Services\MetaDataService;
use Illuminate\Http\JsonResponse;

use OpenApi\Attributes as OA;

class MetaDataController extends Controller
{
    public function __construct(
        protected MetaDataService $metaDataService
    ) {}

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
        return response()->json($this->metaDataService->getMetaData());
    }
}
