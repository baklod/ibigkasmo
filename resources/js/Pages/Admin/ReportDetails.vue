<template>
  <AdminLayout>
    <div class="page-wrapper">
      <!-- Page Header -->
      <div class="page-header">
        <Link :href="route('admin.reports.index')" class="back-link">
          <svg
            width="16"
            height="16"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M19 12H5M12 19l-7-7 7-7" />
          </svg>
          Back to Reports
        </Link>
        <div class="header-content">
          <div>
            <h1 class="page-title">
              {{ report.tracking_code }}
            </h1>
            <p class="page-subtitle">
              Submitted on {{ formatDate(report.created_at) }}
            </p>
          </div>
          <span
            :class="getStatusBadgeClass(report.status)"
            class="status-badge"
          >
            {{ report.status }}
          </span>
        </div>
      </div>

      <div class="page-container">
        <!-- Left Column - Report Details -->
        <div class="details-column">
          <!-- Basic Info Grid -->
          <div class="card info-grid-card">
            <div class="card-header">
              <h3 style="margin-bottom: 0">Report Information</h3>
            </div>
            <div class="card-body">
              <div class="info-grid">
                <div class="info-field">
                  <label class="info-label">Category</label>
                  <p class="info-value">{{ report.category_name }}</p>
                </div>

                <div class="info-field">
                  <label class="info-label">Urgency Level</label>
                  <span :class="getUrgencyBadgeClass(report.urgency)">
                    {{ report.urgency }}
                  </span>
                </div>

                <div class="info-field">
                  <label class="info-label">Barangay</label>
                  <p class="info-value">{{ report.barangay }}</p>
                </div>

                <div class="info-field">
                  <label class="info-label">Location</label>
                  <p class="info-value">{{ report.location }}</p>
                </div>

                <div v-if="report.landmark" class="info-field">
                  <label class="info-label">Landmark</label>
                  <p class="info-value">{{ report.landmark }}</p>
                </div>

                <div class="info-field">
                  <label class="info-label">Assigned Department</label>
                  <p class="info-value">
                    {{ report.assigned_department || "Not assigned" }}
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Description -->
          <div class="card description-card">
            <div class="card-header">
              <h3 style="margin-bottom: 0">Description</h3>
            </div>
            <div class="card-body">
              <p class="description-text">
                {{ report.description }}
              </p>
            </div>
          </div>

          <!-- Evidence -->
          <div
            class="card evidence-card"
            v-if="report.evidence_paths && report.evidence_paths.length > 0"
          >
            <div class="card-header">
              <h3 style="margin-bottom: 0">
                Evidence ({{ report.evidence_paths.length }} files)
              </h3>
            </div>
            <div class="card-body">
              <div class="evidence-grid">
                <div
                  v-for="(path, index) in report.evidence_paths"
                  :key="index"
                  class="evidence-item"
                >
                  <a :href="path" target="_blank" class="evidence-link">
                    <img
                      v-if="isImage(path)"
                      :src="path"
                      class="evidence-image"
                      alt="Evidence"
                    />
                    <div v-else class="evidence-file-placeholder">
                      <svg
                        width="40"
                        height="40"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                      >
                        <path
                          d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                        />
                        <polyline points="14 2 14 8 20 8" />
                      </svg>
                    </div>
                    <p class="evidence-label">File {{ index + 1 }}</p>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Middle Column - Actions -->
        <div class="actions-column">
          <!-- Assign Department Card -->
          <div class="card actions-card mb-4">
            <div class="card-header">
              <h3 style="margin-bottom: 0">Assign Department</h3>
            </div>
            <div class="card-body">
              <div class="form-section">
                <label class="form-label">Select Department</label>
                <div class="form-input-group">
                  <select
                    v-model.number="assignForm.department_id"
                    class="form-select"
                  >
                    <option :value="null">Select Department</option>
                    <option
                      v-for="dept in departments"
                      :key="dept.id"
                      :value="dept.id"
                    >
                      {{ dept.name }}
                    </option>
                  </select>
                  <button
                    @click="assignDepartment"
                    class="btn btn-primary btn-sm"
                    :disabled="!assignForm.department_id || assignForm.processing"
                  >
                    {{ assignForm.processing ? "Assigning..." : "Assign" }}
                  </button>
                </div>
              </div>

              <div class="form-section">
                <label class="form-label">Assignment Notes (Optional)</label>
                <textarea
                  v-model="assignForm.message"
                  class="form-textarea"
                  rows="2"
                  placeholder="Add notes about this assignment..."
                ></textarea>
              </div>
            </div>
          </div>

          <!-- Update Status Card -->
          <div class="card actions-card">
            <div class="card-header">
              <h3 style="margin-bottom: 0">Update Status</h3>
            </div>
            <div class="card-body">
              <div class="form-section">
                <label class="form-label">Select Status</label>
                <select v-model="statusForm.status" class="form-select">
                  <option value="">Select Status</option>
                  <option value="Pending Review">Pending Review</option>
                  <option value="Under Investigation">Under Investigation</option>
                  <option value="In Progress">In Progress</option>
                  <option value="Resolved">Resolved</option>
                  <option value="Closed">Closed</option>
                  <option value="Rejected">Rejected</option>
                </select>
              </div>

              <div class="form-section">
                <label class="form-label">Update Message</label>
                <textarea
                  v-model="statusForm.message"
                  class="form-textarea"
                  rows="3"
                  placeholder="Enter update message..."
                ></textarea>
              </div>

              <button
                @click="updateStatus"
                class="btn btn-primary btn-block"
                :disabled="!statusForm.status || statusForm.processing"
              >
                {{ statusForm.processing ? "Updating..." : "Update Status" }}
              </button>
            </div>
          </div>
        </div>

        <!-- Right Column - Status History -->
        <div class="history-column">
          <!-- Status History -->
          <div class="card history-card">
            <div class="card-header">
              <h3 style="margin-bottom: 0">Status History</h3>
            </div>
            <div class="card-body">
              <div
                v-if="report.updates && report.updates.length > 0"
                class="history-timeline"
              >
                <div
                  v-for="(update, index) in report.updates"
                  :key="index"
                  class="history-item"
                >
                  <div class="history-dot"></div>
                  <div class="history-content">
                    <div class="history-meta">
                      <p class="history-date">
                        {{ formatDate(update.created_at) }}
                      </p>
                      <p class="history-author">by {{ update.created_by }}</p>
                    </div>
                    <p class="history-message">{{ update.message }}</p>
                    <span
                      :class="getStatusBadgeClass(update.status)"
                      style="display: inline-block; margin-top: 0.5rem"
                    >
                      {{ update.status }}
                    </span>
                  </div>
                </div>
              </div>
              <div v-else class="empty-state">
                <p>No updates yet.</p>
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
import { useToast } from "vue-toastification";

const props = defineProps({
  report: Object,
  departments: Array,
});

const toast = useToast();

const assignForm = useForm({
  department_id: props.report.assigned_department_id || null,
  message: "",
});

const statusForm = useForm({
  status: "",
  message: "",
});

const assignDepartment = () => {
  assignForm.post(route("admin.reports.assign", props.report.id), {
    onSuccess: () => {
      assignForm.reset("department_id", "message");
    },
    onError: (errors) => {
      toast.error(
        errors && Object.values(errors).length
          ? Object.values(errors).join(" ")
          : "Failed to assign department.",
      );
      assignForm.processing = false;
    },
    onStart: () => {
      assignForm.processing = true;
    },
    onFinish: () => {
      assignForm.processing = false;
    },
  });
};

const updateStatus = () => {
  if (assignForm.processing) return;
  statusForm.put(route("admin.reports.status", props.report.id), {
    onSuccess: () => {
      statusForm.reset();
    },
    onError: (errors) => {
      toast.error(
        errors && Object.values(errors).length
          ? Object.values(errors).join(" ")
          : "Failed to update status.",
      );
    },
  });
};

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
};

const isImage = (path) => {
  return /\.(jpg|jpeg|png|gif|webp)$/i.test(path);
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
/* Page Layout */
.page-wrapper {
  padding: 0;
}

/* Page Header */
.page-header {
  margin-bottom: 2rem;
  padding-bottom: 1.5rem;
  border-bottom: 1px solid var(--admin-border);
}

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  margin-bottom: 1rem;
  color: var(--admin-text-muted);
  text-decoration: none;
  font-size: 0.8125rem;
  font-weight: 500;
  transition: color 0.2s;
}

.back-link:hover {
  color: var(--admin-text-main);
}

.header-content {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 1.5rem;
}

.page-title {
  margin: 0;
  margin-bottom: 0.25rem;
  font-size: 1.875rem;
  font-weight: 700;
  color: var(--admin-text-main);
  letter-spacing: -0.025em;
  word-break: break-word;
}

.page-subtitle {
  margin: 0;
  font-size: 0.875rem;
  color: var(--admin-text-muted);
  font-weight: 400;
}

.status-badge {
  font-size: 0.75rem;
  padding: 0.375rem 0.75rem;
  white-space: nowrap;
  flex-shrink: 0;
  border-radius: 6px;
  font-weight: 600;
  text-transform: uppercase;
}

/* Layout */
.page-container {
  display: grid;
  grid-template-columns: 1.5fr 350px 320px;
  gap: 1.5rem;
  align-items: start;
}

.details-column,
.actions-column,
.history-column {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.mb-4 {
  margin-bottom: 1.5rem;
}

/* Cards */
.card {
  background: #ffffff;
  border-radius: var(--radius);
  border: 1px solid var(--admin-border);
  overflow: hidden;
}

.card-header {
  padding: 1.25rem 1.5rem;
  border-bottom: 1px solid var(--admin-border);
  background: #ffffff;
}

.card-header h3 {
  font-size: 1rem;
  font-weight: 600;
  color: var(--admin-text-main);
  letter-spacing: -0.025em;
}

.card-body {
  padding: 1.5rem;
}

/* Info Grid */
.info-grid-card {
  grid-column: auto;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem;
}

.info-field {
  display: flex;
  flex-direction: column;
}

.info-label {
  font-size: 0.7rem;
  font-weight: 600;
  color: var(--admin-text-muted);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin-bottom: 0.375rem;
}

.info-value {
  font-size: 0.875rem;
  color: var(--admin-text-main);
  font-weight: 500;
  margin: 0;
  word-break: break-word;
}

/* Description */
.description-card {
  margin: 0;
}

.description-text {
  white-space: pre-wrap;
  margin: 0;
  line-height: 1.6;
  color: var(--admin-text-main);
  font-size: 0.875rem;
  word-break: break-word;
}

/* Evidence */
.evidence-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
  gap: 1rem;
}

.evidence-item {
  border: 1px solid var(--admin-border);
  border-radius: 6px;
  overflow: hidden;
  background: #fafafa;
  transition: all 0.2s;
}

.evidence-item:hover {
  border-color: var(--admin-text-muted);
}

.evidence-link {
  display: block;
  text-decoration: none;
  color: inherit;
}

.evidence-image {
  width: 100%;
  height: 130px;
  object-fit: cover;
  display: block;
}

.evidence-file-placeholder {
  width: 100%;
  height: 130px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f4f4f5;
  color: var(--admin-text-muted);
}

.evidence-label {
  padding: 0.5rem;
  font-size: 0.75rem;
  margin: 0;
  text-align: center;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  color: var(--admin-text-muted);
  font-weight: 500;
}

/* Forms */
.form-section {
  margin-bottom: 1.25rem;
}

.form-section:last-child {
  margin-bottom: 0;
}

.form-label {
  font-size: 0.8125rem;
  font-weight: 500;
  color: var(--admin-text-main);
  margin-bottom: 0.375rem;
  display: block;
}

.form-input-group {
  display: flex;
  gap: 0.5rem;
}

.form-select,
.form-textarea {
  width: 100%;
  padding: 0.5rem 0.75rem;
  border: 1px solid var(--admin-border);
  border-radius: 6px;
  font-size: 0.875rem;
  background: #ffffff;
  color: var(--admin-text-main);
  transition: border-color 0.2s;
}

.form-select:focus,
.form-textarea:focus {
  outline: none;
  border-color: var(--admin-text-muted);
}

.form-textarea {
  resize: vertical;
  min-height: 80px;
}

.divider {
  height: 1px;
  background: var(--admin-border);
  margin: 1.5rem 0;
}

/* Status History */
.history-card {
  margin-top: 0;
}

.history-timeline {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.history-item {
  display: flex;
  gap: 0.75rem;
  padding: 0.75rem 0;
  border-left: 2px solid #e0e0e0;
  padding-left: 1rem;
  position: relative;
}

.history-dot {
  position: absolute;
  left: -6.5px;
  top: 0.75rem;
  width: 11px;
  height: 11px;
  border-radius: 50%;
  background: white;
  border: 2px solid #0066cc;
  flex-shrink: 0;
}

.history-content {
  flex: 1;
  min-width: 0;
}

.history-meta {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 0.35rem;
  flex-wrap: wrap;
}

.history-date {
  font-size: 0.75rem;
  color: #888;
  margin: 0;
  font-weight: 500;
}

.history-author {
  font-size: 0.75rem;
  color: #888;
  margin: 0;
  font-weight: 500;
}

.history-message {
  font-size: 0.875rem;
  color: #333;
  margin: 0.25rem 0;
  line-height: 1.4;
  word-break: break-word;
}

.empty-state {
  text-align: center;
  padding: 2rem 1rem;
  color: #999;
}

.empty-state p {
  margin: 0;
  font-size: 0.9rem;
}

/* Responsive */
@media (max-width: 1400px) {
  .page-container {
    grid-template-columns: 1fr 320px 280px;
    gap: 1.5rem;
  }

  .actions-column,
  .history-column {
    position: static;
  }
}

@media (max-width: 1200px) {
  .page-container {
    grid-template-columns: 1fr 300px;
    gap: 1.5rem;
  }

  .history-column {
    grid-column: 1 / -1;
  }

  .actions-column,
  .history-column {
    position: static;
  }
}

@media (max-width: 900px) {
  .page-container {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }

  .details-column,
  .actions-column,
  .history-column {
    grid-column: 1 / -1;
  }

  .info-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 600px) {
  .page-container {
    gap: 1rem;
  }

  .info-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }

  .evidence-grid {
    grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
    gap: 0.75rem;
  }

  .card-body,
  .card-header {
    padding: 1rem;
  }

  .form-section {
    margin-bottom: 1rem;
  }

  .divider {
    margin: 1rem 0;
  }

  .page-title {
    font-size: 1.5rem;
  }

  .header-content {
    flex-direction: column;
    align-items: flex-start;
  }

  .status-badge {
    align-self: flex-start;
  }
}
</style>
