<template>
  <div class="space-y-5">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="text-sm font-semibold text-sport-primary">Rekomendasi</p>
        <h1 class="text-3xl font-bold text-slate-950">Tempat terdekat untuk Anda</h1>
      </div>
      <BaseButton variant="outline" :loading="locationStore.loading" @click="loadLocation">Gunakan Lokasi Saya</BaseButton>
    </div>
    <FilterBar :categories="categories" :filters="filters" @apply="loadRecommendations" />
    <p v-if="locationStore.error" class="rounded-lg bg-yellow-50 p-3 text-sm text-yellow-700">{{ locationStore.error }}</p>
    <LoadingSpinner v-if="placeStore.loading" />
    <EmptyState v-else-if="!placeStore.recommendations.length" title="Belum ada rekomendasi" description="Aktifkan lokasi atau ubah filter untuk mencari tempat." />
    <PlaceList v-else :places="placeStore.recommendations" @toggle-favorite="toggleFavorite" />
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from "vue";
import BaseButton from "../components/common/BaseButton.vue";
import EmptyState from "../components/common/EmptyState.vue";
import LoadingSpinner from "../components/common/LoadingSpinner.vue";
import FilterBar from "../components/filters/FilterBar.vue";
import PlaceList from "../components/places/PlaceList.vue";
import { getCategories } from "../services/categoryService";
import { addFavorite, removeFavorite } from "../services/favoriteService";
import { useLocationStore } from "../stores/locationStore";
import { usePlaceStore } from "../stores/placeStore";

const categories = ref([]);
const filters = reactive({ category_id: "", radius: 3000 });
const locationStore = useLocationStore();
const placeStore = usePlaceStore();

const params = () => ({
  ...filters,
  latitude: locationStore.latitude,
  longitude: locationStore.longitude,
});

const loadLocation = async () => {
  try {
    await locationStore.getUserLocation();
  } catch {
    // Pesan ditampilkan dari store.
  }
  await placeStore.fetchRecommendations(params());
};

const loadRecommendations = async (value) => {
  Object.assign(filters, value);
  await placeStore.fetchRecommendations(params());
};

const toggleFavorite = async (place) => {
  if (place.is_favorite) await removeFavorite(place.id);
  else await addFavorite(place.id);
  await placeStore.fetchRecommendations(params());
};

onMounted(async () => {
  categories.value = (await getCategories()).data.data;
  await loadLocation();
});
</script>
