import { defineStore } from "pinia";
import * as authService from "../services/authService";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: JSON.parse(localStorage.getItem("user") || "null"),
    token: localStorage.getItem("token"),
    loading: false,
    error: null,
  }),
  getters: {
    isAuthenticated: (state) => Boolean(state.token && state.user),
    isAdmin: (state) => state.user?.role === "admin",
  },
  actions: {
    setToken(token, user) {
      this.token = token;
      this.user = user;
      localStorage.setItem("token", token);
      localStorage.setItem("user", JSON.stringify(user));
    },
    clearAuth() {
      this.user = null;
      this.token = null;
      localStorage.removeItem("token");
      localStorage.removeItem("user");
    },
    async login(payload) {
      this.loading = true;
      this.error = null;
      try {
        const response = await authService.login(payload);
        const { token, user } = response.data.data;
        this.setToken(token, user);
        return user;
      } catch (error) {
        this.error = error.response?.data?.message || "Login gagal";
        throw error;
      } finally {
        this.loading = false;
      }
    },
    async register(payload) {
      this.loading = true;
      this.error = null;
      try {
        const response = await authService.register(payload);
        const { token, user } = response.data.data;
        this.setToken(token, user);
        return user;
      } catch (error) {
        this.error = error.response?.data?.message || "Register gagal";
        throw error;
      } finally {
        this.loading = false;
      }
    },
    async logout() {
      try {
        await authService.logout();
      } finally {
        this.clearAuth();
      }
    },
    async fetchUser() {
      if (!this.token) return null;
      const response = await authService.getMe();
      this.user = response.data.data;
      localStorage.setItem("user", JSON.stringify(this.user));
      return this.user;
    },
  },
});
