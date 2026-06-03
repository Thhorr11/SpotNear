import api from "./api";
import { categories, dashboard, makeResponse, places } from "./mockData";

const useMock = import.meta.env.VITE_USE_MOCK_API === "true";

const normalizePlace = (payload) => {
  const category = categories.find((item) => Number(item.id) === Number(payload.category_id));
  return {
    ...payload,
    id: payload.id ?? Date.now(),
    category,
    category_id: Number(payload.category_id),
    image_url: payload.image_url || "https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=900&q=80",
    latitude: Number(payload.latitude),
    longitude: Number(payload.longitude),
    rating: payload.rating === "" || payload.rating === null ? 0 : Number(payload.rating),
    review_count: payload.review_count === "" || payload.review_count === null ? 0 : Number(payload.review_count),
    distance: payload.distance ?? null,
    recommendation_score: payload.recommendation_score ?? null,
    is_favorite: Boolean(payload.is_favorite),
  };
};

const filterPlaces = (params = {}) => {
  return places.filter((place) => {
    const categoryMatch = !params.category_id || Number(place.category_id) === Number(params.category_id);
    const radiusMatch = !params.radius || !place.distance || Number(place.distance) <= Number(params.radius);
    return categoryMatch && radiusMatch;
  });
};

const toPlaceFormData = (payload) => {
  const formData = new FormData();

  Object.entries(payload).forEach(([key, value]) => {
    if (key === "image_url" || key === "category" || key === "distance" || key === "recommendation_score" || key === "is_favorite") return;
    if (value === null || value === undefined) return;
    if (key === "image_file") {
      if (value instanceof File) formData.append(key, value);
      return;
    }
    formData.append(key, value);
  });

  return formData;
};

export const getPlaces = async (params = {}) => {
  if (!useMock) return api.get("/places", { params });
  return { data: makeResponse(filterPlaces(params)) };
};

export const getPlaceDetail = async (id) => {
  if (!useMock) return api.get(`/places/${id}`);
  return { data: makeResponse(places.find((place) => Number(place.id) === Number(id)) ?? null) };
};

export const getRecommendations = async (params = {}) => {
  if (!useMock) return api.get("/recommendations", { params });
  return { data: makeResponse(filterPlaces(params).sort((a, b) => b.recommendation_score - a.recommendation_score)) };
};

export const getAdminDashboard = async () => {
  if (!useMock) return api.get("/admin/dashboard");
  return { data: makeResponse(dashboard) };
};

export const getAdminPlaces = async () => {
  if (!useMock) return api.get("/admin/places");
  return { data: makeResponse(places) };
};

export const createPlace = async (payload) => {
  if (!useMock) return api.post("/admin/places", toPlaceFormData(payload));
  const place = normalizePlace(payload);
  places.unshift(place);
  return { data: makeResponse(place, "Tempat berhasil ditambahkan") };
};

export const updatePlace = async (id, payload) => {
  if (!useMock) return api.post(`/admin/places/${id}`, toPlaceFormData(payload));
  const index = places.findIndex((place) => Number(place.id) === Number(id));
  const place = normalizePlace({ ...places[index], ...payload, id: Number(id) });
  places[index] = place;
  return { data: makeResponse(place, "Tempat berhasil diperbarui") };
};

export const deletePlace = async (id) => {
  if (!useMock) return api.delete(`/admin/places/${id}`);
  const index = places.findIndex((place) => Number(place.id) === Number(id));
  if (index >= 0) places.splice(index, 1);
  return { data: makeResponse(null, "Tempat berhasil dihapus") };
};
