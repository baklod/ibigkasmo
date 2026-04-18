<template>
  <AdminLayout>
    <div class="map-page">
      <div class="card">
        <div class="card-header">
          <div class="header-content">
            <div>
              <h3>Reports Map</h3>
              <p>Visualizing all reported issues across Iriga City.</p>
            </div>

            <!-- Search Box -->
            <div class="map-search">
              <div class="search-input-wrap">
                <svg
                  width="13"
                  height="13"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.5"
                  class="search-icon"
                >
                  <circle cx="11" cy="11" r="8" />
                  <path d="m21 21-4.35-4.35" />
                </svg>
                <input
                  v-model="searchQuery"
                  type="text"
                  class="search-input"
                  placeholder="Search by code, category, location…"
                  @input="onSearch"
                  @focus="showResults = true"
                  @blur="onBlur"
                />
                <button
                  v-if="searchQuery"
                  class="search-clear"
                  @mousedown.prevent="clearSearch"
                >
                  &times;
                </button>
              </div>
              <div
                v-if="showResults && searchResults.length"
                class="search-results"
              >
                <div
                  v-for="r in searchResults"
                  :key="r.id"
                  class="search-result-item"
                  @mousedown.prevent="flyToReport(r)"
                >
                  <span
                    class="result-dot"
                    :style="{ background: urgencyColors[r.urgency] }"
                  ></span>
                  <div class="result-info">
                    <span class="result-code">{{ r.tracking_code }}</span>
                    <span class="result-meta"
                      >{{ r.category }} · {{ r.location }}</span
                    >
                  </div>
                  <span class="result-badge" :class="r.urgency.toLowerCase()">{{
                    r.urgency
                  }}</span>
                </div>
              </div>
              <div
                v-if="showResults && searchQuery && !searchResults.length"
                class="search-results"
              >
                <div class="search-empty">
                  No results found for "{{ searchQuery }}"
                </div>
              </div>
            </div>

            <div class="map-stats">
              <div v-if="showHeatmap" class="heatmap-filters">
                <select v-model="heatmapMode" class="filter-select">
                  <option value="reports">By Number of Reports</option>
                  <option value="urgency">By Urgency Level</option>
                </select>
                <label class="checkbox-label">
                  <input type="checkbox" v-model="includeSupports" />
                  Include Supports
                </label>
              </div>
              <div class="view-toggle">
                <button
                  class="toggle-btn"
                  :class="{ active: !showHeatmap }"
                  @click="showHeatmap = false"
                >
                  <svg
                    width="14"
                    height="14"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.5"
                  >
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                    <circle cx="12" cy="10" r="3" />
                  </svg>
                  Markers
                </button>
                <button
                  class="toggle-btn"
                  :class="{ active: showHeatmap }"
                  @click="showHeatmap = true"
                >
                  <svg
                    width="14"
                    height="14"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.5"
                  >
                    <path
                      d="M12 2c0 2-2 3.5-3 5.5s0 4 2 5.5-2 3.5-3 5.5 2 4 4 4 4-2 4-4-2-3.5-3-5.5 2-4 2-5.5-2-3.5-3-5.5z"
                    />
                  </svg>
                  Heatmap
                </button>
              </div>
              <!-- Style Switcher -->
              <div class="style-switcher">
                <button
                  v-for="s in mapStyles"
                  :key="s.id"
                  class="style-btn"
                  :class="{ active: activeStyle === s.id }"
                  :title="s.label"
                  @click="switchStyle(s.id)"
                >
                  <span class="style-icon">{{ s.icon }}</span>
                  <span class="style-label">{{ s.label }}</span>
                </button>
              </div>

              <div class="stat-pill">
                <span class="stat-label">Total Reports:</span>
                <span class="stat-value">{{ reports.length }}</span>
              </div>
            </div>
          </div>
          <div v-if="!showHeatmap" class="map-legend">
            <div
              class="legend-item"
              v-for="(color, urgency) in urgencyColors"
              :key="urgency"
            >
              <span
                class="legend-dot"
                :style="{ backgroundColor: color }"
              ></span>
              <span class="legend-label">{{ urgency }}</span>
            </div>
          </div>
          <div v-else class="map-legend">
            <div class="legend-item">
              <span class="legend-gradient"></span>
              <span class="legend-label">Intensity: Low</span>
              <span class="legend-label" style="margin-left: auto">High</span>
            </div>
          </div>
        </div>

        <div class="card-body p-0">
          <div ref="mapContainer" class="reports-map"></div>
        </div>
      </div>

      <!-- Report Preview Sidebar -->
      <div
        v-if="selectedReport"
        class="report-preview-overlay"
        @click="selectedReport = null"
      >
        <div class="report-preview-card" @click.stop>
          <div class="preview-header">
            <span
              class="preview-tag"
              :class="selectedReport.urgency.toLowerCase()"
              >{{ selectedReport.urgency }}</span
            >
            <button class="close-preview" @click="selectedReport = null">
              &times;
            </button>
          </div>
          <h4 class="preview-code">{{ selectedReport.tracking_code }}</h4>
          <div class="preview-meta">
            <div class="meta-item">
              <span class="meta-label">Category:</span>
              <span class="meta-value">{{ selectedReport.category }}</span>
            </div>
            <div class="meta-item">
              <span class="meta-label">Location:</span>
              <span class="meta-value">{{ selectedReport.location }}</span>
            </div>
            <div class="meta-item">
              <span class="meta-label">Reported:</span>
              <span class="meta-value">{{ selectedReport.created_at }}</span>
            </div>
          </div>
          <div class="preview-actions">
            <Link
              :href="route('admin.reports.show', selectedReport.id)"
              class="btn btn-primary btn-sm w-full"
            >
              View Details
            </Link>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { onMounted, onUnmounted, ref, watch } from "vue";
import { Link } from "@inertiajs/vue3";
import mapboxgl from "mapbox-gl";
import "mapbox-gl/dist/mapbox-gl.css";

import markerLow from "@/assets/markers/marker-low.png";
import markerMedium from "@/assets/markers/marker-medium.png";
import markerHigh from "@/assets/markers/marker-high.png";
import markerEmergency from "@/assets/markers/marker-emergency.png";

const props = defineProps({
  reports: Array,
});

const mapContainer = ref(null);
const selectedReport = ref(null);
const showHeatmap = ref(false);
const heatmapMode = ref("reports");
const includeSupports = ref(true);
const searchQuery = ref("");
const searchResults = ref([]);
const showResults = ref(false);

let map = null;
const markerInstances = [];

const mapStyles = [
  {
    id: "light-v10",
    label: "Light",
    icon: "☀️",
    url: "mapbox://styles/mapbox/light-v10",
  },
  {
    id: "dark-v10",
    label: "Dark",
    icon: "🌙",
    url: "mapbox://styles/mapbox/dark-v10",
  },
  {
    id: "satellite-v9",
    label: "Satellite",
    icon: "🛰️",
    url: "mapbox://styles/mapbox/satellite-streets-v12",
  },
  {
    id: "outdoors-v12",
    label: "Outdoors",
    icon: "🏔️",
    url: "mapbox://styles/mapbox/outdoors-v12",
  },
];

const activeStyle = ref("light-v10");

const MAPBOX_TOKEN =
  "pk.eyJ1IjoiYmFrbG9kIiwiYSI6ImNtbjMyMHM2ODFhbHQydHBwajRvbW5reWQifQ.wYogNG6SlGePRNUoPgY8iA";

const urgencyWeights = {
  Low: 0.2,
  Medium: 0.5,
  High: 0.8,
  Emergency: 1.0,
};

const urgencyColors = {
  Low: "#16a34a",
  Medium: "#2563eb",
  High: "#f59e0b",
  Emergency: "#dc2626",
};

// ── Helpers ──────────────────────────────────────────────────

const validReports = () =>
  props.reports.filter((r) => r.latitude && r.longitude);

const buildGeoJSON = () => ({
  type: "FeatureCollection",
  features: validReports().map((r) => ({
    type: "Feature",
    geometry: { type: "Point", coordinates: [r.longitude, r.latitude] },
    properties: { ...r },
  })),
});

const buildHeatGeoJSON = () => {
  const maxSupports = Math.max(
    ...props.reports.map((r) => (r.supports_count || 0) + 1),
    1,
  );

  return {
    type: "FeatureCollection",
    features: validReports().map((r) => {
      let intensity = 0.5;

      if (heatmapMode.value === "urgency") {
        intensity = urgencyWeights[r.urgency] || 0.5;
      }

      if (includeSupports.value) {
        const supportFactor = (r.supports_count || 0) / maxSupports;
        intensity = intensity * 0.5 + supportFactor * 0.5;
      }

      return {
        type: "Feature",
        geometry: { type: "Point", coordinates: [r.longitude, r.latitude] },
        properties: { intensity },
      };
    }),
  };
};

// ── Style switcher ───────────────────────────────────────────

const switchStyle = (styleId) => {
  if (!map || activeStyle.value === styleId) return;
  activeStyle.value = styleId;

  const styleUrl = mapStyles.find((s) => s.id === styleId)?.url;
  if (!styleUrl) return;

  map.setStyle(styleUrl);

  if (styleId === "satellite-v9" && map.getZoom() < 15) {
    map.easeTo({ zoom: 15, duration: 800 });
  }

  map.once("style.load", () => {
    map.addSource("heat-source", {
      type: "geojson",
      data: buildHeatGeoJSON(),
    });

    map.addLayer({
      id: "heatmap-layer",
      type: "heatmap",
      source: "heat-source",
      layout: { visibility: showHeatmap.value ? "visible" : "none" },
      paint: {
        "heatmap-weight": ["get", "intensity"],
        "heatmap-intensity": ["interpolate", ["linear"], ["zoom"], 0, 1, 15, 3],
        "heatmap-radius": ["interpolate", ["linear"], ["zoom"], 0, 15, 15, 40],
        "heatmap-opacity": 0.8,
        "heatmap-color": [
          "interpolate",
          ["linear"],
          ["heatmap-density"],
          0,
          "rgba(33,102,172,0)",
          0.2,
          "rgb(103,169,207)",
          0.5,
          "rgb(209,229,240)",
          0.7,
          "rgb(253,219,99)",
          0.9,
          "rgb(239,138,98)",
          1.0,
          "rgb(178,24,43)",
        ],
      },
    });

    if (styleId !== "satellite-v9") {
      const labelLayerId = map
        .getStyle()
        .layers.find(
          (l) => l.type === "symbol" && l.layout?.["text-field"],
        )?.id;

      map.addLayer(
        {
          id: "3d-buildings",
          source: "composite",
          "source-layer": "building",
          filter: ["==", "extrude", "true"],
          type: "fill-extrusion",
          minzoom: 12,
          paint: {
            "fill-extrusion-color": [
              "interpolate",
              ["linear"],
              ["get", "height"],
              0,
              "#a8c8f8",
              20,
              "#7eb8f7",
              50,
              "#4f9de0",
              100,
              "#1e6fbf",
            ],
            "fill-extrusion-height": [
              "interpolate",
              ["linear"],
              ["zoom"],
              12,
              0,
              12.5,
              ["get", "height"],
            ],
            "fill-extrusion-base": [
              "interpolate",
              ["linear"],
              ["zoom"],
              12,
              0,
              12.5,
              ["get", "min_height"],
            ],
            "fill-extrusion-opacity": 0.9,
          },
        },
        labelLayerId,
      );
    }

    markerInstances.forEach((m) => {
      m.getElement().style.display = showHeatmap.value ? "none" : "block";
    });
  });
};

// ── Layer management ─────────────────────────────────────────

const showMarkers = () => {
  if (!map) return;
  if (map.getLayer("heatmap-layer"))
    map.setLayoutProperty("heatmap-layer", "visibility", "none");
  if (map.getLayer("markers-layer"))
    map.setLayoutProperty("markers-layer", "visibility", "visible");
  markerInstances.forEach((m) => (m.getElement().style.display = "block"));
};

const showHeatmapLayer = () => {
  if (!map) return;
  markerInstances.forEach((m) => (m.getElement().style.display = "none"));
  if (map.getLayer("markers-layer"))
    map.setLayoutProperty("markers-layer", "visibility", "none");

  if (map.getSource("heat-source")) {
    map.getSource("heat-source").setData(buildHeatGeoJSON());
    map.setLayoutProperty("heatmap-layer", "visibility", "visible");
  }
};

const toggleLayers = () => {
  if (!map) return;
  if (showHeatmap.value) {
    showHeatmapLayer();
  } else {
    showMarkers();
  }
};

// ── Search ───────────────────────────────────────────────────

const onSearch = () => {
  const q = searchQuery.value.trim().toLowerCase();
  if (!q) {
    searchResults.value = [];
    return;
  }
  searchResults.value = props.reports
    .filter(
      (r) =>
        r.tracking_code?.toLowerCase().includes(q) ||
        r.category?.toLowerCase().includes(q) ||
        r.location?.toLowerCase().includes(q) ||
        r.urgency?.toLowerCase().includes(q),
    )
    .slice(0, 8);
};

const flyToReport = (report) => {
  showResults.value = false;
  searchQuery.value = report.tracking_code;
  selectedReport.value = report;
  if (map && report.latitude && report.longitude) {
    map.flyTo({
      center: [report.longitude, report.latitude],
      zoom: 17,
      pitch: 60,
      bearing: Math.random() * 60 - 30,
      duration: 1200,
      essential: true,
    });
  }
};

const clearSearch = () => {
  searchQuery.value = "";
  searchResults.value = [];
  showResults.value = false;
};

const onBlur = () => {
  setTimeout(() => {
    showResults.value = false;
  }, 150);
};

// ── Map init ─────────────────────────────────────────────────

const initMap = () => {
  mapboxgl.accessToken = MAPBOX_TOKEN;

  map = new mapboxgl.Map({
    container: mapContainer.value,
    style: "mapbox://styles/mapbox/light-v10",
    center: [123.4167, 13.4167],
    zoom: 13,
    pitch: 45,
    bearing: -15,
    antialias: true,
  });

  map.addControl(new mapboxgl.NavigationControl(), "bottom-right");
  map.addControl(new mapboxgl.ScaleControl(), "bottom-left");

  map.on("load", () => {
    // ── Heatmap source + layer ──
    map.addSource("heat-source", {
      type: "geojson",
      data: buildHeatGeoJSON(),
    });

    map.addLayer({
      id: "heatmap-layer",
      type: "heatmap",
      source: "heat-source",
      layout: { visibility: showHeatmap.value ? "visible" : "none" },
      paint: {
        "heatmap-weight": ["get", "intensity"],
        "heatmap-intensity": ["interpolate", ["linear"], ["zoom"], 0, 1, 15, 3],
        "heatmap-radius": ["interpolate", ["linear"], ["zoom"], 0, 15, 15, 40],
        "heatmap-opacity": 0.8,
        "heatmap-color": [
          "interpolate",
          ["linear"],
          ["heatmap-density"],
          0,
          "rgba(33,102,172,0)",
          0.2,
          "rgb(103,169,207)",
          0.5,
          "rgb(209,229,240)",
          0.7,
          "rgb(253,219,99)",
          0.9,
          "rgb(239,138,98)",
          1.0,
          "rgb(178,24,43)",
        ],
      },
    });

    // ── 3D Buildings ──
    const labelLayerId = map
      .getStyle()
      .layers.find((l) => l.type === "symbol" && l.layout["text-field"])?.id;

    map.addLayer(
      {
        id: "3d-buildings",
        source: "composite",
        "source-layer": "building",
        filter: ["==", "extrude", "true"],
        type: "fill-extrusion",
        minzoom: 12,
        paint: {
          "fill-extrusion-color": [
            "interpolate",
            ["linear"],
            ["get", "height"],
            0,
            "#a8c8f8",
            20,
            "#7eb8f7",
            50,
            "#4f9de0",
            100,
            "#1e6fbf",
          ],
          "fill-extrusion-height": [
            "interpolate",
            ["linear"],
            ["zoom"],
            12,
            0,
            12.5,
            ["get", "height"],
          ],
          "fill-extrusion-base": [
            "interpolate",
            ["linear"],
            ["zoom"],
            12,
            0,
            12.5,
            ["get", "min_height"],
          ],
          "fill-extrusion-opacity": 0.9,
          "fill-extrusion-ambient-occlusion-intensity": 0.4,
          "fill-extrusion-ambient-occlusion-radius": 3,
        },
      },
      labelLayerId,
    );

    // ── Custom PNG markers ──
    const markerImages = {
      Low: markerLow,
      Medium: markerMedium,
      High: markerHigh,
      Emergency: markerEmergency,
    };

    validReports().forEach((report) => {
      const color = urgencyColors[report.urgency] || "#6b7280";
      const imgSrc = markerImages[report.urgency] || markerImages.Low;

      const el = document.createElement("div");
      el.className = "mapbox-custom-marker";
      el.style.display = showHeatmap.value ? "none" : "block";
      el.style.width = "24px";
      el.style.height = "31px";

      el.innerHTML = `
        <div class="png-marker">
          <img src="${imgSrc}" class="png-marker__img" alt="${report.urgency}" />
        </div>
      `;

      // Popup
      const popup = new mapboxgl.Popup({
        offset: [0, -31],
        closeButton: false,
        className: "ibigkasmo-popup",
        maxWidth: "240px",
      }).setHTML(`
        <div class="mini-card">
          <div class="mini-card__header" style="background:${color}">
            <span class="mini-card__code">${report.tracking_code}</span>
            <span class="mini-card__badge">${report.urgency}</span>
          </div>
          <div class="mini-card__body">
            <div class="mini-card__row">
              <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;opacity:0.5"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
              <span>${report.category}</span>
            </div>
            <div class="mini-card__row">
              <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;opacity:0.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <span>${report.location}</span>
            </div>
          </div>
          <div class="mini-card__footer" style="border-top:1px solid #f1f1f4">
            <span style="color:#a1a1aa;font-size:0.65rem">Click marker to view details</span>
          </div>
        </div>
      `);

      el.addEventListener("click", () => {
        selectedReport.value = report;
        map.flyTo({
          center: [report.longitude, report.latitude],
          zoom: 16,
          pitch: 60,
          bearing: Math.random() * 60 - 30,
          duration: 1200,
          essential: true,
        });
      });

      el.addEventListener("mouseenter", () => popup.addTo(map));
      el.addEventListener("mouseleave", () => popup.remove());

      const marker = new mapboxgl.Marker({
        element: el,
        anchor: "bottom",
        pitchAlignment: "viewport",
        rotationAlignment: "viewport",
      })
        .setLngLat([report.longitude, report.latitude])
        .addTo(map);

      markerInstances.push(marker);
    });

    // ── Fit bounds ──
    const valid = validReports();
    if (valid.length > 0) {
      const bounds = new mapboxgl.LngLatBounds();
      valid.forEach((r) => bounds.extend([r.longitude, r.latitude]));
      map.fitBounds(bounds, {
        padding: 80,
        maxZoom: 15,
        pitch: 45,
        bearing: -15,
        duration: 1500,
      });
    }
  });
};

// ── Watchers ─────────────────────────────────────────────────

watch([showHeatmap, heatmapMode, includeSupports], () => {
  toggleLayers();
});

// ── Lifecycle ────────────────────────────────────────────────

onMounted(() => initMap());

onUnmounted(() => {
  markerInstances.forEach((m) => m.remove());
  if (map) map.remove();
});
</script>

<style scoped>
.map-page {
  height: calc(100vh - var(--admin-header-height) - 120px);
  display: flex;
  flex-direction: column;
}

.card {
  flex: 1;
  display: flex;
  flex-direction: column;
}

.card-body {
  flex: 1;
  position: relative;
}

.reports-map {
  width: 100%;
  height: 100%;
  border-radius: 0 0 var(--radius) var(--radius);
}

.header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
  flex-wrap: wrap;
}

.map-legend {
  display: flex;
  gap: 1.25rem;
  margin-top: 1rem;
  padding-top: 1rem;
  border-top: 1px solid var(--admin-border);
}

.legend-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.legend-dot {
  width: 14px;
  height: 14px;
  border-radius: 50%;
  border: 2px solid white;
  box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.2);
}

.legend-gradient {
  width: 100px;
  height: 10px;
  border-radius: 5px;
  background: linear-gradient(
    to right,
    rgb(103, 169, 207),
    rgb(209, 229, 240),
    rgb(253, 219, 99),
    rgb(239, 138, 98),
    rgb(178, 24, 43)
  );
  margin-right: 0.5rem;
}

.card-header h3 {
  color: #09090b !important;
  font-size: 1.125rem;
  font-weight: 700;
}

.card-header p {
  color: #52525b !important;
}

.legend-label {
  font-size: 0.75rem;
  font-weight: 700;
  color: #18181b !important;
}

.map-stats {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.heatmap-filters {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.filter-select {
  padding: 0.35rem 0.75rem;
  border-radius: 9999px;
  border: 1.5px solid #d4d4d8;
  font-size: 0.75rem;
  font-weight: 700;
  color: #18181b;
  background: white;
  cursor: pointer;
  outline: none;
  transition: all 0.2s;
}

.filter-select:hover {
  background: #f4f4f5;
  border-color: #a1a1aa;
}

.checkbox-label {
  display: flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.75rem;
  font-weight: 700;
  color: #52525b;
  cursor: pointer;
  user-select: none;
  white-space: nowrap;
}

.checkbox-label input {
  cursor: pointer;
}

.view-toggle {
  display: flex;
  background: #f1f1f4;
  padding: 0.25rem;
  border-radius: 9999px;
  border: 1.5px solid #d4d4d8;
}

.stat-pill {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background: #f1f1f4;
  padding: 0.35rem 0.875rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 700;
  border: 1.5px solid #d4d4d8;
  color: #18181b !important;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.stat-label {
  color: #52525b !important;
}
.stat-value {
  color: #09090b !important;
  font-weight: 800;
}

/* Style Switcher */
.style-switcher {
  display: flex;
  background: #f1f1f4;
  padding: 0.25rem;
  border-radius: 9999px;
  border: 1.5px solid #d4d4d8;
  gap: 0.1rem;
}

.style-btn {
  display: flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.3rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.72rem;
  font-weight: 700;
  border: none;
  background: transparent;
  color: #52525b;
  cursor: pointer;
  transition: all 0.18s ease;
  white-space: nowrap;
}

.style-btn.active {
  background: white;
  color: #09090b;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
}

.style-btn:not(.active):hover {
  color: #09090b;
  background: rgba(255, 255, 255, 0.5);
}

.style-icon {
  font-size: 0.85rem;
  line-height: 1;
}

.style-label {
  line-height: 1;
}

.toggle-btn {
  display: flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.35rem 0.875rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 700;
  border: none;
  background: transparent;
  color: #52525b;
  cursor: pointer;
  transition: all 0.2s;
}

.toggle-btn.active {
  background: white;
  color: #09090b;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.toggle-btn:not(.active):hover {
  color: #09090b;
}

/* Report Preview Overlay */
.report-preview-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.1);
  backdrop-filter: blur(2px);
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1rem;
}

.report-preview-card {
  background: #ffffff;
  width: 100%;
  max-width: 320px;
  border-radius: var(--radius);
  border: 1px solid var(--admin-border);
  box-shadow:
    0 10px 25px -5px rgba(0, 0, 0, 0.1),
    0 8px 10px -6px rgba(0, 0, 0, 0.1);
  padding: 1.25rem;
  animation: slideUp 0.2s ease-out;
}

@keyframes slideUp {
  from {
    transform: translateY(10px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.preview-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 0.75rem;
}

.preview-tag {
  font-size: 0.65rem;
  font-weight: 700;
  text-transform: uppercase;
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
}

.preview-tag.low {
  background: #dcfce7;
  color: #166534;
}
.preview-tag.medium {
  background: #dbeafe;
  color: #1e40af;
}
.preview-tag.high {
  background: #fef3c7;
  color: #92400e;
}
.preview-tag.emergency {
  background: #fee2e2;
  color: #991b1b;
}

.close-preview {
  background: none;
  border: none;
  font-size: 1.25rem;
  color: var(--admin-text-muted);
  cursor: pointer;
  padding: 0;
  line-height: 1;
}

.preview-code {
  font-size: 1.125rem;
  font-weight: 700;
  margin-bottom: 1rem;
  color: var(--admin-text-main);
}

.preview-meta {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  margin-bottom: 1.25rem;
}

.meta-item {
  display: flex;
  flex-direction: column;
}
.meta-label {
  font-size: 0.65rem;
  font-weight: 600;
  color: var(--admin-text-muted);
  text-transform: uppercase;
  letter-spacing: 0.025em;
}
.meta-value {
  font-size: 0.875rem;
  color: var(--admin-text-main);
  font-weight: 500;
}

.w-full {
  width: 100%;
}
.p-0 {
  padding: 0 !important;
}

/* ── PNG image marker ── */
:deep(.mapbox-custom-marker) {
  width: 24px;
  height: 31px;
  transform-origin: bottom center;
}

:deep(.png-marker) {
  width: 24px;
  height: 31px;
  cursor: pointer;
  transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1);
  position: relative;
  display: flex;
  align-items: flex-start;
  justify-content: center;
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.25))
    drop-shadow(0 1px 2px rgba(0, 0, 0, 0.15));
}

/* The round top part */
:deep(.png-marker::before) {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 24px;
  height: 24px;
  background: white;
  border-radius: 50%;
  z-index: 0;
}

/* The pointed tail at the bottom */
:deep(.png-marker::after) {
  content: "";
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 0;
  height: 0;
  border-left: 4px solid transparent;
  border-right: 4px solid transparent;
  border-top: 8px solid white;
  z-index: 0;
}

:deep(.mapbox-custom-marker:hover .png-marker) {
  transform: scale(1.15) translateY(-2px);
}

:deep(.png-marker__img) {
  width: 14px;
  height: 14px;
  object-fit: contain;
  display: block;
  flex-shrink: 0;
  position: relative;
  z-index: 1;
  margin-top: 5px;
}

/* ── Mini card popup ── */
:deep(.ibigkasmo-popup .mapboxgl-popup-content) {
  padding: 0;
  border-radius: 12px;
  box-shadow:
    0 8px 32px rgba(0, 0, 0, 0.16),
    0 2px 8px rgba(0, 0, 0, 0.08);
  font-family: inherit;
  overflow: hidden;
  border: 1px solid rgba(0, 0, 0, 0.06);
}

:deep(.ibigkasmo-popup .mapboxgl-popup-tip) {
  border-top-color: white;
}

:deep(.mini-card) {
  min-width: 200px;
}

:deep(.mini-card__header) {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 9px 12px;
  gap: 8px;
}

:deep(.mini-card__code) {
  font-size: 0.72rem;
  font-weight: 800;
  color: white;
  letter-spacing: 0.3px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

:deep(.mini-card__badge) {
  font-size: 0.6rem;
  font-weight: 700;
  text-transform: uppercase;
  background: rgba(255, 255, 255, 0.22);
  color: white;
  border: 1px solid rgba(255, 255, 255, 0.35);
  padding: 2px 6px;
  border-radius: 99px;
  white-space: nowrap;
  flex-shrink: 0;
}

:deep(.mini-card__body) {
  padding: 9px 12px;
  display: flex;
  flex-direction: column;
  gap: 5px;
  background: white;
}

:deep(.mini-card__row) {
  display: flex;
  align-items: flex-start;
  gap: 6px;
  font-size: 0.75rem;
  color: #3f3f46;
  line-height: 1.4;
}

/* ── Search ── */
.map-search {
  position: relative;
  flex: 1;
  max-width: 280px;
}

.search-input-wrap {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background: white;
  border: 1.5px solid #d4d4d8;
  border-radius: 9999px;
  padding: 0.35rem 0.75rem;
  transition: border-color 0.2s;
}

.search-input-wrap:focus-within {
  border-color: #a1a1aa;
  box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.05);
}

.search-icon {
  color: #a1a1aa;
  flex-shrink: 0;
}

.search-input {
  border: none;
  outline: none;
  font-size: 0.75rem;
  font-weight: 500;
  color: #18181b;
  background: transparent;
  width: 100%;
  min-width: 0;
}

.search-input::placeholder {
  color: #a1a1aa;
}

.search-clear {
  background: none;
  border: none;
  color: #a1a1aa;
  font-size: 1rem;
  line-height: 1;
  cursor: pointer;
  padding: 0;
  flex-shrink: 0;
  transition: color 0.15s;
}

.search-clear:hover {
  color: #52525b;
}

.search-results {
  position: absolute;
  top: calc(100% + 6px);
  left: 0;
  right: 0;
  background: white;
  border: 1.5px solid #e4e4e7;
  border-radius: 12px;
  box-shadow:
    0 8px 24px rgba(0, 0, 0, 0.1),
    0 2px 8px rgba(0, 0, 0, 0.06);
  z-index: 200;
  overflow: hidden;
  max-height: 280px;
  overflow-y: auto;
}

.search-result-item {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  padding: 0.6rem 0.875rem;
  cursor: pointer;
  transition: background 0.15s;
  border-bottom: 1px solid #f4f4f5;
}

.search-result-item:last-child {
  border-bottom: none;
}

.search-result-item:hover {
  background: #f4f4f5;
}

.result-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  flex-shrink: 0;
}

.result-info {
  display: flex;
  flex-direction: column;
  gap: 0.1rem;
  flex: 1;
  min-width: 0;
}

.result-code {
  font-size: 0.75rem;
  font-weight: 700;
  color: #09090b;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.result-meta {
  font-size: 0.65rem;
  color: #71717a;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.result-badge {
  font-size: 0.6rem;
  font-weight: 700;
  text-transform: uppercase;
  padding: 0.2rem 0.45rem;
  border-radius: 4px;
  flex-shrink: 0;
}

.result-badge.low {
  background: #dcfce7;
  color: #166534;
}
.result-badge.medium {
  background: #dbeafe;
  color: #1e40af;
}
.result-badge.high {
  background: #fef3c7;
  color: #92400e;
}
.result-badge.emergency {
  background: #fee2e2;
  color: #991b1b;
}

.search-empty {
  padding: 0.875rem;
  font-size: 0.75rem;
  color: #71717a;
  text-align: center;
}
</style>
