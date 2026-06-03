<template>
  <section class="mx-auto max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <h1 class="text-2xl font-bold text-slate-950">Register</h1>
    <form class="mt-6 space-y-4" @submit.prevent="submit">
      <BaseInput v-model="form.name" label="Nama" required />
      <BaseInput v-model="form.email" label="Email" type="email" required />
      <BaseInput v-model="form.password" label="Password" type="password" required />
      <BaseInput v-model="form.password_confirmation" label="Konfirmasi password" type="password" required />
      <p v-if="auth.error" class="rounded-lg bg-red-50 p-3 text-sm text-sport-danger">{{ auth.error }}</p>
      <BaseButton class="w-full" type="submit" :loading="auth.loading">Register</BaseButton>
    </form>
  </section>
</template>

<script setup>
import { reactive } from "vue";
import { useRouter } from "vue-router";
import BaseButton from "../components/common/BaseButton.vue";
import BaseInput from "../components/common/BaseInput.vue";
import { useAuthStore } from "../stores/authStore";

const auth = useAuthStore();
const router = useRouter();
const form = reactive({ name: "", email: "", password: "", password_confirmation: "" });

const submit = async () => {
  await auth.register(form);
  router.push("/");
};
</script>
