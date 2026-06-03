<template>
  <div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="text-sm font-semibold text-sport-primary">Admin</p>
        <h1 class="text-3xl font-bold text-slate-950">CRUD Tempat Fasilitas</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola tempat olahraga indoor yang tampil pada halaman user, rekomendasi, dan peta.</p>
      </div>
      <RouterLink to="/admin/places/create" class="rounded-lg bg-sport-primary px-4 py-2.5 text-sm font-semibold text-white">Tambah tempat</RouterLink>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
      <LoadingSpinner v-if="loading" class="m-5" />
      <div v-else class="overflow-x-auto">
        <table class="w-full min-w-[880px] text-left text-sm">
          <thead class="bg-slate-100 text-slate-600">
            <tr>
              <th class="px-4 py-3">Gambar</th>
              <th class="px-4 py-3">Nama</th>
              <th class="px-4 py-3">Kategori</th>
              <th class="px-4 py-3">Alamat</th>
              <th class="px-4 py-3">Jam buka</th>
              <th class="px-4 py-3">Rating</th>
              <th class="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="place in places" :key="place.id" class="border-t border-slate-100">
              <td class="px-4 py-3">
                <img :src="place.image_url || fallbackImage" :alt="place.name" class="h-14 w-20 rounded-lg object-cover" loading="lazy" />
              </td>
              <td class="px-4 py-3 font-semibold text-slate-900">{{ place.name }}</td>
              <td class="px-4 py-3 text-slate-600">{{ place.category?.name || "-" }}</td>
              <td class="max-w-xs px-4 py-3 text-slate-600">{{ place.address }}</td>
              <td class="px-4 py-3 text-slate-600">{{ place.opening_hours || "-" }}</td>
              <td class="px-4 py-3 text-slate-600">{{ place.rating || 0 }}</td>
              <td class="px-4 py-3">
                <div class="flex gap-2">
                  <RouterLink :to="`/admin/places/${place.id}/edit`" class="rounded-md border border-slate-300 px-3 py-1.5 font-semibold">Edit</RouterLink>
                  <button type="button" class="rounded-md bg-red-50 px-3 py-1.5 font-semibold text-sport-danger" @click="remove(place.id)">Hapus</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <EmptyState v-if="!loading && !places.length" title="Belum ada tempat fasilitas" description="Klik tombol tambah tempat untuk membuat data baru." />
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import EmptyState from "../../components/common/EmptyState.vue";
import LoadingSpinner from "../../components/common/LoadingSpinner.vue";
import { deletePlace, getAdminPlaces } from "../../services/placeService";

const places = ref([]);
const loading = ref(false);
const fallbackImage = "https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=900&q=80";

const load = async () => {
  loading.value = true;
  places.value = (await getAdminPlaces()).data.data;
  loading.value = false;
};

const remove = async (id) => {
  await deletePlace(id);
  await load();
};

onMounted(load);
</script>
