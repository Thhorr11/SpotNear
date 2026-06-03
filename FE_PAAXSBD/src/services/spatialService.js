import api from "./api";

export const getSpatialMetrics = async () => api.get("/spatial/metrics");

export const getSpatialBuffer = async (params = {}) => api.get("/spatial/buffer", { params });
