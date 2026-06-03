<template>
  <div class="space-y-6">
    <div>
      <p class="text-sm font-semibold text-sport-primary">Admin</p>
      <h1 class="text-3xl font-bold text-slate-950">Tambah tempat</h1>
    </div>
    <PlaceForm :categories="categories" :errors="errors" :loading="loading" @submit="submit" />
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { useRouter } from "vue-router";
import PlaceForm from "../../components/places/PlaceForm.vue";
import { getCategories } from "../../services/categoryService";
import { createPlace } from "../../services/placeService";
import { validatePlace } from "../../utils/validation";

const router = useRouter();
const categories = ref([]);
const errors = ref({});
const loading = ref(false);

const submit = async (form) => {
  errors.value = validatePlace(form);
  if (Object.keys(errors.value).length) return;

  loading.value = true;
  await createPlace(form);
  loading.value = false;
  router.push("/admin/places");
};

onMounted(async () => {
  categories.value = (await getCategories()).data.data;
});
</script>
