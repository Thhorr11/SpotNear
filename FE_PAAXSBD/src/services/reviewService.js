import api from "./api";
import { makeResponse, reviews } from "./mockData";

const useMock = import.meta.env.VITE_USE_MOCK_API === "true";

export const getReviews = async (placeId) => {
  if (!useMock) return api.get(`/places/${placeId}/reviews`);
  return { data: makeResponse(reviews.filter((review) => Number(review.place_id) === Number(placeId))) };
};

export const createReview = async (placeId, payload) => {
  if (!useMock) return api.post(`/places/${placeId}/reviews`, payload);
  const review = {
    id: Date.now(),
    place_id: Number(placeId),
    user_name: "Anda",
    rating: Number(payload.rating),
    comment: payload.comment,
  };
  reviews.unshift(review);
  return { data: makeResponse(review, "Review berhasil ditambahkan") };
};
