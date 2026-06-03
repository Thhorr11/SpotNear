<template>
  <div>
    <LoadingSpinner v-if="placeStore.loading" />
    <EmptyState v-else-if="!placeStore.selectedPlace" title="Tempat tidak ditemukan" description="Data tempat tidak tersedia." />
    <div v-else class="space-y-8">
      <PlaceDetail :place="placeStore.selectedPlace" @toggle-favorite="toggleFavorite" />
      <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-bold text-slate-950">Review</h2>
        <form class="mt-4 grid gap-3 md:grid-cols-[auto_1fr_auto]" @submit.prevent="submitReview">
          <RatingStars v-model="reviewForm.rating" :interactive="true" :show-value="false" />
          <BaseInput v-model="reviewForm.comment" placeholder="Tulis review singkat" />
          <BaseButton type="submit">Kirim</BaseButton>
        </form>
        <div class="mt-5 space-y-3">
          <article v-for="review in reviews" :key="review.id" class="rounded-lg bg-slate-50 p-4">
            <div class="flex items-center justify-between gap-3">
              <p class="font-semibold text-slate-900">{{ review.user_name }}</p>
              <RatingStars :value="Number(review.rating)" :show-value="false" />
            </div>
            <p class="mt-2 text-sm text-slate-600">{{ review.comment }}</p>
          </article>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from "vue";
import { useRoute } from "vue-router";
import BaseButton from "../components/common/BaseButton.vue";
import BaseInput from "../components/common/BaseInput.vue";
import EmptyState from "../components/common/EmptyState.vue";
import LoadingSpinner from "../components/common/LoadingSpinner.vue";
import PlaceDetail from "../components/places/PlaceDetail.vue";
import RatingStars from "../components/places/RatingStars.vue";
import { addFavorite, removeFavorite } from "../services/favoriteService";
import { createReview, getReviews } from "../services/reviewService";
import { usePlaceStore } from "../stores/placeStore";

const route = useRoute();
const placeStore = usePlaceStore();
const reviews = ref([]);
const reviewForm = reactive({ rating: 5, comment: "" });

const loadReviews = async () => {
  reviews.value = (await getReviews(route.params.id)).data.data;
};

const toggleFavorite = async (place) => {
  if (place.is_favorite) await removeFavorite(place.id);
  else await addFavorite(place.id);
  await placeStore.fetchPlaceDetail(route.params.id);
};

const submitReview = async () => {
  await createReview(route.params.id, reviewForm);
  reviewForm.rating = 5;
  reviewForm.comment = "";
  await loadReviews();
};

onMounted(async () => {
  await placeStore.fetchPlaceDetail(route.params.id);
  await loadReviews();
});
</script>
