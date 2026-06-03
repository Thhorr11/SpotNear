<template>
  <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
      <RouterLink to="/" class="text-xl font-black text-slate-950">Sport<span class="text-sport-primary">Near</span></RouterLink>
      <div class="hidden items-center gap-5 text-sm font-medium text-slate-600 md:flex">
        <RouterLink to="/map" class="hover:text-sport-primary">Peta</RouterLink>
        <RouterLink to="/recommendations" class="hover:text-sport-primary">Rekomendasi</RouterLink>
        <RouterLink to="/favorites" class="hover:text-sport-primary">Favorit</RouterLink>
        <RouterLink v-if="auth.isAdmin" to="/admin/dashboard" class="hover:text-sport-primary">Admin</RouterLink>
      </div>
      <div class="flex items-center gap-2">
        <template v-if="auth.isAuthenticated">
          <span class="hidden text-sm text-slate-500 sm:inline">{{ auth.user?.name }}</span>
          <BaseButton variant="outline" @click="handleLogout">Logout</BaseButton>
        </template>
        <template v-else>
          <RouterLink to="/login" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Login</RouterLink>
          <RouterLink to="/register" class="rounded-lg bg-sport-primary px-3 py-2 text-sm font-semibold text-white">Register</RouterLink>
        </template>
      </div>
    </nav>
  </header>
</template>

<script setup>
import { useRouter } from "vue-router";
import BaseButton from "../common/BaseButton.vue";
import { useAuthStore } from "../../stores/authStore";

const auth = useAuthStore();
const router = useRouter();

const handleLogout = async () => {
  await auth.logout();
  router.push("/");
};
</script>
