<template>
  <div class="space-y-6">
    <div>
      <p class="text-sm font-semibold text-sport-primary">Admin</p>
      <h1 class="text-3xl font-bold text-slate-950">Edit tempat</h1>
    </div>
    <LoadingSpinner v-if="loadingInitial" />
    <PlaceForm v-else :model-value="place" :categories="categories" :errors="errors" :loading="loading" @submit="submit" />
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import LoadingSpinner from "../../components/common/LoadingSpinner.vue";
import PlaceForm from "../../components/places/PlaceForm.vue";
import { getCategories } from "../../services/categoryService";
import { getPlaceDetail, updatePlace } from "../../services/placeService";
import { validatePlace } from "../../utils/validation";

const route = useRoute();
const router = useRouter();
const categories = ref([]);
const place = ref(null);
const errors = ref({});
const loading = ref(false);
const loadingInitial = ref(false);

const submit = async (form) => {
  errors.value = validatePlace(form);
  if (Object.keys(errors.value).length) return;

  loading.value = true;
  await updatePlace(route.params.id, form);
  loading.value = false;
  router.push("/admin/places");
};

onMounted(async () => {
  loadingInitial.value = true;
  categories.value = (await getCategories()).data.data;
  place.value = (await getPlaceDetail(route.params.id)).data.data;
  loadingInitial.value = false;
});
</script>
