export const formatDistance = (distance) => {
  if (distance === null || distance === undefined) return "-";

  if (distance < 1000) {
    return `${Math.round(distance)} m`;
  }

  return `${(distance / 1000).toFixed(1)} km`;
};
