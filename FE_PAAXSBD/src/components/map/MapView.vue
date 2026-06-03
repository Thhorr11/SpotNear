<template>
  <div class="relative">
    <div ref="mapElement" class="min-h-[420px] w-full rounded-xl border border-slate-200 bg-slate-100"></div>
    <button
      class="absolute right-3 top-3 z-[1000] rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 shadow-sm transition hover:border-sport-primary hover:text-sport-primary"
      type="button"
      @click="toggleBoundary"
    >
      {{ showBoundary ? "Sembunyikan wilayah" : "Tampilkan wilayah" }}
    </button>
  </div>
</template>

<script setup>
import L from "leaflet";
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from "vue";
import { getSumbersariArea } from "../../services/areaService";
import { formatDistance } from "../../utils/formatDistance";

const props = defineProps({
  places: { type: Array, default: () => [] },
  userLocation: { type: Object, default: null },
});

const defaultCenter = [-8.1642, 113.7179];
let map = null;
let userMarker = null;
let boundaryLayer = null;
let placeMarkers = [];
const mapElement = ref(null);
const showBoundary = ref(true);

const createIcon = (color) =>
  L.divIcon({
    className: "",
    html: `<span style="display:block;width:18px;height:18px;border-radius:999px;background:${color};border:3px solid white;box-shadow:0 4px 12px rgba(15,23,42,.35)"></span>`,
    iconSize: [18, 18],
    iconAnchor: [9, 9],
  });

const renderBoundary = () => {
  if (!boundaryLayer) return;

  if (showBoundary.value) {
    boundaryLayer.addTo(map);
  } else {
    boundaryLayer.remove();
  }
};

const toggleBoundary = () => {
  showBoundary.value = !showBoundary.value;
  renderBoundary();
};

const renderMarkers = () => {
  if (!map) return;

  placeMarkers.forEach((marker) => marker.remove());
  placeMarkers = [];
  const bounds = [];

  if (userMarker) userMarker.remove();
  if (props.userLocation?.latitude && props.userLocation?.longitude) {
    bounds.push([props.userLocation.latitude, props.userLocation.longitude]);
    userMarker = L.marker([props.userLocation.latitude, props.userLocation.longitude], { icon: createIcon("#2563EB") })
      .addTo(map)
      .bindPopup("<strong>Lokasi Anda</strong>");
  }

  props.places.forEach((place) => {
    if (!place.latitude || !place.longitude) return;
    bounds.push([place.latitude, place.longitude]);

    const popup = `
      <div style="min-width:180px">
        <strong>${place.name}</strong>
        <p style="margin:4px 0;color:#64748B">${place.category?.name || ""}</p>
        <p style="margin:4px 0">Rating ${place.rating || 0} - ${formatDistance(place.distance)}</p>
        <a href="/places/${place.id}" style="display:inline-block;margin-top:6px;color:#16A34A;font-weight:700">Lihat detail</a>
      </div>
    `;

    const marker = L.marker([place.latitude, place.longitude], { icon: createIcon("#16A34A") }).addTo(map).bindPopup(popup);
    placeMarkers.push(marker);
  });

  if (bounds.length === 1) {
    map.setView(bounds[0], 14);
  } else if (bounds.length > 1) {
    map.fitBounds(bounds, { padding: [28, 28], maxZoom: 14 });
  }
};

onMounted(async () => {
  const center = props.userLocation?.latitude ? [props.userLocation.latitude, props.userLocation.longitude] : defaultCenter;
  map = L.map(mapElement.value).setView(center, 14);

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap contributors",
  }).addTo(map);

  try {
    const response = await getSumbersariArea();
    boundaryLayer = L.geoJSON(response.data.data, {
      style: {
        color: "#2563EB",
        weight: 2,
        opacity: 0.9,
        fillColor: "#2563EB",
        fillOpacity: 0.08,
      },
    }).bindPopup("<strong>Wilayah Sumbersari</strong>");
    renderBoundary();
  } catch {
    boundaryLayer = null;
  }

  await nextTick();
  map.invalidateSize();
  renderMarkers();
});

watch(() => [props.places, props.userLocation], renderMarkers, { deep: true });

onBeforeUnmount(() => {
  if (map) map.remove();
});
</script>
