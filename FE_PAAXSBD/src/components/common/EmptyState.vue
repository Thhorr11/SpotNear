<template>
  <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center">
    <p class="text-lg font-semibold text-slate-900">{{ title }}</p>
    <p class="mt-2 text-sm text-slate-500">{{ description }}</p>
    <div v-if="$slots.default" class="mt-5">
      <slot />
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: { type: String, default: "Data belum tersedia" },
  description: { type: String, default: "Coba ubah filter atau muat ulang halaman." },
});
</script>
