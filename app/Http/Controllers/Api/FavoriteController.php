<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FavoriteResource;
use App\Services\FavoriteService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;

use OpenApi\Attributes as OA;

class FavoriteController extends Controller
{
    public function __construct(
        protected FavoriteService $favoriteService
    ) {}

    #[OA\Get(
        path: '/v1/favorites',
        summary: 'List user favorites',
        description: "Retrieve a paginated list of the authenticated user's favorites.",
        security: [['bearerAuth' => []]],
        tags: ['Favorites'],
        responses: [
            new OA\Response(response: 200, description: 'Successful operation'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        $favorites = $this->favoriteService->getUserFavorites($request->user());
        return FavoriteResource::collection($favorites);
    }

    #[OA\Post(
        path: '/v1/favorites/toggle',
        summary: 'Toggle favorite',
        description: "Add or remove a provider from the user's favorites.",
        security: [['bearerAuth' => []]],
        tags: ['Favorites'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['favoritable_id', 'favoritable_type'],
                properties: [
                    new OA\Property(property: 'favoritable_id', type: 'integer', example: 1),
                    new OA\Property(property: 'favoritable_type', type: 'string', enum: ['App\Models\Doctor', 'App\Models\Hospital'], example: 'App\Models\Doctor'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Status changed'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function toggle(Request $request): JsonResponse
    {
        $request->validate([
            'favoritable_id' => 'required|integer',
            'favoritable_type' => 'required|string|in:App\Models\Doctor,App\Models\Hospital',
        ]);

        $result = $this->favoriteService->toggleFavorite(
            $request->user(),
            $request->favoritable_id,
            $request->favoritable_type
        );

        return response()->json($result);
    }
}
