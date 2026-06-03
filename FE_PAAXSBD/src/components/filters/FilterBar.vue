<template>
  <form class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_1fr_auto]" @submit.prevent="$emit('apply', localFilters)">
    <label class="text-sm font-medium text-slate-700">
      Kategori
      <select v-model="localFilters.category_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua kategori</option>
        <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
      </select>
    </label>
    <label class="text-sm font-medium text-slate-700">
      Radius
      <select v-model="localFilters.radius" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="1000">1 km</option>
        <option value="3000">3 km</option>
        <option value="5000">5 km</option>
        <option value="10000">10 km</option>
      </select>
    </label>
    <BaseButton class="self-end" type="submit">Terapkan Filter</BaseButton>
  </form>
</template>

<script setup>
import { reactive, watch } from "vue";
import BaseButton from "../common/BaseButton.vue";

const props = defineProps({
  categories: { type: Array, default: () => [] },
  filters: { type: Object, default: () => ({ category_id: "", radius: 3000 }) },
});

defineEmits(["apply"]);

const localFilters = reactive({ category_id: "", radius: 3000 });

watch(
  () => props.filters,
  (value) => Object.assign(localFilters, value),
  { immediate: true, deep: true },
);
</script>
