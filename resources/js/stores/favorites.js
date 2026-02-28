import { defineStore } from 'pinia';
import { ref } from 'vue';
import axios from 'axios';
import { useAuthStore } from './auth';

export const useFavoriteStore = defineStore('favorites', () => {
  const favoriteIds = ref([]); // List of IDs favorited by the user
  const auth = useAuthStore();

  const fetchFavorites = async () => {
    if (!auth.isLoggedIn) return;
    
    try {
      const { data } = await axios.get('/api/v1/favorites');
      // Assume data is an array of favorite objects or a paginated response
      // We extract the identifiers to keep it simple for checking is_favorite
      favoriteIds.value = data.data.map(f => `${f.favoritable_type}:${f.favoritable_id}`);
    } catch (e) {
      console.error('Failed to fetch favorites', e);
    }
  };

  const toggleFavorite = async (provider, type) => {
    if (!auth.isLoggedIn) {
      return false;
    }

    const key = `${type === 'doctor' ? 'App\\Models\\Doctor' : 'App\\Models\\Hospital'}:${provider.id}`;
    
    try {
       await axios.post('/api/v1/favorites/toggle', {
        favoritable_id: provider.id,
        favoritable_type: type === 'doctor' ? 'doctor' : 'hospital'
      });

      if (favoriteIds.value.includes(key)) {
        favoriteIds.value = favoriteIds.value.filter(id => id !== key);
      } else {
        favoriteIds.value.push(key);
      }
      return true;
    } catch (e) {
      console.error('Toggle favorite failed', e);
      return false;
    }
  };

  const isFavorited = (providerId, type) => {
    const key = `${type === 'doctor' ? 'App\\Models\\Doctor' : 'App\\Models\\Hospital'}:${providerId}`;
    return favoriteIds.value.includes(key);
  };

  return {
    favoriteIds,
    fetchFavorites,
    toggleFavorite,
    isFavorited
  };
});
