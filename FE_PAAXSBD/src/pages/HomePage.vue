<template>
  <div class="space-y-10">
    <section class="grid items-center gap-8 rounded-2xl bg-slate-950 p-6 text-white sm:p-8 lg:grid-cols-[1.1fr_.9fr]">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-green-300">SportNear Sumbersari</p>
        <h1 class="mt-3 max-w-3xl text-4xl font-black leading-tight sm:text-5xl">Temukan tempat olahraga indoor terdekat.</h1>
        <p class="mt-4 max-w-2xl text-slate-300">Cari futsal, badminton, fitness, dan lapangan indoor lain berdasarkan kategori, rating, jarak, dan lokasi Anda.</p>
        <div class="mt-6 flex flex-wrap gap-3">
          <RouterLink to="/recommendations" class="rounded-lg bg-sport-primary px-5 py-3 text-sm font-bold text-white">Cari Rekomendasi</RouterLink>
          <RouterLink to="/map" class="rounded-lg bg-white px-5 py-3 text-sm font-bold text-slate-950">Lihat Peta</RouterLink>
        </div>
      </div>
      <div class="rounded-xl bg-white/10 p-4">
        <MapView :places="mapPlaces" />
      </div>
    </section>

    <section class="space-y-4">
      <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <p class="text-sm font-semibold text-sport-primary">Tempat populer</p>
          <h2 class="text-2xl font-bold text-slate-950">Pilihan olahraga indoor</h2>
        </div>
        <RouterLink to="/recommendations" class="text-sm font-semibold text-sport-primary">Lihat semua</RouterLink>
      </div>
      <LoadingSpinner v-if="placeStore.loading" />
      <EmptyState v-else-if="!featuredPlaces.length" />
      <PlaceList v-else :places="featuredPlaces" @toggle-favorite="toggleFavorite" />
    </section>
  </div>
</template>

<script setup>
import { computed, onMounted } from "vue";
import EmptyState from "../components/common/EmptyState.vue";
import LoadingSpinner from "../components/common/LoadingSpinner.vue";
import MapView from "../components/map/MapView.vue";
import PlaceList from "../components/places/PlaceList.vue";
import { addFavorite, removeFavorite } from "../services/favoriteService";
import { usePlaceStore } from "../stores/placeStore";

const placeStore = usePlaceStore();
const featuredPlaces = computed(() => placeStore.places.slice(0, 3));
const mapPlaces = computed(() => placeStore.places);

const toggleFavorite = async (place) => {
  if (place.is_favorite) await removeFavorite(place.id);
  else await addFavorite(place.id);
  await placeStore.fetchPlaces();
};

onMounted(() => placeStore.fetchPlaces());
</script>
