<template>
  <section class="mx-auto max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <h1 class="text-2xl font-bold text-slate-950">Login</h1>
    <p class="mt-2 text-sm text-slate-500">Selamat Datang di SportNear silahkan masukkan akun dan temukan Fasilitas Olahraga terbaik di sekitar Anda.</p>
    <form class="mt-6 space-y-4" @submit.prevent="submit">
      <BaseInput v-model="form.email" label="Email" type="email" required />
      <BaseInput v-model="form.password" label="Password" type="password" required />
      <p v-if="auth.error" class="rounded-lg bg-red-50 p-3 text-sm text-sport-danger">{{ auth.error }}</p>
      <BaseButton class="w-full" type="submit" :loading="auth.loading">Login</BaseButton>
    </form>
    <p class="mt-4 text-center text-sm text-slate-500">
      Belum punya akun?
      <RouterLink to="/register" class="font-semibold text-sport-primary">Register</RouterLink>
    </p>
  </section>
</template>

<script setup>
import { reactive } from "vue";
import { useRoute, useRouter } from "vue-router";
import BaseButton from "../components/common/BaseButton.vue";
import BaseInput from "../components/common/BaseInput.vue";
import { useAuthStore } from "../stores/authStore";

const auth = useAuthStore();
const router = useRouter();
const route = useRoute();
const form = reactive({ email: "", password: "" });

const submit = async () => {
  const user = await auth.login(form);
  router.push(route.query.redirect || (user.role === "admin" ? "/admin/dashboard" : "/"));
};
</script>
