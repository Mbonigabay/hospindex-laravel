<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteService
{
    /**
     * List user favorites.
     */
    public function getUserFavorites(User $user): LengthAwarePaginator
    {
        return $user->favorites()->with('favoritable')->paginate();
    }

    /**
     * Toggle favorite status.
     */
    public function toggleFavorite(User $user, int $favoritableId, string $favoritableType): array
    {
        $favorite = $user->favorites()
            ->where('favoritable_id', $favoritableId)
            ->where('favoritable_type', $favoritableType)
            ->first();

        if ($favorite) {
            $favorite->delete();
            return ['message' => 'Removed from favorites', 'status' => 'removed'];
        }

        $user->favorites()->create([
            'favoritable_id' => $favoritableId,
            'favoritable_type' => $favoritableType,
        ]);

        return ['message' => 'Added to favorites', 'status' => 'added'];
    }
}
