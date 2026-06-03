import { defineStore } from "pinia";
import { getCurrentLocation } from "../utils/geolocation";

export const useLocationStore = defineStore("location", {
  state: () => ({
    latitude: null,
    longitude: null,
    permissionDenied: false,
    loading: false,
    error: null,
  }),
  actions: {
    async getUserLocation() {
      this.loading = true;
      this.error = null;
      this.permissionDenied = false;

      try {
        const location = await getCurrentLocation();
        this.latitude = location.latitude;
        this.longitude = location.longitude;
        return location;
      } catch (error) {
        this.permissionDenied = true;
        this.error = "Akses lokasi dibutuhkan untuk menampilkan rekomendasi tempat olahraga terdekat.";
        throw error;
      } finally {
        this.loading = false;
      }
    },
    clearLocation() {
      this.latitude = null;
      this.longitude = null;
      this.permissionDenied = false;
      this.error = null;
    },
  },
});
