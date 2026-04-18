<template>
  <AdminLayout>
    <div class="reports-page">
      <!-- Page Header -->
      <div class="page-header mb-6">
        <div class="header-content-wrapper">
          <div>
            <h1 class="dashboard-title">Report Management</h1>
            <p class="dashboard-subtitle">Manage and review citizen reports</p>
          </div>
          <div class="header-actions">
            <div class="export-dropdown">
              <button @click="showExportOptions = !showExportOptions" class="btn btn-outline btn-export">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Export Summary
              </button>
              <div v-if="showExportOptions" class="export-menu">
                <div class="export-menu-header">Select Month</div>
                <div class="export-menu-body">
                  <select v-model="exportMonth" class="form-select mb-2">
                    <option v-for="m in 12" :key="m" :value="m">{{ getMonthName(m) }}</option>
                  </select>
                  <select v-model="exportYear" class="form-select mb-3">
                    <option v-for="y in [2024, 2025, 2026]" :key="y" :value="y">{{ y }}</option>
                  </select>
                  <button @click="downloadMonthlyReport" class="btn btn-primary btn-sm w-full">
                    Download PDF
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="card mb-6">
        <div class="card-body">
          <div class="filter-grid">
            <div class="filter-item search">
              <label class="form-label">Search</label>
              <input
                type="text"
                v-model="filterForm.search"
                class="form-input"
                placeholder="Tracking code, description..."
              />
            </div>

            <div class="filter-item">
              <label class="form-label">Status</label>
              <select v-model="filterForm.status" class="form-select">
                <option value="">All Statuses</option>
                <option value="Pending Review">Pending Review</option>
                <option value="Under Investigation">Under Investigation</option>
                <option value="In Progress">In Progress</option>
                <option value="Resolved">Resolved</option>
                <option value="Closed">Closed</option>
                <option value="Rejected">Rejected</option>
              </select>
            </div>

            <div class="filter-item">
              <label class="form-label">Category</label>
              <select v-model="filterForm.category" class="form-select">
                <option value="">All Categories</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                  {{ cat.name }}
                </option>
              </select>
            </div>

            <div class="filter-item">
              <label class="form-label">Urgency</label>
              <select v-model="filterForm.urgency" class="form-select">
                <option value="">All Urgencies</option>
                <option value="Low">Low</option>
                <option value="Medium">Medium</option>
                <option value="High">High</option>
                <option value="Emergency">Emergency</option>
              </select>
            </div>

            <div class="filter-actions">
              <button @click="applyFilters" class="btn btn-primary">
                Filter
              </button>
              <button @click="resetFilters" class="btn btn-outline">Reset</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Reports Table -->
      <div class="card">
        <div class="card-body p-0">
          <div
            v-if="reports.data.length === 0"
            class="empty-state"
          >
            <svg class="empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            <p class="text-muted-foreground">
              No reports found matching your criteria.
            </p>
          </div>

          <div v-else class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Code</th>
                  <th>Category</th>
                  <th class="d-none d-md-table-cell">Barangay</th>
                  <th class="d-none d-lg-table-cell">Location</th>
                  <th>Urgency</th>
                  <th>Status</th>
                  <th class="d-none d-xl-table-cell">Assigned</th>
                  <th class="d-none d-sm-table-cell">Date</th>
                  <th class="text-right">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="report in reports.data" :key="report.id">
                  <td>
                    <span class="font-medium tracking-code-mono">{{ report.tracking_code }}</span>
                  </td>
                  <td>{{ report.category }}</td>
                  <td class="d-none d-md-table-cell">{{ report.barangay }}</td>
                  <td class="d-none d-lg-table-cell truncate-cell" :title="report.location">
                    {{ report.location }}
                  </td>
                  <td>
                    <span :class="['urgency-tag', report.urgency.toLowerCase()]">
                      {{ report.urgency }}
                    </span>
                  </td>
                  <td>
                    <span :class="getStatusBadgeClass(report.status)">
                      {{ report.status }}
                    </span>
                  </td>
                  <td class="d-none d-xl-table-cell text-muted-foreground">
                    {{ report.assigned_department || "Not assigned" }}
                  </td>
                  <td class="d-none d-sm-table-cell text-muted-foreground">
                    {{ formatDate(report.created_at) }}
                  </td>
                  <td class="text-right">
                    <Link
                      :href="route('admin.reports.show', report.id)"
                      class="btn btn-sm btn-outline"
                    >
                      View
                    </Link>
                  </td>
                </tr>
              </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination-container" v-if="reports.links.length > 3">
              <div class="pagination-info d-none d-md-block text-muted-foreground">
                Showing {{ reports.from }} to {{ reports.to }} of {{ reports.total }} reports
              </div>
              <div class="pagination-links">
                <Link
                  v-for="(link, index) in reports.links"
                  :key="index"
                  :href="link.url"
                  :class="['pagination-link', { active: link.active, disabled: !link.url }]"
                  v-html="link.label"
                  preserve-scroll
                />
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
import { Link, useForm } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
  reports: Object,
  categories: Array,
  filters: Object,
});

const showExportOptions = ref(false);
const exportMonth = ref(new Date().getMonth() + 1);
const exportYear = ref(new Date().getFullYear());

const getMonthName = (monthIndex) => {
  return new Date(0, monthIndex - 1).toLocaleString('default', { month: 'long' });
};

const downloadMonthlyReport = () => {
  window.open(route('admin.reports.export.monthly', { 
    month: exportMonth.value, 
    year: exportYear.value 
  }), '_blank');
  showExportOptions.value = false;
};

const filterForm = useForm({
  search: props.filters.search || "",
  status: props.filters.status || "",
  category: props.filters.category || "",
  urgency: props.filters.urgency || "",
});

const applyFilters = () => {
  filterForm.get(route("admin.reports.index"), {
    preserveState: true,
    preserveScroll: true,
  });
};

const resetFilters = () => {
  filterForm.search = "";
  filterForm.status = "";
  filterForm.category = "";
  filterForm.urgency = "";
  applyFilters();
};

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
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

const getUrgencyBadgeClass = (urgency) => {
  const classes = {
    Low: "badge badge-low",
    Medium: "badge badge-medium",
    High: "badge badge-high",
    Emergency: "badge badge-emergency",
  };
  return classes[urgency] || "badge";
};
</script>

<style scoped>
.page-header {
  margin-bottom: 2rem;
}

.header-content-wrapper {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 1.5rem;
}

.export-dropdown {
  position: relative;
}

.export-menu {
  position: absolute;
  top: 100%;
  right: 0;
  margin-top: 0.5rem;
  width: 200px;
  background: white;
  border: 1px solid var(--admin-border);
  border-radius: var(--radius);
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
  z-index: 50;
  overflow: hidden;
}

.export-menu-header {
  padding: 0.75rem 1rem;
  background: #f8fafc;
  border-bottom: 1px solid var(--admin-border);
  font-size: 0.75rem;
  font-weight: 700;
  color: var(--admin-text-muted);
  text-transform: uppercase;
}

.export-menu-body {
  padding: 1rem;
}

.btn-export {
  display: flex;
  align-items: center;
  background: white;
}

.mb-2 { margin-bottom: 0.5rem; }
.mb-3 { margin-bottom: 0.75rem; }
.mr-2 { margin-right: 0.5rem; }

@media (max-width: 640px) {
  .header-content-wrapper {
    flex-direction: column;
    align-items: stretch;
  }
  .export-menu {
    left: 0;
    width: 100%;
  }
}

.reports-page {
  animation: fadeIn 0.4s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Filters */
.filter-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 1.25rem;
  align-items: flex-end;
}

.filter-item.search {
  grid-column: span 2;
}

@media (max-width: 768px) {
  .filter-item.search {
    grid-column: span 1;
  }
}

.filter-actions {
  display: flex;
  gap: 0.75rem;
}

/* Table */
.truncate-cell {
  max-width: 200px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.tracking-code-mono {
  font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
  font-size: 0.8125rem;
  color: #18181b;
  background: #f4f4f5;
  padding: 0.125rem 0.375rem;
  border-radius: 4px;
}

.urgency-tag {
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  font-size: 0.7rem;
  font-weight: 600;
  text-transform: uppercase;
}

.urgency-tag.low { background: #dcfce7; color: #166534; }
.urgency-tag.medium { background: #fef9c3; color: #854d0e; }
.urgency-tag.high { background: #ffedd5; color: #9a3412; }
.urgency-tag.emergency { background: #fee2e2; color: #991b1b; }

.text-right { text-align: right; }

/* Empty State */
.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
}

.empty-icon {
  width: 48px;
  height: 48px;
  color: #a1a1aa;
}

/* Pagination */
.pagination-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  border-top: 1px solid var(--admin-border);
}

.pagination-links {
  display: flex;
  gap: 0.25rem;
}

.pagination-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 32px;
  height: 32px;
  padding: 0 0.5rem;
  font-size: 0.875rem;
  font-weight: 500;
  color: #18181b;
  text-decoration: none;
  border-radius: 4px;
  border: 1px solid #e4e4e7;
  background: #ffffff;
  transition: all 0.2s;
}

.pagination-link:hover:not(.disabled) {
  background-color: #f4f4f5;
}

.pagination-link.active {
  background: #18181b;
  border-color: #18181b;
  color: #ffffff;
}

.pagination-link.disabled {
  opacity: 0.5;
  cursor: not-allowed;
  background: #fafafa;
}

@media (max-width: 768px) {
  .pagination-container {
    justify-content: center;
  }
}

.badge-pending { background: #fef3c7; color: #92400e; }
.badge-investigation { background: #dbeafe; color: #1e40af; }
.badge-progress { background: #e0e7ff; color: #3730a3; }
.badge-resolved { background: #d1fae5; color: #065f46; }
.badge-closed { background: #f3f4f6; color: #374151; }
.badge-rejected { background: #fee2e2; color: #991b1b; }
</style>
