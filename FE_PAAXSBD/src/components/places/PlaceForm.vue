<template>
  <form class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" @submit.prevent="$emit('submit', form)">
    <div class="grid gap-4 md:grid-cols-2">
      <BaseInput v-model="form.name" label="Nama tempat" :error="errors.name" />
      <label class="block">
        <span class="mb-1.5 block text-sm font-medium text-slate-700">Kategori</span>
        <select v-model="form.category_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
          <option value="">Pilih kategori</option>
          <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
        </select>
        <span v-if="errors.category_id" class="mt-1 block text-xs text-sport-danger">{{ errors.category_id }}</span>
      </label>
      <BaseInput v-model="form.phone" label="Nomor telepon" />
      <BaseInput v-model="form.opening_hours" label="Jam buka" />
      <label class="block">
        <span class="mb-1.5 block text-sm font-medium text-slate-700">Gambar fasilitas</span>
        <input
          accept="image/jpeg,image/png,image/webp"
          class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-sport-primary file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-white"
          type="file"
          @change="handleImageChange"
        />
        <span v-if="errors.image_file" class="mt-1 block text-xs text-sport-danger">{{ errors.image_file }}</span>
        <img v-if="imagePreview" :src="imagePreview" alt="Preview gambar fasilitas" class="mt-3 h-28 w-44 rounded-lg object-cover" />
      </label>
      <BaseInput v-model="form.google_maps_url" label="Google Maps URL" />
      <BaseInput v-model="form.latitude" label="Latitude" :error="errors.latitude" />
      <BaseInput v-model="form.longitude" label="Longitude" :error="errors.longitude" />
      <BaseInput v-model="form.rating" label="Rating awal opsional" :error="errors.rating" />
      <BaseInput v-model="form.review_count" label="Review count opsional" />
    </div>
    <BaseInput v-model="form.address" label="Alamat" :error="errors.address" textarea />
    <BaseInput v-model="form.description" label="Deskripsi" textarea />
    <section class="space-y-3">
      <div>
        <h2 class="text-base font-bold text-slate-950">Titik lokasi fasilitas</h2>
        <p class="mt-1 text-sm text-slate-500">Pilih titik pada peta agar latitude dan longitude terisi otomatis.</p>
      </div>
      <LocationPickerMap
        v-model:latitude="form.latitude"
        v-model:longitude="form.longitude"
        @boundary-change="isInsideBoundary = $event"
      />
      <p v-if="!isInsideBoundary" class="rounded-lg bg-yellow-50 p-3 text-sm font-semibold text-yellow-700">
        Fasilitas ini berada di luar jangkauan wilayah Sumbersari.
      </p>
    </section>
    <div class="flex flex-wrap justify-end gap-3">
      <RouterLink to="/admin/places" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Batal</RouterLink>
      <BaseButton type="submit" :loading="loading">Simpan</BaseButton>
    </div>
  </form>
</template>

<script setup>
import { ref, reactive, watch } from "vue";
import LocationPickerMap from "../map/LocationPickerMap.vue";
import BaseButton from "../common/BaseButton.vue";
import BaseInput from "../common/BaseInput.vue";

const props = defineProps({
  modelValue: { type: Object, default: () => ({}) },
  categories: { type: Array, default: () => [] },
  errors: { type: Object, default: () => ({}) },
  loading: { type: Boolean, default: false },
});

defineEmits(["submit"]);

const form = reactive({
  name: "",
  category_id: "",
  address: "",
  description: "",
  image_file: null,
  phone: "",
  opening_hours: "",
  google_maps_url: "",
  latitude: "",
  longitude: "",
  rating: "",
  review_count: "",
});
const imagePreview = ref("");
const isInsideBoundary = ref(true);

const handleImageChange = (event) => {
  const [file] = event.target.files || [];
  form.image_file = file || null;
  imagePreview.value = file ? URL.createObjectURL(file) : (props.modelValue?.image_url || "");
};

watch(
  () => props.modelValue,
  (value) => {
    const place = value || {};
    Object.assign(form, {
      name: place.name || "",
      category_id: place.category_id || "",
      address: place.address || "",
      description: place.description || "",
      image_file: null,
      phone: place.phone || "",
      opening_hours: place.opening_hours || "",
      google_maps_url: place.google_maps_url || "",
      latitude: place.latitude || "",
      longitude: place.longitude || "",
      rating: place.rating ?? "",
      review_count: place.review_count ?? "",
    });
    imagePreview.value = place.image_url || "";
  },
  { immediate: true, deep: true },
);
</script>
