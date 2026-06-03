<template>
  <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <img
      :src="place.image_url || fallbackImage"
      :alt="place.name"
      class="h-44 w-full object-cover"
      loading="lazy"
    />
    <div class="p-5">
      <div class="flex items-start justify-between gap-4">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-sport-primary">{{ place.category?.name || "Olahraga" }}</p>
        <h3 class="mt-1 text-lg font-bold text-slate-950">{{ place.name }}</h3>
      </div>
      <button
        type="button"
        class="rounded-full border border-slate-200 px-3 py-1 text-sm"
        :class="place.is_favorite ? 'bg-red-50 text-sport-danger' : 'bg-white text-slate-500'"
        @click="$emit('toggle-favorite', place)"
      >
        {{ place.is_favorite ? "Favorit" : "Simpan" }}
      </button>
      </div>
      <p class="mt-3 line-clamp-2 text-sm text-slate-600">{{ place.address }}</p>
      <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-slate-600">
        <RatingStars :value="Number(place.rating || 0)" />
        <span>{{ place.review_count || 0 }} review</span>
        <span>{{ formatDistance(place.distance) }}</span>
      </div>
      <RouterLink
        :to="`/places/${place.id}`"
        class="mt-5 inline-flex w-full items-center justify-center rounded-lg bg-slate-950 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800"
      >
        Lihat Detail
      </RouterLink>
    </div>
  </article>
</template>

<script setup>
import RatingStars from "./RatingStars.vue";
import { formatDistance } from "../../utils/formatDistance";

defineProps({
  place: { type: Object, required: true },
});

defineEmits(["toggle-favorite"]);

const fallbackImage = "https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=900&q=80";
</script>
