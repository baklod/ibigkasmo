<template>
  <AdminLayout>
    <div class="dashboard-page">
      <!-- Page Header -->
      <div class="page-header-box mb-6">
        <div class="header-info">
          <h1 class="dashboard-title">Dashboard</h1>
          <p class="dashboard-subtitle">
            Welcome back, {{ $page.props.auth.user.name }}
          </p>
        </div>
        <div class="header-actions">
          <Link
            :href="route('admin.reports.index')"
            class="btn btn-primary"
          >
            <svg
              width="16"
              height="16"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <path d="M5 12h14" />
              <path d="M12 5v14" />
            </svg>
            Manage Reports
          </Link>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="dashboard-stats mb-6">
        <div class="stat-card">
          <div class="stat-card-header">
            <span class="stat-card-title">Total Reports</span>
            <svg class="stat-card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg>
          </div>
          <div class="stat-card-value">{{ stats.total }}</div>
          <p class="text-xs text-muted-foreground">+2.1% from last month</p>
        </div>

        <div class="stat-card">
          <div class="stat-card-header">
            <span class="stat-card-title">Pending Review</span>
            <svg class="stat-card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
          <div class="stat-card-value">{{ stats.pending_review }}</div>
          <p class="text-xs text-muted-foreground">Requires attention</p>
        </div>

        <div class="stat-card">
          <div class="stat-card-header">
            <span class="stat-card-title">Active Cases</span>
            <svg class="stat-card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
          </div>
          <div class="stat-card-value">{{ stats.under_investigation }}</div>
          <p class="text-xs text-muted-foreground">Currently being investigated</p>
        </div>

        <div class="stat-card">
          <div class="stat-card-header">
            <span class="stat-card-title">Resolved</span>
            <svg class="stat-card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          </div>
          <div class="stat-card-value">{{ stats.resolved }}</div>
          <p class="text-xs text-muted-foreground">Total issues fixed</p>
        </div>
      </div>

      <!-- Main Dashboard Grid -->
      <div class="dashboard-grid">
        <!-- Reports Overview (Line Chart) -->
        <div class="card chart-main">
          <div class="card-header">
            <h3>Reports Overview</h3>
            <p>Monthly report submissions for the last 6 months</p>
          </div>
          <div class="card-body">
            <div class="chart-container">
              <Line :data="chartData" :options="chartOptions" />
            </div>
          </div>
        </div>

        <!-- Recent Reports -->
        <div class="card recent-reports">
          <div class="card-header flex items-center justify-between">
            <div>
              <h3>Recent Submissions</h3>
              <p>You have {{ stats.pending_review }} reports pending review</p>
            </div>
            <Link :href="route('admin.reports.index')" class="text-sm font-medium hover:underline">View All</Link>
          </div>
          <div class="card-body p-0">
            <div class="table-container">
              <table class="table">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th class="text-right">Date</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="report in recentReports" :key="report.id">
                    <td>
                      <span class="font-medium">{{ report.tracking_code }}</span>
                    </td>
                    <td>{{ report.category }}</td>
                    <td>
                      <span :class="getStatusBadgeClass(report.status)">
                        {{ report.status }}
                      </span>
                    </td>
                    <td class="text-right text-muted-foreground">{{ formatDate(report.created_at) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Categories & Barangays -->
        <div class="card">
          <div class="card-header">
            <h3>Reports by Category</h3>
          </div>
          <div class="card-body">
            <div class="category-list">
              <div
                v-for="(count, category) in reportsByCategory"
                :key="category"
                class="category-item"
              >
                <div class="category-info">
                  <span class="category-name">{{ category }}</span>
                  <span class="category-count">{{ count }}</span>
                </div>
                <div class="progress-bar-container">
                  <div
                    class="progress-bar"
                    :style="{
                      width:
                        (count / Math.max(...Object.values(reportsByCategory))) *
                          100 +
                        '%',
                    }"
                  ></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3>Top Barangays</h3>
          </div>
          <div class="card-body">
            <div class="category-list">
              <div
                v-for="(count, barangay) in reportsByBarangay"
                :key="barangay"
                class="category-item"
              >
                <div class="category-info">
                  <span class="category-name">{{ barangay }}</span>
                  <span class="category-count">{{ count }}</span>
                </div>
                <div class="progress-bar-container">
                  <div
                    class="progress-bar secondary"
                    :style="{
                      width:
                        (count / Math.max(...Object.values(reportsByBarangay))) *
                          100 +
                        '%',
                    }"
                  ></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { Link } from "@inertiajs/vue3";
import { computed } from "vue";
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler
} from 'chart.js';
import { Line } from 'vue-chartjs';

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler
);

const props = defineProps({
  stats: Object,
  reportsByCategory: Object,
  reportsByBarangay: Object,
  recentReports: Array,
  monthlyData: Array,
});

const chartData = computed(() => ({
  labels: props.monthlyData.map(d => d.month),
  datasets: [
    {
      label: 'Reports',
      data: props.monthlyData.map(d => d.count),
      borderColor: '#18181b',
      backgroundColor: 'rgba(24, 24, 27, 0.05)',
      fill: true,
      tension: 0.4,
      pointRadius: 4,
      pointBackgroundColor: '#ffffff',
      pointBorderWidth: 2,
    }
  ]
}));

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: false
    },
    tooltip: {
      mode: 'index',
      intersect: false,
      backgroundColor: '#18181b',
      padding: 12,
      cornerRadius: 8,
      titleFont: { size: 12, weight: '600' },
      bodyFont: { size: 12 },
    }
  },
  scales: {
    y: {
      beginAtZero: true,
      grid: {
        color: '#f1f1f1',
        drawBorder: false,
      },
      ticks: {
        stepSize: 1,
        font: { size: 11, color: '#888' }
      }
    },
    x: {
      grid: {
        display: false,
      },
      ticks: {
        font: { size: 11, color: '#888' }
      }
    }
  }
};

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
  });
};

const getStatusBadgeClass = (status) => {
  const classes = {
    "Pending Review": "badge badge-pending",
    "Under Investigation": "badge badge-investigation",
    "In Progress": "badge badge-progress",
    Resolved: "badge badge-resolved",
    Closed: "badge badge-closed",
    Rejected: "badge badge-rejected",
  };
  return classes[status] || "badge";
};
</script>

<style scoped>
.dashboard-page {
  animation: fadeIn 0.4s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: translateY(0); }
}

.dashboard-title {
  font-size: 1.875rem;
  font-weight: 700;
  letter-spacing: -0.025em;
  color: #09090b;
}

.dashboard-subtitle {
  color: #71717a;
  font-size: 0.875rem;
}

.text-xs { font-size: 0.75rem; }
.text-sm { font-size: 0.875rem; }
.text-muted-foreground { color: #71717a; }
.font-medium { font-weight: 500; }
.mb-6 { margin-bottom: 1.5rem; }
.items-center { align-items: center; }
.justify-between { justify-content: space-between; }
.flex { display: flex; }

.dashboard-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem;
}

.chart-main {
  grid-column: span 1;
}

.recent-reports {
  grid-column: span 1;
}

@media (max-width: 1024px) {
  .dashboard-grid {
    grid-template-columns: 1fr;
  }
  .chart-main, .recent-reports {
    grid-column: span 1;
  }
}

.chart-container {
  height: 300px;
  width: 100%;
}

.category-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.category-info {
  display: flex;
  justify-content: space-between;
  margin-bottom: 0.25rem;
}

.category-name {
  font-size: 0.875rem;
  font-weight: 500;
}

.category-count {
  font-weight: 600;
  color: #18181b;
}

.progress-bar-container {
  height: 6px;
  background-color: #f4f4f5;
  border-radius: 3px;
  overflow: hidden;
}

.progress-bar {
  height: 100%;
  background-color: #18181b;
  border-radius: 3px;
}

.progress-bar.secondary {
  background-color: #71717a;
}

.badge-pending { background: #fef3c7; color: #92400e; }
.badge-investigation { background: #dbeafe; color: #1e40af; }
.badge-progress { background: #e0e7ff; color: #3730a3; }
.badge-resolved { background: #d1fae5; color: #065f46; }
.badge-closed { background: #f3f4f6; color: #374151; }
.badge-rejected { background: #fee2e2; color: #991b1b; }
</style>

