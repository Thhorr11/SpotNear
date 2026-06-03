import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "../stores/authStore";
import MainLayout from "../layouts/MainLayout.vue";
import AdminLayout from "../layouts/AdminLayout.vue";
import HomePage from "../pages/HomePage.vue";
import LoginPage from "../pages/LoginPage.vue";
import RegisterPage from "../pages/RegisterPage.vue";
import MapPage from "../pages/MapPage.vue";
import RecommendationPage from "../pages/RecommendationPage.vue";
import PlaceDetailPage from "../pages/PlaceDetailPage.vue";
import FavoritePage from "../pages/FavoritePage.vue";
import DashboardPage from "../pages/admin/DashboardPage.vue";
import PlacesPage from "../pages/admin/PlacesPage.vue";
import PlaceCreatePage from "../pages/admin/PlaceCreatePage.vue";
import PlaceEditPage from "../pages/admin/PlaceEditPage.vue";
import CategoriesPage from "../pages/admin/CategoriesPage.vue";

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: "/",
      component: MainLayout,
      children: [
        { path: "", name: "home", component: HomePage },
        { path: "login", name: "login", component: LoginPage, meta: { guestOnly: true } },
        { path: "register", name: "register", component: RegisterPage, meta: { guestOnly: true } },
        { path: "map", name: "map", component: MapPage },
        { path: "recommendations", name: "recommendations", component: RecommendationPage },
        { path: "places/:id", name: "place-detail", component: PlaceDetailPage },
        { path: "favorites", name: "favorites", component: FavoritePage, meta: { requiresAuth: true } },
      ],
    },
    {
      path: "/admin",
      component: AdminLayout,
      meta: { requiresAuth: true, requiresAdmin: true },
      children: [
        { path: "", redirect: "/admin/dashboard" },
        { path: "dashboard", name: "admin-dashboard", component: DashboardPage },
        { path: "places", name: "admin-places", component: PlacesPage },
        { path: "places/create", name: "admin-place-create", component: PlaceCreatePage },
        { path: "places/:id/edit", name: "admin-place-edit", component: PlaceEditPage },
        { path: "categories", name: "admin-categories", component: CategoriesPage },
        { path: "master-data", name: "admin-master-data", component: CategoriesPage },
      ],
    },
  ],
});

router.beforeEach((to) => {
  const auth = useAuthStore();

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { name: "login", query: { redirect: to.fullPath } };
  }

  if (to.meta.requiresAdmin && !auth.isAdmin) {
    return { name: "home" };
  }

  if (to.meta.guestOnly && auth.isAuthenticated) {
    return auth.isAdmin ? { name: "admin-dashboard" } : { name: "home" };
  }

  return true;
});

export default router;
