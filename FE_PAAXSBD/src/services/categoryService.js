import api from "./api";
import { categories, makeResponse } from "./mockData";

const useMock = import.meta.env.VITE_USE_MOCK_API === "true";

export const getCategories = async () => {
  if (!useMock) return api.get("/categories");
  return { data: makeResponse(categories) };
};

export const getCategoryDetail = async (id) => {
  if (!useMock) return api.get(`/categories/${id}`);
  return { data: makeResponse(categories.find((category) => Number(category.id) === Number(id)) ?? null) };
};

export const getAdminCategories = async () => {
  if (!useMock) return api.get("/admin/categories");
  return { data: makeResponse(categories) };
};

export const createCategory = async (payload) => {
  if (!useMock) return api.post("/admin/categories", payload);
  const category = { id: Date.now(), name: payload.name };
  categories.unshift(category);
  return { data: makeResponse(category, "Kategori berhasil ditambahkan") };
};

export const updateCategory = async (id, payload) => {
  if (!useMock) return api.put(`/admin/categories/${id}`, payload);
  const category = categories.find((item) => Number(item.id) === Number(id));
  if (category) category.name = payload.name;
  return { data: makeResponse(category, "Kategori berhasil diperbarui") };
};

export const deleteCategory = async (id) => {
  if (!useMock) return api.delete(`/admin/categories/${id}`);
  const index = categories.findIndex((category) => Number(category.id) === Number(id));
  if (index >= 0) categories.splice(index, 1);
  return { data: makeResponse(null, "Kategori berhasil dihapus") };
};
