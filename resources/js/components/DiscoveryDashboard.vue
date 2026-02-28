<template>
  <div class="min-h-screen bg-slate-50 p-6 md:p-12">
    <div class="max-w-7xl mx-auto">
      <header class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
          <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight">Discovery <span class="text-indigo-600 italic">Hub</span></h1>
          <p class="text-slate-500 mt-3 text-lg">Browse {{ total }} certified healthcare providers in your area.</p>
        </div>
        
        <!-- Type Toggle -->
        <div class="flex p-1.5 bg-slate-200/50 rounded-2xl backdrop-blur-sm">
          <button 
            @click="type = 'doctor'; fetchProviders()"
            :class="type === 'doctor' ? 'bg-white shadow-sm text-indigo-600' : 'text-slate-500 hover:text-slate-700'"
            class="px-6 py-2.5 rounded-xl font-bold transition-all flex items-center gap-2"
          >
            <User class="w-5 h-5" /> Doctors
          </button>
          <button 
            @click="type = 'hospital'; fetchProviders()"
            :class="type === 'hospital' ? 'bg-white shadow-sm text-indigo-600' : 'text-slate-500 hover:text-slate-700'"
            class="px-6 py-2.5 rounded-xl font-bold transition-all flex items-center gap-2"
          >
            <Building2 class="w-5 h-5" /> Hospitals
          </button>
        </div>
      </header>

      <!-- Search & Filters -->
      <div class="bg-white rounded-[2rem] shadow-2xl shadow-slate-200/40 p-8 md:p-10 border border-slate-100 mb-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
           <div class="lg:col-span-6 relative">
             <input 
               v-model="search"
               @input="debounceFetch"
               type="text" 
               :placeholder="type === 'doctor' ? 'Search doctors, specialties...' : 'Search hospitals, services...'" 
               class="w-full pl-14 pr-4 py-5 rounded-2xl border-2 border-slate-50 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition-all outline-none text-lg font-medium"
             >
             <Search class="w-6 h-6 absolute left-5 top-1/2 -translate-y-1/2 text-slate-400" />
           </div>
           
           <div class="lg:col-span-3">
             <select 
               v-model="city" 
               @change="fetchProviders"
               class="w-full px-5 py-5 rounded-2xl border-2 border-slate-50 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition-all outline-none text-lg font-medium appearance-none"
             >
               <option value="">All Cities</option>
               <option v-for="c in metadata.locations?.cities" :key="c" :value="c">{{ c }}</option>
             </select>
           </div>

           <div class="lg:col-span-3">
             <select 
               v-model="district" 
               @change="fetchProviders"
               class="w-full px-5 py-5 rounded-2xl border-2 border-slate-50 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition-all outline-none text-lg font-medium appearance-none"
             >
               <option value="">All Districts</option>
               <option v-for="d in metadata.locations?.districts" :key="d" :value="d">{{ d }}</option>
             </select>
           </div>
        </div>
      </div>

      <!-- Results Grid -->
      <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div v-for="i in 6" :key="i" class="h-[400px] bg-white rounded-3xl border border-slate-100 p-6 flex flex-col">
          <div class="flex gap-4 mb-6">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 animate-pulse"></div>
            <div class="flex-1 space-y-3">
              <div class="h-6 w-3/4 bg-slate-100 rounded-lg animate-pulse"></div>
              <div class="h-4 w-1/2 bg-slate-100 rounded-lg animate-pulse"></div>
            </div>
          </div>
          <div class="space-y-3 mb-8">
            <div class="h-4 bg-slate-50 rounded-lg animate-pulse"></div>
            <div class="h-4 bg-slate-50 rounded-lg animate-pulse"></div>
          </div>
          <div class="mt-auto h-12 bg-slate-100 rounded-2xl animate-pulse"></div>
        </div>
      </div>

      <div v-else-if="providers.length > 0">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
          <ProviderCard 
            v-for="provider in providers" 
            :key="provider.id" 
            :provider="provider" 
            :type="type"
            @toggle-favorite="handleFavorite"
          />
        </div>

        <!-- Pagination -->
        <div v-if="lastPage > 1" class="flex justify-center items-center gap-4">
          <button 
            @click="page--; fetchProviders()"
            :disabled="page === 1"
            class="p-4 rounded-2xl bg-white border border-slate-200 text-slate-600 hover:text-indigo-600 hover:border-indigo-200 disabled:opacity-30 transition-all"
          >
            <ChevronLeft class="w-6 h-6" />
          </button>
          <span class="font-bold text-slate-900 px-6 py-3 bg-white border border-slate-200 rounded-2xl">{{ page }} / {{ lastPage }}</span>
          <button 
            @click="page++; fetchProviders()"
            :disabled="page === lastPage"
            class="p-4 rounded-2xl bg-white border border-slate-200 text-slate-600 hover:text-indigo-600 hover:border-indigo-200 disabled:opacity-30 transition-all"
          >
            <ChevronRight class="w-6 h-6" />
          </button>
        </div>
      </div>

      <div v-else class="text-center py-24">
        <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-400">
          <SearchX class="w-12 h-12" />
        </div>
        <h3 class="text-2xl font-bold text-slate-900 mb-2">No results found</h3>
        <p class="text-slate-500">Try adjusting your search filters or browse all providers.</p>
        <button @click="resetFilters" class="mt-6 text-indigo-600 font-bold hover:underline">Clear all filters</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import axios from 'axios';
import { 
  User, 
  Building2, 
  Search, 
  SearchX, 
  ChevronLeft, 
  ChevronRight 
} from 'lucide-vue-next';
import ProviderCard from './ProviderCard.vue';

import { useFavoriteStore } from '../stores/favorites';

const type = ref('doctor');
const search = ref('');
const city = ref('');
const district = ref('');
const page = ref(1);
const loading = ref(true);
const providers = ref([]);
const total = ref(0);
const lastPage = ref(1);
const metadata = ref({});

const favorites = useFavoriteStore();

const fetchMetadata = async () => {
  try {
    const { data } = await axios.get('/api/v1/metadata');
    metadata.value = data;
  } catch (e) {
    console.error('Failed to fetch metadata', e);
  }
};

const fetchProviders = async () => {
  loading.value = true;
  try {
    const endpoint = type.value === 'doctor' ? '/api/v1/doctors' : '/api/v1/hospitals';
    const { data } = await axios.get(endpoint, {
      params: {
        search: search.value,
        city: city.value,
        district: district.value,
        page: page.value,
        per_page: 9
      }
    });
    providers.value = data.data;
    total.value = data.meta.total;
    lastPage.value = data.meta.last_page;
  } catch (e) {
    console.error('Failed to fetch providers', e);
  } finally {
    loading.value = false;
  }
};

let debounceTimeout;
const debounceFetch = () => {
  clearTimeout(debounceTimeout);
  debounceTimeout = setTimeout(() => {
    page.value = 1;
    fetchProviders();
  }, 500);
};

const resetFilters = () => {
  search.value = '';
  city.value = '';
  district.value = '';
  page.value = 1;
  fetchProviders();
};

const handleFavorite = (provider) => {
  // Logic is now handled within ProviderCard using the favorites store
};

onMounted(() => {
  fetchMetadata();
  fetchProviders();
  favorites.fetchFavorites();
});
</script>
