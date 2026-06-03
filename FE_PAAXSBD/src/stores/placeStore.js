import { defineStore } from "pinia";
import * as placeService from "../services/placeService";

export const usePlaceStore = defineStore("place", {
  state: () => ({
    places: [],
    recommendations: [],
    selectedPlace: null,
    loading: false,
    error: null,
  }),
  actions: {
    async fetchPlaces(params = {}) {
      this.loading = true;
      this.error = null;
      try {
        const response = await placeService.getPlaces(params);
        this.places = response.data.data || [];
      } catch (error) {
        this.error = error.response?.data?.message || "Gagal mengambil data tempat";
      } finally {
        this.loading = false;
      }
    },
    async fetchRecommendations(params = {}) {
      this.loading = true;
      this.error = null;
      try {
        const response = await placeService.getRecommendations(params);
        this.recommendations = response.data.data || [];
      } catch (error) {
        this.error = error.response?.data?.message || "Gagal mengambil rekomendasi";
      } finally {
        this.loading = false;
      }
    },
    async fetchPlaceDetail(id) {
      this.loading = true;
      this.error = null;
      try {
        const response = await placeService.getPlaceDetail(id);
        this.selectedPlace = response.data.data;
      } catch (error) {
        this.error = error.response?.data?.message || "Gagal mengambil detail tempat";
      } finally {
        this.loading = false;
      }
    },
  },
});
