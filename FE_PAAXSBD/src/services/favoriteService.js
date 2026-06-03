import api from "./api";
import { makeResponse, places } from "./mockData";

const useMock = import.meta.env.VITE_USE_MOCK_API === "true";

export const getFavorites = async () => {
  if (!useMock) return api.get("/favorites");
  return { data: makeResponse(places.filter((place) => place.is_favorite)) };
};

export const addFavorite = async (placeId) => {
  if (!useMock) return api.post("/favorites", { place_id: placeId });
  const place = places.find((item) => Number(item.id) === Number(placeId));
  if (place) place.is_favorite = true;
  return { data: makeResponse(place, "Tempat ditambahkan ke favorit") };
};

export const removeFavorite = async (placeId) => {
  if (!useMock) return api.delete(`/favorites/${placeId}`);
  const place = places.find((item) => Number(item.id) === Number(placeId));
  if (place) place.is_favorite = false;
  return { data: makeResponse(null, "Tempat dihapus dari favorit") };
};
