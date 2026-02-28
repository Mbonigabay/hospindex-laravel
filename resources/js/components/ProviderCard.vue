<template>
  <div class="group bg-white rounded-3xl p-6 border border-slate-100 hover:border-indigo-100 transition-all duration-300 hover:shadow-2xl hover:shadow-indigo-100/50 relative overflow-hidden">
    <!-- Favorite Toggle -->
    <button 
      @click="handleToggle"
      class="absolute top-4 right-4 z-10 p-2 rounded-xl bg-slate-50 text-slate-400 hover:text-red-500 hover:bg-red-50 transition-all active:scale-90"
      :class="{ 'text-red-500 bg-red-50': isFavorited }"
    >
      <Heart :class="{ 'fill-current': isFavorited }" class="w-5 h-5" />
    </button>

    <div class="flex flex-col h-full">
      <div class="flex items-start gap-4 mb-4">
        <div class="w-16 h-16 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
          <component :is="type === 'doctor' ? User : Building2" class="w-8 h-8" />
        </div>
        <div>
          <h3 class="text-xl font-bold text-slate-900 group-hover:text-indigo-600 transition-colors leading-tight">
            {{ provider.full_name || provider.name }}
          </h3>
          <p class="text-indigo-600 font-semibold text-sm mt-1 uppercase tracking-wider">
            {{ type === 'doctor' ? provider.specialties?.[0]?.name : 'Hospital' }}
          </p>
        </div>
      </div>

      <p class="text-slate-500 text-sm line-clamp-3 mb-6 leading-relaxed flex-grow">
        {{ provider.bio || provider.description }}
      </p>

      <div class="space-y-3 pt-6 border-t border-slate-50">
        <div class="flex items-center gap-2 text-slate-500 text-sm">
          <MapPin class="w-4 h-4 text-slate-400" />
          <span>{{ provider.city }}, {{ provider.district }}</span>
        </div>
        <div v-if="type === 'hospital' && provider.doctors_count > 0" class="flex items-center gap-2 text-slate-500 text-sm">
          <Users class="w-4 h-4 text-slate-400" />
          <span>{{ provider.doctors_count }} Doctors Available</span>
        </div>
      </div>

      <button class="mt-8 w-full py-3 rounded-2xl bg-slate-50 text-slate-900 font-bold hover:bg-indigo-600 hover:text-white transition-all active:scale-95 flex items-center justify-center gap-2">
        See Profile
        <ArrowRight class="w-4 h-4" />
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { User, Building2, MapPin, Heart, ArrowRight, Users } from 'lucide-vue-next';
import { useFavoriteStore } from '../stores/favorites';

const props = defineProps({
  provider: Object,
  type: String // 'doctor' or 'hospital'
});

const favorites = useFavoriteStore();
const isFavorited = computed(() => favorites.isFavorited(props.provider.id, props.type));

const handleToggle = () => {
  favorites.toggleFavorite(props.provider, props.type).then(success => {
    if (!success) {
      alert('Please sign in to save favorites!');
    }
  });
};
</script>
