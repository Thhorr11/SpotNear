<template>
  <div class="grid min-h-screen bg-slate-50 lg:grid-cols-[260px_1fr]">
    <Sidebar />
    <main class="p-4 sm:p-6 lg:p-8">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import Sidebar from "../components/layout/Sidebar.vue";
</script>
