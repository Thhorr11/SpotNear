<template>
  <div class="space-y-2">
    <div ref="mapElement" class="min-h-[360px] w-full rounded-xl border border-slate-200 bg-slate-100"></div>
    <p class="text-xs text-slate-500">Klik peta atau geser marker untuk menentukan titik fasilitas.</p>
  </div>
</template>

<script setup>
import L from "leaflet";
import { nextTick, onBeforeUnmount, onMounted, watch, ref } from "vue";
import { getSumbersariArea } from "../../services/areaService";

const props = defineProps({
  latitude: { type: [Number, String], default: "" },
  longitude: { type: [Number, String], default: "" },
});

const emit = defineEmits(["update:latitude", "update:longitude", "boundary-change"]);

const defaultCenter = [-8.174, 113.722];
const mapElement = ref(null);
let map = null;
let marker = null;
let boundaryLayer = null;
let boundaryGeoJson = null;

const createIcon = () =>
  L.divIcon({
    className: "",
    html: '<span style="display:block;width:20px;height:20px;border-radius:999px;background:#16A34A;border:3px solid white;box-shadow:0 4px 12px rgba(15,23,42,.35)"></span>',
    iconSize: [20, 20],
    iconAnchor: [10, 10],
  });

const isValidCoordinate = (latitude, longitude) =>
  latitude !== "" && longitude !== "" && !Number.isNaN(Number(latitude)) && !Number.isNaN(Number(longitude));

const pointInRing = (point, ring) => {
  const [x, y] = point;
  let inside = false;

  for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
    const [xi, yi] = ring[i];
    const [xj, yj] = ring[j];
    const intersects = yi > y !== yj > y && x < ((xj - xi) * (y - yi)) / (yj - yi) + xi;
    if (intersects) inside = !inside;
  }

  return inside;
};

const pointInPolygon = (latitude, longitude) => {
  const geometry = boundaryGeoJson?.geometry;
  if (!geometry) return true;

  const point = [Number(longitude), Number(latitude)];
  const polygons = geometry.type === "MultiPolygon" ? geometry.coordinates : [geometry.coordinates];

  return polygons.some((polygon) => {
    if (!pointInRing(point, polygon[0] || [])) return false;
    return !polygon.slice(1).some((hole) => pointInRing(point, hole));
  });
};

const updateBoundaryStatus = (latitude = props.latitude, longitude = props.longitude) => {
  if (!isValidCoordinate(latitude, longitude)) {
    emit("boundary-change", true);
    return;
  }

  emit("boundary-change", pointInPolygon(latitude, longitude));
};

const setMarker = (latitude, longitude, shouldEmit = true) => {
  if (!map || !isValidCoordinate(latitude, longitude)) return;

  const latLng = [Number(latitude), Number(longitude)];

  if (!marker) {
    marker = L.marker(latLng, { draggable: true, icon: createIcon() }).addTo(map);
    marker.on("dragend", () => {
      const position = marker.getLatLng();
      emit("update:latitude", position.lat.toFixed(7));
      emit("update:longitude", position.lng.toFixed(7));
      updateBoundaryStatus(position.lat, position.lng);
    });
  } else {
    marker.setLatLng(latLng);
  }

  if (shouldEmit) {
    emit("update:latitude", Number(latitude).toFixed(7));
    emit("update:longitude", Number(longitude).toFixed(7));
  }

  updateBoundaryStatus(latitude, longitude);
};

onMounted(async () => {
  const center = isValidCoordinate(props.latitude, props.longitude)
    ? [Number(props.latitude), Number(props.longitude)]
    : defaultCenter;

  map = L.map(mapElement.value).setView(center, 13);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap contributors",
  }).addTo(map);

  try {
    const response = await getSumbersariArea();
    boundaryGeoJson = response.data.data;
    boundaryLayer = L.geoJSON(boundaryGeoJson, {
      style: {
        color: "#2563EB",
        weight: 2,
        opacity: 0.9,
        fillColor: "#2563EB",
        fillOpacity: 0.08,
      },
    }).addTo(map);

    if (!isValidCoordinate(props.latitude, props.longitude)) {
      map.fitBounds(boundaryLayer.getBounds(), { padding: [24, 24] });
    }
  } catch {
    boundaryGeoJson = null;
  }

  map.on("click", (event) => {
    setMarker(event.latlng.lat, event.latlng.lng);
  });

  await nextTick();
  map.invalidateSize();
  setMarker(props.latitude, props.longitude, false);
});

watch(
  () => [props.latitude, props.longitude],
  ([latitude, longitude]) => setMarker(latitude, longitude, false),
);

onBeforeUnmount(() => {
  if (map) map.remove();
});
</script>
