import api from "./api";
import { makeResponse } from "./mockData";

const useMock = import.meta.env.VITE_USE_MOCK_API === "true";

const mockUsers = [
  { id: 1, name: "Admin SportNear", email: "admin@sportnear.test", role: "admin" },
  { id: 2, name: "Customer SportNear", email: "user@sportnear.test", role: "customer" },
];

const authPayload = (user) => makeResponse({ token: `mock-token-${user.role}`, user }, "Login berhasil");

export const login = async (payload) => {
  if (!useMock) return api.post("/login", payload);

  const user = payload.email?.includes("admin") ? mockUsers[0] : mockUsers[1];
  return { data: authPayload(user) };
};

export const register = async (payload) => {
  if (!useMock) return api.post("/register", payload);

  return {
    data: makeResponse(
      { token: "mock-token-customer", user: { id: Date.now(), name: payload.name, email: payload.email, role: "customer" } },
      "Register berhasil",
    ),
  };
};

export const logout = async () => {
  if (!useMock) return api.post("/logout");
  return { data: makeResponse(null, "Logout berhasil") };
};

export const getMe = async () => {
  if (!useMock) return api.get("/me");

  const storedUser = JSON.parse(localStorage.getItem("user") || "null");
  return { data: makeResponse(storedUser, "Data user berhasil diambil") };
};
