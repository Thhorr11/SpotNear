<template>
  <div class="space-y-5">
    <div>
      <p class="text-sm font-semibold text-sport-primary">Peta interaktif</p>
      <h1 class="text-3xl font-bold text-slate-950">Lokasi tempat olahraga</h1>
    </div>
    <FilterBar :categories="categories" :filters="filters" @apply="applyFilter" />
    <p v-if="locationStore.error" class="rounded-lg bg-yellow-50 p-3 text-sm text-yellow-700">{{ locationStore.error }}</p>
    <MapView :places="placeStore.places" :user-location="userLocation" />
    <section class="space-y-4">
      <div>
        <h2 class="text-2xl font-bold text-slate-950">Tempat fasilitas olahraga</h2>
        <p class="mt-1 text-sm text-slate-500">Daftar tempat sesuai kategori dan radius yang sedang diterapkan pada peta.</p>
      </div>
      <LoadingSpinner v-if="placeStore.loading" />
      <EmptyState
        v-else-if="!placeStore.places.length"
        title="Tempat tidak ditemukan"
        description="Coba pilih radius yang lebih besar atau kategori lain."
      />
      <PlaceList v-else :places="placeStore.places" @toggle-favorite="toggleFavorite" />
    </section>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from "vue";
import EmptyState from "../components/common/EmptyState.vue";
import LoadingSpinner from "../components/common/LoadingSpinner.vue";
import FilterBar from "../components/filters/FilterBar.vue";
import MapView from "../components/map/MapView.vue";
import PlaceList from "../components/places/PlaceList.vue";
import { getCategories } from "../services/categoryService";
import { addFavorite, removeFavorite } from "../services/favoriteService";
import { useLocationStore } from "../stores/locationStore";
import { usePlaceStore } from "../stores/placeStore";

const categories = ref([]);
const filters = reactive({ category_id: "", radius: 3000 });
const placeStore = usePlaceStore();
const locationStore = useLocationStore();
const userLocation = computed(() =>
  locationStore.latitude ? { latitude: locationStore.latitude, longitude: locationStore.longitude } : null,
);

const applyFilter = async (value) => {
  Object.assign(filters, value);
  await placeStore.fetchPlaces(filters);
};

const toggleFavorite = async (place) => {
  if (place.is_favorite) await removeFavorite(place.id);
  else await addFavorite(place.id);
  await placeStore.fetchPlaces(filters);
};

onMounted(async () => {
  categories.value = (await getCategories()).data.data;
  await placeStore.fetchPlaces(filters);
  try {
    await locationStore.getUserLocation();
  } catch {
    // Pesan ditampilkan dari store.
  }
});
</script>
