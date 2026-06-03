<template>
  <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    <PlaceCard v-for="place in places" :key="place.id" :place="place" @toggle-favorite="$emit('toggle-favorite', $event)" />
  </div>
</template>

<script setup>
import PlaceCard from "./PlaceCard.vue";

defineProps({
  places: { type: Array, default: () => [] },
});

defineEmits(["toggle-favorite"]);
</script>
