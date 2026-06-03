<template>
  <aside class="border-r border-slate-200 bg-white p-4 lg:min-h-screen">
    <RouterLink to="/" class="mb-6 block text-xl font-black text-slate-950">Sport<span class="text-sport-primary">Near</span></RouterLink>
    <nav class="grid gap-2 text-sm font-semibold">
      <RouterLink v-for="item in items" :key="item.to" :to="item.to" class="rounded-lg px-3 py-2 text-slate-600 hover:bg-green-50 hover:text-sport-primary">
        {{ item.label }}
      </RouterLink>
    </nav>
  </aside>
</template>

<script setup>
const items = [
  { to: "/admin/dashboard", label: "Dashboard" },
  { to: "/admin/places", label: "CRUD Tempat Fasilitas" },
  { to: "/admin/master-data", label: "Data Master Kategori" },
  { to: "/", label: "Kembali ke user" },
];
</script>
