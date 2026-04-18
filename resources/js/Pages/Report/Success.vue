<template>
  <MainLayout>
    <div class="section" style="padding-top: 100px; min-height: 100vh;">
      <div class="container container-narrow">
        <div class="card" style="text-align: center; padding: 3rem;">
          <!-- Success Icon -->
          <div class="success-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
              <polyline points="20 6 9 17 4 12"/>
            </svg>
          </div>

          <h1 v-if="isSupported" style="font-size: 2rem; margin-bottom: 1rem;">Report Supported!</h1>
          <h1 v-else style="font-size: 2rem; margin-bottom: 1rem;">Report Submitted Successfully!</h1>
          
          <p v-if="isSupported" style="color: var(--text-secondary); font-size: 1.125rem; margin-bottom: 2rem;">
            Thank you for supporting this existing report. Your support helps city officials understand the severity and scale of the issue.
          </p>
          <p v-else style="color: var(--text-secondary); font-size: 1.125rem; margin-bottom: 2rem;">
            Thank you for helping improve Iriga City. Your report has been received and will be reviewed by our team.
          </p>

          <!-- Tracking Code -->
          <div class="tracking-code-box">
            <div class="tracking-code-label">Your Tracking Code</div>
            <div class="tracking-code-value">{{ trackingCode }}</div>
          </div>

          <div class="alert alert-info" style="text-align: left;">
            <p style="margin-bottom: 0.5rem;"><strong>Important:</strong></p>
            <ul style="margin-left: 1.5rem; margin-bottom: 0;">
              <li>Save this tracking code - it is the only way to check your report status</li>
              <li>We do not store any personal information</li>
              <li>You will receive updates as your report progresses</li>
            </ul>
          </div>

          <!-- Action Buttons -->
          <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
            <Link :href="route('report.track')" class="btn btn-primary btn-lg">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
                <circle cx="11" cy="11" r="8"/>
                <path d="m21 21-4.35-4.35"/>
              </svg>
              Track My Report
            </Link>
            <button @click="copyTrackingCode" class="btn btn-outline btn-lg">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
              </svg>
              {{ copied ? 'Copied!' : 'Copy Code' }}
            </button>
          </div>

          <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--gray-200);">
            <Link :href="route('home')" class="btn btn-white">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
              </svg>
              Back to Home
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
import { ref, onMounted } from 'vue';

const props = defineProps({
  trackingCode: String,
});

const copied = ref(false);
const isSupported = ref(false);

onMounted(() => {
  const params = new URLSearchParams(window.location.search);
  isSupported.value = params.get('supported') === 'true';
});

const copyTrackingCode = async () => {
  try {
    await navigator.clipboard.writeText(props.trackingCode);
    copied.value = true;
    setTimeout(() => {
      copied.value = false;
    }, 2000);
  } catch (err) {
    console.error('Failed to copy:', err);
  }
};
</script>
