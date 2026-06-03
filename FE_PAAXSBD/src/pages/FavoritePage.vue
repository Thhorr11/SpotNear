<template>
  <div class="space-y-5">
    <div>
      <p class="text-sm font-semibold text-sport-primary">Favorit</p>
      <h1 class="text-3xl font-bold text-slate-950">Tempat yang Anda simpan</h1>
    </div>
    <LoadingSpinner v-if="loading" />
    <EmptyState v-else-if="!favorites.length" title="Belum ada favorit" description="Simpan tempat dari halaman rekomendasi atau detail." />
    <PlaceList v-else :places="favorites" @toggle-favorite="remove" />
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import EmptyState from "../components/common/EmptyState.vue";
import LoadingSpinner from "../components/common/LoadingSpinner.vue";
import PlaceList from "../components/places/PlaceList.vue";
import { getFavorites, removeFavorite } from "../services/favoriteService";

const favorites = ref([]);
const loading = ref(false);

const load = async () => {
  loading.value = true;
  favorites.value = (await getFavorites()).data.data;
  loading.value = false;
};

const remove = async (place) => {
  await removeFavorite(place.id);
  await load();
};

onMounted(load);
</script>
