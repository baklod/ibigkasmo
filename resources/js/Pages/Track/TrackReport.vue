<template>
  <MainLayout>
    <div class="section" style="padding-top: 100px; min-height: 100vh;">
      <div class="container container-narrow">
        <!-- Header -->
        <div class="text-center mb-6">
          <h1 class="section-title">Track Your Report</h1>
          <p class="section-subtitle">
            Enter your tracking code to check the status and updates of your report.
          </p>
        </div>

        <!-- Tracking Form -->
        <div class="card tracking-form">
          <div class="card-body">
            <form @submit.prevent="trackReport">
              <div class="tracking-input-group">
                <input 
                  type="text" 
                  v-model="trackingCodeInput" 
                  class="form-input tracking-input"
                  placeholder="BIGKAS-2026-XXXX"
                  maxlength="20"
                  required
                >
                <button 
                  type="submit" 
                  class="btn btn-primary btn-lg"
                  :disabled="isLoading"
                >
                  <span v-if="isLoading">
                    <span class="spinner" style="width: 20px; height: 20px; display: inline-block; vertical-align: middle; margin-right: 0.5rem;"></span>
                    Searching...
                  </span>
                  <span v-else>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
                      <circle cx="11" cy="11" r="8"/>
                      <path d="m21 21-4.35-4.35"/>
                    </svg>
                    Track
                  </span>
                </button>
              </div>
              <div class="privacy-notice-inline">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <span>Your tracking activity is private and anonymous.</span>
              </div>
            </form>

            <!-- Error Message -->
            <div v-if="error" class="alert alert-error mt-4">
              {{ error }}
            </div>
          </div>
        </div>

        <!-- Report Details -->
        <div v-if="reportData" class="mt-5">
          <div class="card">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
              <div>
                <h2 style="margin-bottom: 0.25rem;">Report Details</h2>
                <p style="color: var(--text-light); margin-bottom: 0; font-family: monospace;">{{ reportData.tracking_code }}</p>
              </div>
              <span :class="getStatusBadgeClass(reportData.status)">
                {{ reportData.status }}
              </span>
            </div>
            
            <div class="card-body">
              <!-- Report Info Grid -->
              <div class="grid grid-2" style="gap: 1.5rem; margin-bottom: 2rem;">
                <div>
                  <p style="color: var(--text-light); font-size: 0.875rem; margin-bottom: 0.25rem;">Category</p>
                  <p style="font-weight: 600; margin-bottom: 0;">{{ reportData.category }}</p>
                </div>
                <div>
                  <p style="color: var(--text-light); font-size: 0.875rem; margin-bottom: 0.25rem;">Urgency</p>
                  <span :class="getUrgencyBadgeClass(reportData.urgency)">
                    {{ reportData.urgency }}
                  </span>
                </div>
                <div>
                  <p style="color: var(--text-light); font-size: 0.875rem; margin-bottom: 0.25rem;">Barangay</p>
                  <p style="font-weight: 600; margin-bottom: 0;">{{ reportData.barangay }}</p>
                </div>
                <div>
                  <p style="color: var(--text-light); font-size: 0.875rem; margin-bottom: 0.25rem;">Location</p>
                  <p style="font-weight: 600; margin-bottom: 0;">{{ reportData.location }}</p>
                </div>
                <div v-if="reportData.landmark">
                  <p style="color: var(--text-light); font-size: 0.875rem; margin-bottom: 0.25rem;">Landmark</p>
                  <p style="font-weight: 600; margin-bottom: 0;">{{ reportData.landmark }}</p>
                </div>
                <div v-if="reportData.assigned_department">
                  <p style="color: var(--text-light); font-size: 0.875rem; margin-bottom: 0.25rem;">Assigned To</p>
                  <p style="font-weight: 600; margin-bottom: 0;">{{ reportData.assigned_department }}</p>
                </div>
                <div>
                  <p style="color: var(--text-light); font-size: 0.875rem; margin-bottom: 0.25rem;">Submitted On</p>
                  <p style="font-weight: 600; margin-bottom: 0;">{{ formatDate(reportData.created_at) }}</p>
                </div>
                <div>
                  <p style="color: var(--text-light); font-size: 0.875rem; margin-bottom: 0.25rem;">Evidence Files</p>
                  <p style="font-weight: 600; margin-bottom: 0;">{{ reportData.evidence_count }} file(s)</p>
                </div>
                <div class="support-stats">
                  <p style="color: var(--text-light); font-size: 0.875rem; margin-bottom: 0.25rem;">Community Support</p>
                  <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <span class="support-count-badge">
                      👍 {{ reportData.supports_count }} people affected
                    </span>
                    <div v-if="reportData.status !== 'Resolved' && reportData.status !== 'Closed' && reportData.status !== 'Rejected'">
                      <button 
                        v-if="!hasSupported" 
                        @click="supportIssue" 
                        class="support-action-btn"
                        :disabled="isSupporting"
                      >
                        <span v-if="isSupporting" class="spinner-sm"></span>
                        <span v-else>I am also affected</span>
                      </button>
                      <span v-else class="supported-msg">You supported this issue</span>
                    </div>
                    <span v-else class="text-muted" style="font-size: 0.875rem;">Support closed (Issue {{ reportData.status.toLowerCase() }})</span>
                  </div>
                </div>
              </div>

              <!-- Description -->
              <div style="margin-bottom: 2rem;">
                <p style="color: var(--text-light); font-size: 0.875rem; margin-bottom: 0.25rem;">Description</p>
                <div style="background-color: var(--gray-50); padding: 1rem; border-radius: var(--border-radius-md);">
                  <p style="margin-bottom: 0; white-space: pre-wrap;">{{ reportData.description }}</p>
                </div>
              </div>

              <!-- Status Timeline -->
              <div>
                <h3 style="margin-bottom: 1rem;">Status Updates</h3>
                <div class="timeline">
                  <div v-for="(update, index) in reportData.updates" :key="index" class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                      <p class="timeline-date">{{ formatDate(update.date) }}</p>
                      <p class="timeline-message">{{ update.message }}</p>
                      <span :class="getStatusBadgeClass(update.status)" style="margin-top: 0.5rem; display: inline-block;">
                        {{ update.status }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Help Section -->
        <div class="card mt-5" style="background-color: var(--gray-50);">
          <div class="card-body" style="text-align: center;">
            <h3 style="margin-bottom: 1rem;">Lost Your Tracking Code?</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
              Unfortunately, we cannot retrieve lost tracking codes as we do not store any personal information. 
              Please make sure to save your tracking code when submitting a report.
            </p>
            <Link :href="route('report.create')" class="btn btn-primary">
              Submit a New Report
            </Link>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';
import { useToast } from 'vue-toastification';

const props = defineProps({
  trackingCode: String,
  report: Object,
});

const toast = useToast();
const trackingCodeInput = ref(props.trackingCode || '');
const isLoading = ref(false);
const error = ref(null);
const reportData = ref(props.report);
const isSupporting = ref(false);
const hasSupported = ref(props.report?.user_has_supported || false);

const trackReport = async () => {
  isLoading.value = true;
  error.value = null;
  reportData.value = null;
  hasSupported.value = false;

  try {
    const response = await window.axios.get(`/api/reports/track/${trackingCodeInput.value.trim().toUpperCase()}`);
    if (response.data.success) {
      reportData.value = response.data.data;
      hasSupported.value = response.data.data.user_has_supported;
    } else {
      error.value = 'Report not found. Please check your tracking code and try again.';
    }
  } catch (err) {
    console.error('Error tracking report:', err);
    error.value = err.response?.data?.message || 'An error occurred while tracking your report. Please try again.';
  } finally {
    isLoading.value = false;
  }
};

const supportIssue = async () => {
  if (!reportData.value || isSupporting.value) return;

  isSupporting.value = true;
  try {
    const response = await window.axios.post(`/api/reports/${reportData.value.id}/support`);
    if (response.data.success) {
      reportData.value.supports_count = response.data.data.supports_count;
      hasSupported.value = true;
      toast.success('Thank you for supporting this issue!');
    }
  } catch (err) {
    console.error('Error supporting issue:', err);
    toast.error(err.response?.data?.message || 'Failed to support this issue. Please try again.');
  } finally {
    isSupporting.value = false;
  }
};

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const getStatusBadgeClass = (status) => {
  const classes = {
    'Pending Review': 'badge badge-pending',
    'Under Investigation': 'badge badge-investigation',
    'In Progress': 'badge badge-progress',
    'Resolved': 'badge badge-resolved',
    'Closed': 'badge badge-closed',
    'Rejected': 'badge badge-rejected',
  };
  return classes[status] || 'badge';
};

const getUrgencyBadgeClass = (urgency) => {
  const classes = {
    'Low': 'badge badge-low',
    'Medium': 'badge badge-medium',
    'High': 'badge badge-high',
    'Emergency': 'badge badge-emergency',
  };
  return classes[urgency] || 'badge';
};
</script>

<style scoped>
.support-stats {
  grid-column: span 2;
  margin-top: 0.5rem;
  padding-top: 1rem;
  border-top: 1px dashed var(--gray-200);
}

.support-count-badge {
  background: var(--gray-100);
  color: var(--primary-color);
  padding: 0.5rem 1rem;
  border-radius: 100px;
  font-weight: 700;
  font-size: 0.875rem;
}

.support-action-btn {
  background: var(--primary-color);
  color: white;
  border: none;
  padding: 0.5rem 1.25rem;
  border-radius: 100px;
  font-weight: 600;
  font-size: 0.875rem;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.support-action-btn:hover:not(:disabled) {
  background: var(--primary-dark);
  transform: translateY(-1px);
}

.support-action-btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.privacy-notice-inline {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  margin-top: 1rem;
  font-size: 0.8125rem;
  color: var(--text-light);
}

.privacy-notice-inline svg {
  color: var(--green);
}

.supported-msg {
  color: var(--green);
  font-weight: 600;
  font-size: 0.875rem;
  display: flex;
  align-items: center;
  gap: 0.35rem;
}

.supported-msg::before {
  content: "✓";
  font-weight: 800;
}

.spinner-sm {
  width: 14px;
  height: 14px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-top-color: white;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

@media (max-width: 640px) {
  .support-stats {
    grid-column: span 1;
  }
}
</style>
