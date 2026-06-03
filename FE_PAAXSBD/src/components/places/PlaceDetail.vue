<template>
  <section class="grid gap-6 lg:grid-cols-[1.2fr_.8fr]">
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
      <img
        :src="place.image_url || fallbackImage"
        :alt="place.name"
        class="mb-6 h-72 w-full rounded-xl object-cover"
        loading="lazy"
      />
      <p class="text-sm font-semibold text-sport-primary">{{ place.category?.name }}</p>
      <h1 class="mt-2 text-3xl font-bold text-slate-950">{{ place.name }}</h1>
      <div class="mt-4 flex flex-wrap gap-3 text-sm text-slate-600">
        <RatingStars :value="Number(place.rating || 0)" />
        <span>{{ place.review_count || 0 }} review</span>
        <span>{{ formatDistance(place.distance) }}</span>
      </div>
      <p class="mt-6 text-slate-700">{{ place.description }}</p>
      <dl class="mt-6 grid gap-4 sm:grid-cols-2">
        <div>
          <dt class="text-sm font-semibold text-slate-500">Alamat</dt>
          <dd class="mt-1 text-slate-900">{{ place.address }}</dd>
        </div>
        <div>
          <dt class="text-sm font-semibold text-slate-500">Jam buka</dt>
          <dd class="mt-1 text-slate-900">{{ place.opening_hours }}</dd>
        </div>
        <div>
          <dt class="text-sm font-semibold text-slate-500">Telepon</dt>
          <dd class="mt-1 text-slate-900">{{ place.phone || "-" }}</dd>
        </div>
      </dl>
      <div class="mt-6 flex flex-wrap gap-3">
        <a :href="place.google_maps_url" target="_blank" class="rounded-lg bg-sport-secondary px-4 py-2.5 text-sm font-semibold text-white">Buka Google Maps</a>
        <BaseButton variant="outline" @click="$emit('toggle-favorite', place)">
          {{ place.is_favorite ? "Hapus Favorit" : "Tambah Favorit" }}
        </BaseButton>
      </div>
    </div>
    <MapView :places="[place]" class="h-full" />
  </section>
</template>

<script setup>
import BaseButton from "../common/BaseButton.vue";
import MapView from "../map/MapView.vue";
import RatingStars from "./RatingStars.vue";
import { formatDistance } from "../../utils/formatDistance";

defineProps({
  place: { type: Object, required: true },
});

defineEmits(["toggle-favorite"]);

const fallbackImage = "https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=900&q=80";
</script>
