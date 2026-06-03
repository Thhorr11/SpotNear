<template>
  <div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="text-sm font-semibold text-sport-primary">Admin</p>
        <h1 class="text-3xl font-bold text-slate-950">Dashboard Admin</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola tempat fasilitas olahraga dan data master aplikasi SportNear.</p>
      </div>
      <RouterLink to="/admin/places/create" class="rounded-lg bg-sport-primary px-4 py-2.5 text-sm font-semibold text-white">
        Tambah Tempat
      </RouterLink>
    </div>

    <LoadingSpinner v-if="loading" />
    <template v-else>
      <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div v-for="card in cards" :key="card.label" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
          <p class="text-sm font-medium text-slate-500">{{ card.label }}</p>
          <p class="mt-2 text-3xl font-black text-slate-950">{{ card.value }}</p>
        </div>
      </div>

      <section class="grid gap-4 lg:grid-cols-2">
        <RouterLink
          to="/admin/places"
          class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-sport-primary hover:shadow-md"
        >
          <p class="text-sm font-semibold text-sport-primary">CRUD Tempat Fasilitas</p>
          <h2 class="mt-2 text-xl font-bold text-slate-950">Kelola data tempat olahraga</h2>
          <p class="mt-2 text-sm text-slate-500">Tambah, edit, dan hapus data nama tempat, kategori, alamat, koordinat, rating, serta link Google Maps.</p>
        </RouterLink>

        <RouterLink
          to="/admin/master-data"
          class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-sport-secondary hover:shadow-md"
        >
          <p class="text-sm font-semibold text-sport-secondary">Data Master</p>
          <h2 class="mt-2 text-xl font-bold text-slate-950">Kelola kategori olahraga</h2>
          <p class="mt-2 text-sm text-slate-500">Atur kategori master seperti Futsal, Badminton, Fitness, Basket, dan kategori olahraga indoor lainnya.</p>
        </RouterLink>
      </section>

      <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
          <div>
            <p class="text-sm font-semibold text-sport-secondary">Analisis Spasial</p>
            <h2 class="text-xl font-bold text-slate-950">Metrik wilayah dan buffer fasilitas</h2>
          </div>
          <p class="text-xs font-semibold text-slate-500">PostGIS: ST_Area, ST_Length, ST_Buffer, ST_Intersects</p>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
          <div v-for="metric in spatialMetricCards" :key="metric.label" class="rounded-lg bg-slate-50 p-4">
            <p class="text-sm font-medium text-slate-500">{{ metric.label }}</p>
            <p class="mt-2 text-2xl font-black text-slate-950">{{ metric.value }}</p>
          </div>
        </div>

        <form class="grid gap-3 md:grid-cols-[1fr_1fr_1fr_auto]" @submit.prevent="loadBufferAnalysis">
          <BaseInput v-model="bufferForm.latitude" label="Latitude titik buffer" />
          <BaseInput v-model="bufferForm.longitude" label="Longitude titik buffer" />
          <BaseInput v-model="bufferForm.radius" label="Radius meter" />
          <BaseButton class="self-end" type="submit" :loading="bufferLoading">Analisis</BaseButton>
        </form>

        <div class="overflow-hidden rounded-lg border border-slate-200">
          <div class="flex items-center justify-between gap-3 border-b border-slate-100 bg-slate-50 px-4 py-3">
            <p class="text-sm font-bold text-slate-700">Fasilitas dalam buffer</p>
            <span class="text-xs font-semibold text-slate-500">{{ bufferPlaces.length }} tempat</span>
          </div>
          <div v-if="!bufferPlaces.length" class="p-4 text-sm text-slate-500">Belum ada hasil analisis buffer.</div>
          <table v-else class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500">
              <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Jarak</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="place in bufferPlaces" :key="place.id" class="border-t border-slate-100">
                <td class="px-4 py-3 font-semibold text-slate-900">{{ place.name }}</td>
                <td class="px-4 py-3 text-slate-600">{{ place.category?.name || "-" }}</td>
                <td class="px-4 py-3 text-slate-600">{{ formatDistance(place.distance) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="grid gap-4 xl:grid-cols-[1.4fr_.8fr]">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
          <div class="flex items-center justify-between gap-3 border-b border-slate-100 p-4">
            <h2 class="font-bold text-slate-950">Tempat fasilitas terbaru</h2>
            <RouterLink to="/admin/places" class="text-sm font-semibold text-sport-primary">Kelola</RouterLink>
          </div>
          <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500">
              <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Rating</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="place in recentPlaces" :key="place.id" class="border-t border-slate-100">
                <td class="px-4 py-3 font-semibold text-slate-900">{{ place.name }}</td>
                <td class="px-4 py-3 text-slate-600">{{ place.category?.name || "-" }}</td>
                <td class="px-4 py-3 text-slate-600">{{ place.rating || 0 }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
          <div class="flex items-center justify-between gap-3 border-b border-slate-100 p-4">
            <h2 class="font-bold text-slate-950">Data master kategori</h2>
            <RouterLink to="/admin/master-data" class="text-sm font-semibold text-sport-primary">Kelola</RouterLink>
          </div>
          <div class="divide-y divide-slate-100">
            <div v-for="category in masterCategories" :key="category.id" class="flex items-center justify-between p-4 text-sm">
              <span class="font-semibold text-slate-800">{{ category.name }}</span>
              <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-sport-primary">Aktif</span>
            </div>
          </div>
        </div>
      </section>
    </template>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import BaseButton from "../../components/common/BaseButton.vue";
import BaseInput from "../../components/common/BaseInput.vue";
import LoadingSpinner from "../../components/common/LoadingSpinner.vue";
import { getAdminCategories } from "../../services/categoryService";
import { getAdminDashboard, getAdminPlaces } from "../../services/placeService";
import { getSpatialBuffer, getSpatialMetrics } from "../../services/spatialService";
import { formatDistance } from "../../utils/formatDistance";

const stats = ref({});
const places = ref([]);
const categories = ref([]);
const spatialMetrics = ref({});
const bufferPlaces = ref([]);
const loading = ref(false);
const bufferLoading = ref(false);
const bufferForm = ref({
  latitude: "-8.1647",
  longitude: "113.7156",
  radius: "1000",
});

const cards = computed(() => [
  { label: "Total tempat", value: stats.value.total_places || places.value.length || 0 },
  { label: "Total kategori", value: stats.value.total_categories || categories.value.length || 0 },
  { label: "Total review", value: stats.value.total_reviews || 0 },
  { label: "Rating rata-rata", value: stats.value.average_rating || 0 },
]);
const recentPlaces = computed(() => places.value.slice(0, 5));
const masterCategories = computed(() => categories.value.slice(0, 6));
const spatialMetricCards = computed(() => [
  {
    label: "Luas Sumbersari",
    value: `${Number(spatialMetrics.value.sumbersari_area_meter_square || 0).toLocaleString("id-ID")} m2`,
  },
  {
    label: "Total jalan",
    value: Number(spatialMetrics.value.total_roads || 0).toLocaleString("id-ID"),
  },
  {
    label: "Panjang jalan",
    value: formatDistance(spatialMetrics.value.total_road_length_meter || 0),
  },
]);

const loadBufferAnalysis = async () => {
  bufferLoading.value = true;
  try {
    const response = await getSpatialBuffer(bufferForm.value);
    bufferPlaces.value = response.data.data.places || [];
  } finally {
    bufferLoading.value = false;
  }
};

onMounted(async () => {
  loading.value = true;
  const [dashboardResponse, placesResponse, categoriesResponse, metricsResponse] = await Promise.all([
    getAdminDashboard(),
    getAdminPlaces(),
    getAdminCategories(),
    getSpatialMetrics(),
  ]);
  stats.value = dashboardResponse.data.data;
  places.value = placesResponse.data.data;
  categories.value = categoriesResponse.data.data;
  spatialMetrics.value = metricsResponse.data.data;
  loading.value = false;
  await loadBufferAnalysis();
});
</script>
