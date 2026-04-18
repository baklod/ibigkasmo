<template>
  <MainLayout>
    <!-- ── PAGE HERO ─────────────────────────────────── -->
    <section class="page-hero">
      <div class="hero-grid" aria-hidden="true"></div>
      <div class="hero-glow" aria-hidden="true"></div>
      <div class="hero-inner">
        <div class="hero-icon" aria-hidden="true">
          <svg
            width="26"
            height="26"
            viewBox="0 0 24 24"
            fill="none"
            stroke="#C9A84C"
            stroke-width="1.75"
            stroke-linecap="round"
          >
            <path d="M12 20h9" />
            <path
              d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"
            />
          </svg>
        </div>
        <div class="hero-label">I-BigkasMo</div>
        <h1 class="hero-title">Report an Issue</h1>
        <p class="hero-sub">
          Help us improve Iriga City by reporting issues in your community.
        </p>
      </div>
      <div class="hero-fade" aria-hidden="true"></div>
    </section>

    <!-- ── BODY ──────────────────────────────────────── -->
    <div class="form-body">
      <div class="form-container">
        <!-- Welcome Modal -->
        <div
          v-if="showWelcomeModal"
          class="modal-overlay"
          @click.self="showWelcomeModal = false"
        >
          <div class="modal-card modal-card--welcome">
            <div class="modal-header modal-header--welcome">
              <div class="modal-icon-wrap modal-icon-wrap--info">
                <svg
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                >
                  <circle cx="12" cy="12" r="10" />
                  <line x1="12" y1="16" x2="12" y2="12" />
                  <line x1="12" y1="8" x2="12.01" y2="8" />
                </svg>
              </div>
              <div>
                <h3 class="modal-title">Welcome to I-BigkasMo</h3>
                <p class="modal-sub">
                  Important information regarding your reports.
                </p>
              </div>
            </div>
            <div class="modal-body">
              <div class="welcome-content">
                <div class="limit-info">
                  <div class="limit-icon">
                    <svg
                      width="20"
                      height="20"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                    >
                      <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    </svg>
                  </div>
                  <div class="limit-text">
                    <strong>Daily Submission Limit</strong>
                    <p>
                      To ensure system stability and prevent spam, each user is
                      limited to <strong>3 report submissions per day</strong>.
                    </p>
                  </div>
                </div>
                <div class="privacy-note">
                  <p>
                    Remember, all reports are <strong>100% anonymous</strong>.
                    We do not store your name, email, or any identifiable
                    personal data.
                  </p>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button
                type="button"
                class="btn-primary"
                @click="showWelcomeModal = false"
              >
                I Understand
              </button>
            </div>
          </div>
        </div>

        <!-- Summary Modal -->
        <div
          v-if="showSummaryModal"
          class="modal-overlay"
          @click.self="showSummaryModal = false"
        >
          <div class="modal-card">
            <div class="modal-header">
              <div class="modal-icon-wrap modal-icon-wrap--info">
                <svg
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                >
                  <circle cx="12" cy="12" r="10" />
                  <line x1="12" y1="16" x2="12" y2="12" />
                  <line x1="12" y1="8" x2="12.01" y2="8" />
                </svg>
              </div>
              <div>
                <h3 class="modal-title">Review Your Report</h3>
                <p class="modal-sub">
                  Please confirm the details before submitting.
                </p>
              </div>
            </div>
            <div class="modal-body">
              <div class="summary-grid">
                <div class="summary-item">
                  <div class="summary-label">Title</div>
                  <div class="summary-value">{{ summaryTitle }}</div>
                </div>
                <div class="summary-item">
                  <div class="summary-label">Category</div>
                  <div class="summary-value">{{ summaryCategoryName }}</div>
                </div>
                <div class="summary-item">
                  <div class="summary-label">Urgency</div>
                  <div class="summary-value">{{ form.urgency }}</div>
                </div>
                <div class="summary-item">
                  <div class="summary-label">Location</div>
                  <div class="summary-value">{{ summaryLocation }}</div>
                </div>
                <div class="summary-item summary-item--full">
                  <div class="summary-label">Description</div>
                  <div class="summary-value summary-value--pre">
                    {{ summaryDescription }}
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button
                type="button"
                class="btn-secondary"
                @click="showSummaryModal = false"
              >
                Edit
              </button>
              <button
                type="button"
                class="btn-primary"
                @click="confirmAndSubmit"
              >
                Confirm & Submit
              </button>
            </div>
          </div>
        </div>

        <!-- Duplicate Detection Modal -->
        <div
          v-if="showDuplicateModal"
          class="modal-overlay"
          @click.self="showDuplicateModal = false"
        >
          <div class="modal-card">
            <div class="modal-header">
              <div class="modal-icon-wrap">
                <svg
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                >
                  <path
                    d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"
                  />
                  <line x1="12" y1="9" x2="12" y2="13" />
                  <line x1="12" y1="17" x2="12.01" y2="17" />
                </svg>
              </div>
              <div>
                <h3 class="modal-title">Similar Reports Found</h3>
                <p class="modal-sub">
                  Others have reported a similar issue in this location. Would
                  you like to support their report instead of submitting a new
                  one?
                </p>
              </div>
            </div>
            <div class="modal-body">
              <div class="matches-list">
                <div
                  v-for="match in duplicateMatches"
                  :key="match.id"
                  class="match-item"
                >
                  <div class="match-meta">
                    <span
                      class="match-tag"
                      :class="`urgency--${match.urgency.toLowerCase()}`"
                      >{{ match.urgency }}</span
                    >
                    <span class="match-distance"
                      >{{ match.distance_m }}m away</span
                    >
                    <span class="match-date">{{
                      new Date(match.created_at).toLocaleDateString()
                    }}</span>
                  </div>
                  <div class="match-location">
                    <svg
                      width="12"
                      height="12"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2.5"
                      stroke-linecap="round"
                    >
                      <path
                        d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                      />
                      <circle cx="12" cy="10" r="3" />
                    </svg>
                    {{ match.location }}, {{ match.barangay }}
                  </div>
                  <p class="match-desc">{{ match.description_preview }}</p>
                  <div class="match-stats">
                    <span class="support-count">
                      <svg
                        width="12"
                        height="12"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                      >
                        <path
                          d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"
                        />
                      </svg>
                      {{ match.supports_count }} supporters
                    </span>
                    <button
                      type="button"
                      class="support-btn"
                      @click="handleSupportReport(match.id)"
                      :disabled="isSupporting === match.id"
                    >
                      <span
                        v-if="isSupporting === match.id"
                        class="spinner-sm"
                      ></span>
                      Support This Report
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button
                type="button"
                class="btn-secondary"
                @click="showDuplicateModal = false"
              >
                Cancel
              </button>
              <button
                type="button"
                class="btn-primary"
                @click="proceedWithSubmission"
              >
                Submit New Anyway
              </button>
            </div>
          </div>
        </div>

        <!-- Flash errors -->
        <div v-if="$page.props.flash.error" class="alert-error" role="alert">
          <svg
            width="14"
            height="14"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.5"
            stroke-linecap="round"
          >
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
          </svg>
          {{ $page.props.flash.error }}
        </div>
        <div v-if="form.errors.rate_limit" class="alert-error" role="alert">
          <svg
            width="14"
            height="14"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.5"
            stroke-linecap="round"
          >
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
          </svg>
          {{ form.errors.rate_limit }}
        </div>

        <!-- ── ANON NOTICE ─────────────────────────────── -->
        <div class="anon-notice">
          <div class="anon-icon">
            <svg
              width="14"
              height="14"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
              stroke-linecap="round"
            >
              <rect x="3" y="11" width="18" height="11" rx="2" />
              <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
          </div>
          <div class="anon-text">
            <strong>Your identity is 100% anonymous</strong>
            <span
              >We do not collect personal information like your name, email, or
              phone number.</span
            >
          </div>
        </div>

        <!-- Smart Reminder -->
        <div v-if="hasAnyInput" class="smart-reminder">
          <div class="smart-reminder-head">
            <div class="smart-reminder-title">Report Summary</div>
            <button
              type="button"
              class="smart-reminder-btn"
              @click="showSummaryModal = true"
            >
              Preview
            </button>
          </div>
          <div class="smart-reminder-grid">
            <div class="smart-reminder-item">
              <div class="smart-label">Title</div>
              <div class="smart-value">{{ summaryTitle }}</div>
            </div>
            <div class="smart-reminder-item">
              <div class="smart-label">Category</div>
              <div class="smart-value">{{ summaryCategoryName }}</div>
            </div>
            <div class="smart-reminder-item">
              <div class="smart-label">Urgency</div>
              <div class="smart-value">{{ form.urgency }}</div>
            </div>
            <div class="smart-reminder-item smart-reminder-item--full">
              <div class="smart-label">Location</div>
              <div class="smart-value">{{ summaryLocation }}</div>
            </div>
          </div>
          <div v-if="missingFields.length" class="smart-missing">
            Unfinished: {{ missingFields.join(", ") }}
          </div>
        </div>

        <!-- ── FORM ───────────────────────────────────── -->
        <form
          @submit.prevent="handlePreSubmit"
          novalidate
          class="form-sections"
        >
          <!-- ── SECTION 01: Issue Details ─────────────── -->
          <div class="form-section">
            <div class="section-head-card">
              <div class="form-section-head">
                <div class="form-section-num">01</div>
                <div>
                  <div class="form-section-title">Issue Details</div>
                  <div class="form-section-sub">
                    Select the category and urgency level of your concern.
                  </div>
                </div>
              </div>
            </div>

            <div class="fields-outer">
              <div class="field-row">
                <!-- Category -->
                <div class="field field--grow">
                  <label class="field-label" for="category"
                    >Issue Category <span class="required">*</span></label
                  >
                  <div class="select-wrap">
                    <select
                      id="category"
                      v-model="form.category_id"
                      class="field-select"
                      required
                    >
                      <option value="">Select a category</option>
                      <option
                        v-for="cat in categories"
                        :key="cat.id"
                        :value="cat.id"
                      >
                        {{ cat.name }}
                      </option>
                    </select>
                    <span class="select-chevron">
                      <svg
                        width="14"
                        height="14"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                      >
                        <polyline points="6 9 12 15 18 9" />
                      </svg>
                    </span>
                  </div>
                  <div v-if="form.errors.category_id" class="field-error">
                    {{ form.errors.category_id }}
                  </div>
                </div>

                <!-- Urgency -->
                <div class="field field--grow">
                  <label class="field-label"
                    >Urgency Level <span class="required">*</span></label
                  >
                  <div class="urgency-group">
                    <label
                      v-for="u in urgencyLevels"
                      :key="u.value"
                      class="urgency-opt"
                      :class="[
                        `urgency-opt--${u.value.toLowerCase()}`,
                        { 'urgency-opt--active': form.urgency === u.value },
                      ]"
                    >
                      <input
                        type="radio"
                        v-model="form.urgency"
                        :value="u.value"
                        class="sr-only"
                      />
                      <span class="urgency-dot"></span>
                      {{ u.label }}
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="section-gap" aria-hidden="true"></div>

          <!-- ── SECTION 02: Location ───────────────────── -->
          <div class="form-section">
            <div class="section-head-card">
              <div class="form-section-head">
                <div class="form-section-num">02</div>
                <div>
                  <div class="form-section-title">Location Information</div>
                  <div class="form-section-sub">
                    Help us pinpoint exactly where the issue occurred.
                  </div>
                </div>
              </div>
            </div>

            <div class="fields-outer">
              <div class="field-row">
                <!-- Barangay -->
                <div class="field field--grow">
                  <label class="field-label" for="barangay"
                    >Barangay <span class="required">*</span></label
                  >
                  <div class="select-wrap">
                    <select
                      id="barangay"
                      v-model="form.barangay"
                      class="field-select"
                      required
                    >
                      <option value="">Select your barangay</option>
                      <option
                        v-for="brgy in barangays"
                        :key="brgy"
                        :value="brgy"
                      >
                        {{ brgy }}
                      </option>
                    </select>
                    <span class="select-chevron">
                      <svg
                        width="14"
                        height="14"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                      >
                        <polyline points="6 9 12 15 18 9" />
                      </svg>
                    </span>
                  </div>
                  <div v-if="form.errors.barangay" class="field-error">
                    {{ form.errors.barangay }}
                  </div>
                </div>

                <!-- Street -->
                <div class="field field--grow">
                  <label class="field-label" for="location"
                    >Street / Location <span class="required">*</span></label
                  >
                  <div class="input-wrap">
                    <span class="input-pfx">
                      <svg
                        width="13"
                        height="13"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                      >
                        <path
                          d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                        />
                        <circle cx="12" cy="10" r="3" />
                      </svg>
                    </span>
                    <input
                      id="location"
                      type="text"
                      v-model="form.location"
                      class="field-input"
                      placeholder="e.g., Rizal Street, near City Hall"
                      required
                    />
                  </div>
                  <div v-if="form.errors.location" class="field-error">
                    {{ form.errors.location }}
                  </div>

                  <!-- Geolocation Status -->
                  <div class="location-status">
                    <div
                      v-if="isFetchingLocation"
                      class="loc-msg loc-msg--loading"
                    >
                      <span class="loc-spinner"></span>
                      Detecting your precise coordinates...
                    </div>
                    <div
                      v-else-if="form.latitude && form.longitude"
                      class="loc-msg loc-msg--success"
                    >
                      <svg
                        width="12"
                        height="12"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                      >
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                      </svg>
                      Precise location captured: {{ form.latitude.toFixed(6) }},
                      {{ form.longitude.toFixed(6) }}
                    </div>
                    <div
                      v-else-if="locationError"
                      class="loc-msg loc-msg--error"
                    >
                      <svg
                        width="12"
                        height="12"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                      >
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                      </svg>
                      {{ locationError }}
                      <button
                        type="button"
                        @click="getLocation"
                        class="loc-retry"
                      >
                        Retry
                      </button>
                    </div>
                    <div v-else class="loc-msg loc-msg--hint">
                      <svg
                        width="12"
                        height="12"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                      >
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="16" x2="12" y2="12" />
                        <line x1="12" y1="8" x2="12.01" y2="8" />
                      </svg>
                      Coordinates not yet recorded.
                      <button
                        type="button"
                        @click="getLocation"
                        class="loc-retry"
                      >
                        Capture Location
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Landmark -->
              <div class="field" style="margin-top: 1.25rem">
                <label class="field-label" for="landmark"
                  >Landmark <span class="optional">(Optional)</span></label
                >
                <div class="input-wrap">
                  <span class="input-pfx">
                    <svg
                      width="13"
                      height="13"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                    >
                      <path
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 0 0 1 1h3m10-11l2 2m-2-2v10a1 1 0 0 1-1 1h-3m-6 0a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1m-6 0h6"
                      />
                    </svg>
                  </span>
                  <input
                    id="landmark"
                    type="text"
                    v-model="form.landmark"
                    class="field-input"
                    placeholder="e.g., Near Jollibee, beside the church"
                  />
                </div>
              </div>
            </div>
          </div>

          <div class="section-gap" aria-hidden="true"></div>

          <!-- ── SECTION 03: Description ────────────────── -->
          <div class="form-section">
            <div class="section-head-card">
              <div class="form-section-head">
                <div class="form-section-num">03</div>
                <div>
                  <div class="form-section-title">Issue Description</div>
                  <div class="form-section-sub">
                    Provide as much detail as possible to help our team respond
                    effectively.
                  </div>
                </div>
              </div>
            </div>

            <div class="fields-outer">
              <div class="field">
                <label class="field-label" for="description"
                  >Description <span class="required">*</span></label
                >
                <textarea
                  id="description"
                  v-model="form.description"
                  class="field-textarea"
                  rows="5"
                  placeholder="Describe the issue in detail. What happened? When did you notice it? Who is affected?"
                  required
                ></textarea>
                <div class="field-hint">
                  Be specific — detailed reports are resolved faster.
                </div>
                <div v-if="emotionFeedback" class="emotion-feedback">
                  {{ emotionFeedback }}
                </div>
                <div v-if="form.errors.description" class="field-error">
                  {{ form.errors.description }}
                </div>
              </div>
            </div>
          </div>

          <div class="section-gap" aria-hidden="true"></div>

          <!-- ── SECTION 04: Evidence ───────────────────── -->
          <div class="form-section">
            <div class="section-head-card">
              <div class="form-section-head">
                <div class="form-section-num">04</div>
                <div>
                  <div class="form-section-title">
                    Evidence <span class="optional">(Optional)</span>
                  </div>
                  <div class="form-section-sub">
                    Photos or videos help city staff assess the issue more
                    accurately.
                  </div>
                </div>
              </div>
            </div>

            <div class="fields-outer">
              <div
                class="dropzone"
                @click="$refs.fileInput.click()"
                role="button"
                tabindex="0"
                @keydown.enter="$refs.fileInput.click()"
              >
                <input
                  ref="fileInput"
                  type="file"
                  multiple
                  accept="image/*,video/*,.pdf"
                  @change="handleFileChange"
                  class="sr-only"
                />
                <div class="dropzone-icon">
                  <svg
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.75"
                    stroke-linecap="round"
                  >
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="17 8 12 3 7 8" />
                    <line x1="12" y1="3" x2="12" y2="15" />
                  </svg>
                </div>
                <div class="dropzone-text">
                  <span class="dropzone-primary">Click to upload</span> or drag
                  and drop
                </div>
                <div class="dropzone-hint">
                  JPG, PNG, GIF, MP4, PDF — max 50 MB each
                </div>
              </div>

              <div v-if="selectedFiles.length > 0" class="file-list">
                <div
                  v-for="(file, idx) in selectedFiles"
                  :key="idx"
                  class="file-chip"
                >
                  <svg
                    width="12"
                    height="12"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                  >
                    <path
                      d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"
                    />
                    <polyline points="13 2 13 9 20 9" />
                  </svg>
                  <span class="file-name">{{ file.name }}</span>
                  <button
                    type="button"
                    class="file-remove"
                    @click.stop="removeFile(idx)"
                    aria-label="Remove file"
                  >
                    <svg
                      width="11"
                      height="11"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="3"
                      stroke-linecap="round"
                    >
                      <line x1="18" y1="6" x2="6" y2="18" />
                      <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                  </button>
                </div>
              </div>
              <div v-if="form.errors.evidence" class="field-error">
                {{ form.errors.evidence }}
              </div>
            </div>
          </div>

          <div class="section-gap" aria-hidden="true"></div>

          <!-- ── SECTION 05: Security ───────────────────── -->
          <div class="form-section">
            <div class="section-head-card">
              <div class="form-section-head">
                <div class="form-section-num">05</div>
                <div>
                  <div class="form-section-title">Security Verification</div>
                  <div class="form-section-sub">
                    Complete the CAPTCHA below to confirm you're human.
                  </div>
                </div>
              </div>
            </div>

            <div class="fields-outer">
              <div class="captcha-row">
                <div class="captcha-box">
                  <img
                    :src="captchaSrc"
                    alt="CAPTCHA image"
                    class="captcha-img"
                  />
                  <button
                    type="button"
                    class="captcha-refresh"
                    @click="refreshCaptcha"
                    title="Refresh CAPTCHA"
                  >
                    <svg
                      width="14"
                      height="14"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2.5"
                      stroke-linecap="round"
                    >
                      <polyline points="23 4 23 10 17 10" />
                      <polyline points="1 20 1 14 7 14" />
                      <path
                        d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"
                      />
                    </svg>
                  </button>
                </div>
                <div class="field field--grow">
                  <label class="field-label" for="captcha"
                    >Enter the code shown <span class="required">*</span></label
                  >
                  <div class="input-wrap">
                    <span class="input-pfx">
                      <svg
                        width="13"
                        height="13"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                      >
                        <rect x="3" y="11" width="18" height="11" rx="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                      </svg>
                    </span>
                    <input
                      id="captcha"
                      type="text"
                      v-model="form.captcha"
                      class="field-input field-input--code"
                      placeholder="e.g., A4F2BX"
                      required
                      maxlength="6"
                    />
                  </div>
                  <div v-if="form.errors.captcha" class="field-error">
                    {{ form.errors.captcha }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- ── SUBMIT ──────────────────────────────────── -->
          <div class="submit-section">
            <button
              type="submit"
              class="submit-btn"
              :disabled="form.processing || isChecking"
            >
              <span v-if="form.processing" class="submit-inner">
                <span class="spinner"></span>Submitting report…
              </span>
              <span v-else-if="isChecking" class="submit-inner">
                <span class="spinner"></span>Checking for duplicates…
              </span>
              <span v-else class="submit-inner">
                <svg
                  width="15"
                  height="15"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.5"
                  stroke-linecap="round"
                >
                  <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" />
                </svg>
                Submit Report
              </span>
            </button>
            <p class="submit-hint">
              <svg
                width="13"
                height="13"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2.5"
                stroke-linecap="round"
              >
                <rect x="3" y="11" width="18" height="11" rx="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
              </svg>
              Fully anonymous — no personal data is stored or shared.
            </p>
          </div>
        </form>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import { useForm, router } from "@inertiajs/vue3";
import { ref, onMounted, onUnmounted, computed } from "vue";
import axios from "axios";

const props = defineProps({
  categories: Array,
  barangays: Array,
});

const urgencyLevels = [
  { value: "Low", label: "Low" },
  { value: "Medium", label: "Medium" },
  { value: "High", label: "High" },
  { value: "Emergency", label: "Emergency" },
];

const form = useForm({
  category_id: "",
  urgency: "Medium",
  barangay: "",
  location: "",
  landmark: "",
  latitude: null,
  longitude: null,
  description: "",
  captcha: "",
  evidence: [],
});

const selectedFiles = ref([]);
const captchaSrc = ref("");
const isFetchingLocation = ref(false);
const locationError = ref("");
const showWelcomeModal = ref(false);
const showDuplicateModal = ref(false);
const duplicateMatches = ref([]);
const isSupporting = ref(null);
const isChecking = ref(false);
const skipDuplicateCheck = ref(false);
const showSummaryModal = ref(false);
const hasConfirmedSummary = ref(false);
const hasSubmitted = ref(false);

const summaryCategoryName = computed(() => {
  const found = props.categories?.find(
    (c) => String(c.id) === String(form.category_id),
  );
  return found?.name || "—";
});

const summaryTitle = computed(() => {
  const desc = (form.description || "").trim();
  if (desc.length >= 6) {
    const firstLine = desc.split("\n")[0].trim();
    return firstLine.length > 48 ? `${firstLine.slice(0, 48)}…` : firstLine;
  }
  const category =
    summaryCategoryName.value !== "—" ? summaryCategoryName.value : "Issue";
  const place = form.barangay ? `Brgy ${form.barangay}` : "Unknown location";
  return `${category} - ${place}`;
});

const summaryLocation = computed(() => {
  const parts = [];
  if (form.barangay) parts.push(`Brgy ${form.barangay}`);
  if (form.location) parts.push(form.location);
  return parts.length ? parts.join(" • ") : "—";
});

const summaryDescription = computed(() => {
  const desc = (form.description || "").trim();
  return desc.length
    ? desc.length > 600
      ? `${desc.slice(0, 600)}…`
      : desc
    : "—";
});

const missingFields = computed(() => {
  const missing = [];
  if (!form.category_id) missing.push("Category");
  if (!form.barangay) missing.push("Barangay");
  if (!form.location) missing.push("Location");
  if (!form.description || form.description.trim().length < 5)
    missing.push("Description");
  if (!form.captcha) missing.push("CAPTCHA");
  if (!form.latitude || !form.longitude) missing.push("Coordinates");
  return missing;
});

const hasAnyInput = computed(() => {
  return (
    !!form.category_id ||
    !!form.barangay ||
    !!form.location ||
    !!form.landmark ||
    !!form.description ||
    selectedFiles.value.length > 0
  );
});

const emotionFeedback = computed(() => {
  const text = (form.description || "").trim();
  if (text.length < 12) return "";
  const lower = text.toLowerCase();
  const angryWords = [
    "angry",
    "furious",
    "pissed",
    "annoyed",
    "wtf",
    "hate",
    "unacceptable",
    "disgusting",
    "stupid",
    "corrupt",
    "corruption",
    "immediately",
    "now",
  ];
  const hasAngryKeyword = angryWords.some((w) => lower.includes(w));
  const exclamations = (text.match(/!/g) || []).length;
  const allCapsWords = (text.match(/\b[A-Z]{4,}\b/g) || []).length;
  if (hasAngryKeyword || exclamations >= 3 || allCapsWords >= 2) {
    return "We understand this is urgent. Your report will be prioritized and reviewed as quickly as possible.";
  }
  return "";
});

const handleBeforeUnload = (e) => {
  if (hasAnyInput.value && !form.processing && !hasSubmitted.value) {
    e.preventDefault();
    e.returnValue = "";
  }
};

const refreshCaptcha = () => {
  captchaSrc.value = `/captcha?${Date.now()}`;
  form.captcha = "";
};

const getLocation = () => {
  if (!navigator.geolocation) {
    locationError.value = "Geolocation is not supported by your browser";
    return;
  }
  isFetchingLocation.value = true;
  locationError.value = "";
  navigator.geolocation.getCurrentPosition(
    (position) => {
      form.latitude = position.coords.latitude;
      form.longitude = position.coords.longitude;
      isFetchingLocation.value = false;
    },
    (error) => {
      isFetchingLocation.value = false;
      switch (error.code) {
        case error.PERMISSION_DENIED:
          locationError.value = "User denied the request for Geolocation.";
          break;
        case error.POSITION_UNAVAILABLE:
          locationError.value = "Location information is unavailable.";
          break;
        case error.TIMEOUT:
          locationError.value = "The request to get user location timed out.";
          break;
        case error.UNKNOWN_ERROR:
          locationError.value = "An unknown error occurred.";
          break;
      }
    },
    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 },
  );
};

onMounted(() => {
  refreshCaptcha();
  getLocation();
  const lastSeen = localStorage.getItem("welcome_modal_seen");
  const today = new Date().toISOString().split("T")[0];
  if (lastSeen !== today) {
    showWelcomeModal.value = true;
    localStorage.setItem("welcome_modal_seen", today);
  }
  window.addEventListener("beforeunload", handleBeforeUnload);
});

onUnmounted(() => {
  window.removeEventListener("beforeunload", handleBeforeUnload);
});

const handleFileChange = (e) => {
  const files = Array.from(e.target.files);
  selectedFiles.value = [...selectedFiles.value, ...files];
  form.evidence = selectedFiles.value;
};

const removeFile = (idx) => {
  selectedFiles.value.splice(idx, 1);
  form.evidence = selectedFiles.value;
};

const checkDuplicates = async () => {
  if (
    !form.latitude ||
    !form.longitude ||
    !form.category_id ||
    form.description.length < 20
  )
    return false;
  isChecking.value = true;
  try {
    const response = await axios.post("/api/reports/duplicates", {
      category_id: form.category_id,
      latitude: form.latitude,
      longitude: form.longitude,
      description: form.description,
    });
    if (response.data.success && response.data.data.matches.length > 0) {
      duplicateMatches.value = response.data.data.matches;
      showDuplicateModal.value = true;
      return true;
    }
  } catch (error) {
    console.error("Duplicate check failed:", error);
  } finally {
    isChecking.value = false;
  }
  return false;
};

const handleSupportReport = async (reportId) => {
  isSupporting.value = reportId;
  try {
    const response = await axios.post(`/api/reports/${reportId}/support`);
    if (response.data.success) {
      const match = duplicateMatches.value.find((m) => m.id === reportId);
      showDuplicateModal.value = false;
      router.visit(
        `/report/success?code=${match.tracking_code}&supported=true`,
      );
    }
  } catch (error) {
    console.error("Support failed:", error);
  } finally {
    isSupporting.value = null;
  }
};

const proceedWithSubmission = () => {
  skipDuplicateCheck.value = true;
  showDuplicateModal.value = false;
  submit();
};

const confirmAndSubmit = () => {
  hasConfirmedSummary.value = true;
  showSummaryModal.value = false;
  submit();
};

const handlePreSubmit = () => {
  if (!hasConfirmedSummary.value) {
    showSummaryModal.value = true;
    return;
  }
  submit();
};

const submit = async () => {
  if (!skipDuplicateCheck.value) {
    const hasDuplicates = await checkDuplicates();
    if (hasDuplicates) return;
  }
  form.post(route("report.store"), {
    onSuccess: () => {
      hasSubmitted.value = true;
      form.reset();
      selectedFiles.value = [];
      skipDuplicateCheck.value = false;
      hasConfirmedSummary.value = false;
    },
    onError: () => refreshCaptcha(),
  });
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap");

/* ── Tokens ──────────────────────────────────────────── */
.page-hero,
.form-body {
  --navy: #0b2545;
  --navy-deep: #060f1e;
  --navy-mid: #0f3060;
  --gold: #c9a84c;
  --gold-light: #e8c97a;
  --gold-dim: rgba(201, 168, 76, 0.1);
  --gold-border: rgba(201, 168, 76, 0.28);
  --paper: #f9f8f5;
  --white: #ffffff;
  --ink: #16213e;
  --ink-2: #4a5568;
  --ink-3: #8a93a8;
  --border: #e5e7eb;
  --red: #b91c1c;
  --red-bg: #fef2f2;
  --red-border: #fed7d7;
  --r-sm: 4px;
  --r-md: 8px;
  --r-lg: 14px;
  --r-xl: 20px;
}

*,
*::before,
*::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}
.sr-only {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border: 0;
}

/* ── HERO ────────────────────────────────────────────── */
.page-hero {
  position: relative;
  background: var(--navy-deep);
  overflow: hidden;
  font-family: "DM Sans", sans-serif;
}
.hero-grid {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(255, 255, 255, 0.016) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.016) 1px, transparent 1px);
  background-size: 44px 44px;
  pointer-events: none;
}
.hero-glow {
  position: absolute;
  top: -140px;
  left: 50%;
  transform: translateX(-50%);
  width: 600px;
  height: 380px;
  border-radius: 50%;
  background: radial-gradient(
    ellipse,
    rgba(26, 78, 170, 0.22) 0%,
    transparent 70%
  );
  pointer-events: none;
}
.hero-inner {
  position: relative;
  z-index: 2;
  max-width: 680px;
  margin: 0 auto;
  padding: 3.25rem 2rem 3.75rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}
.hero-icon {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  background: rgba(201, 168, 76, 0.08);
  border: 1.5px solid rgba(201, 168, 76, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.25rem;
}
.hero-label {
  font-size: 0.6875rem;
  font-weight: 600;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 0.875rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
.hero-label::before,
.hero-label::after {
  content: "";
  display: inline-block;
  width: 18px;
  height: 1.5px;
  background: var(--gold);
}
.hero-title {
  font-family: "Playfair Display", serif;
  font-size: clamp(2rem, 4.5vw, 3rem);
  font-weight: 800;
  color: #fff;
  letter-spacing: -0.02em;
  line-height: 1.12;
  margin-bottom: 0.875rem;
}
.hero-sub {
  font-size: 0.9375rem;
  font-weight: 300;
  color: rgba(255, 255, 255, 0.48);
  line-height: 1.8;
  margin-bottom: 1.5rem;
}
.hero-fade {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 80px;
  background: linear-gradient(to bottom, transparent, var(--paper));
  pointer-events: none;
}

/* ── BODY ────────────────────────────────────────────── */
.form-body {
  background: var(--paper);
  padding: 2.75rem 1.75rem 5rem;
  font-family: "DM Sans", sans-serif;
}
.form-container {
  max-width: 720px;
  margin: 0 auto;
}

/* Alert */
.alert-error {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  background: var(--red-bg);
  border: 1px solid var(--red-border);
  border-left: 3px solid var(--red);
  border-radius: var(--r-md);
  padding: 0.75rem 1rem;
  font-size: 0.8125rem;
  font-weight: 500;
  color: var(--red);
  margin-bottom: 1.25rem;
  animation: slideIn 0.25s ease-out;
}
@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(-6px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Anon notice */
.anon-notice {
  display: flex;
  align-items: flex-start;
  gap: 0.625rem;
  background: var(--gold-dim);
  border: 1px solid var(--gold-border);
  border-radius: var(--r-md);
  padding: 0.75rem 1rem;
  font-size: 0.8125rem;
  font-weight: 500;
  color: var(--navy);
  margin-bottom: 2rem;
}
.anon-icon {
  width: 28px;
  height: 28px;
  flex-shrink: 0;
  border-radius: 50%;
  background: rgba(201, 168, 76, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--gold);
}
.anon-text {
  display: flex;
  flex-direction: column;
  gap: 0.15rem;
  line-height: 1.35;
}
.anon-text strong {
  font-weight: 800;
  color: var(--navy);
}
.anon-text span {
  font-size: 0.75rem;
  color: var(--ink-2);
}

/* ── FORM SECTIONS (replaces form-card) ──────────────── */
.form-sections {
  display: flex;
  flex-direction: column;
}

.form-section {
  display: flex;
  flex-direction: column;
}

/* Section header — compact white card chip */
.section-head-card {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  padding: 1.125rem 1.375rem;
  margin-bottom: 1.375rem;
}

.form-section-head {
  display: flex;
  align-items: flex-start;
  gap: 1rem;
}
.form-section-num {
  font-family: "Playfair Display", serif;
  font-size: 1.125rem;
  font-weight: 800;
  color: var(--gold);
  letter-spacing: -0.02em;
  line-height: 1;
  flex-shrink: 0;
  padding-top: 0.075rem;
  min-width: 2rem;
}
.form-section-title {
  font-family: "Playfair Display", serif;
  font-size: 0.9375rem;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 0.2rem;
}
.form-section-sub {
  font-size: 0.8rem;
  color: var(--ink-3);
  line-height: 1.6;
}

/* Fields — sit directly on paper background */
.fields-outer {
  padding: 0 0.125rem;
}

/* Gap between sections */
.section-gap {
  height: 2.5rem;
}

/* Field layout */
.field-row {
  display: flex;
  gap: 1.25rem;
  flex-wrap: wrap;
}
.field {
  display: flex;
  flex-direction: column;
  gap: 0.45rem;
}
.field--grow {
  flex: 1;
  min-width: 200px;
}
.field-label {
  font-size: 0.725rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--ink-2);
}
.required {
  color: var(--gold);
}
.optional {
  font-size: 0.675rem;
  font-weight: 400;
  color: var(--ink-3);
  text-transform: none;
  letter-spacing: 0;
}

/* Input shell */
.input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}
.input-pfx {
  position: absolute;
  left: 0.9rem;
  color: var(--ink-3);
  display: flex;
  align-items: center;
  pointer-events: none;
  transition: color 0.2s;
}
.input-wrap:focus-within .input-pfx {
  color: var(--navy);
}

.field-input {
  width: 100%;
  height: 46px;
  background: var(--white);
  border: 1.5px solid var(--border);
  border-radius: var(--r-md);
  outline: none;
  padding: 0 1rem 0 2.625rem;
  font-family: "DM Sans", sans-serif;
  font-size: 0.875rem;
  font-weight: 400;
  color: var(--ink);
  transition:
    border-color 0.2s,
    box-shadow 0.2s;
}
.field-input::placeholder {
  color: #bec3ce;
  font-weight: 300;
}
.field-input:hover {
  border-color: #cbd0da;
}
.field-input:focus {
  border-color: var(--navy);
  box-shadow: 0 0 0 3px rgba(11, 37, 69, 0.07);
}
.field-input--code {
  text-transform: uppercase;
  letter-spacing: 0.18em;
  font-weight: 600;
  font-size: 0.9rem;
}

/* Select */
.select-wrap {
  position: relative;
}
.field-select {
  width: 100%;
  height: 46px;
  background: var(--white);
  border: 1.5px solid var(--border);
  border-radius: var(--r-md);
  outline: none;
  padding: 0 2.5rem 0 0.9rem;
  font-family: "DM Sans", sans-serif;
  font-size: 0.875rem;
  color: var(--ink);
  appearance: none;
  -webkit-appearance: none;
  cursor: pointer;
  transition:
    border-color 0.2s,
    box-shadow 0.2s;
}
.field-select:focus {
  border-color: var(--navy);
  box-shadow: 0 0 0 3px rgba(11, 37, 69, 0.07);
}
.select-chevron {
  position: absolute;
  right: 0.875rem;
  top: 50%;
  transform: translateY(-50%);
  color: var(--ink-3);
  pointer-events: none;
  display: flex;
  align-items: center;
}

/* Textarea */
.field-textarea {
  width: 100%;
  min-height: 130px;
  background: var(--white);
  border: 1.5px solid var(--border);
  border-radius: var(--r-md);
  outline: none;
  padding: 0.875rem 1rem;
  font-family: "DM Sans", sans-serif;
  font-size: 0.875rem;
  color: var(--ink);
  line-height: 1.7;
  resize: vertical;
  transition:
    border-color 0.2s,
    box-shadow 0.2s;
}
.field-textarea::placeholder {
  color: #bec3ce;
  font-weight: 300;
}
.field-textarea:focus {
  border-color: var(--navy);
  box-shadow: 0 0 0 3px rgba(11, 37, 69, 0.07);
}
.field-hint {
  font-size: 0.775rem;
  color: var(--ink-3);
  line-height: 1.55;
}
.field-error {
  font-size: 0.775rem;
  color: var(--red);
  font-weight: 500;
}

/* Geolocation */
.location-status {
  margin-top: 0.35rem;
}
.loc-msg {
  display: flex;
  align-items: center;
  gap: 0.45rem;
  font-size: 0.725rem;
  font-weight: 500;
}
.loc-msg--loading {
  color: var(--ink-3);
}
.loc-msg--success {
  color: #16a34a;
}
.loc-msg--error {
  color: var(--red);
}
.loc-msg--hint {
  color: var(--ink-3);
}
.loc-spinner {
  width: 10px;
  height: 10px;
  border: 1.5px solid rgba(0, 0, 0, 0.1);
  border-top-color: var(--ink-3);
  border-radius: 50%;
  animation: spin 0.65s linear infinite;
}
.loc-retry {
  background: none;
  border: none;
  padding: 0;
  margin-left: 0.25rem;
  font-size: 0.725rem;
  font-weight: 700;
  color: var(--gold);
  text-decoration: underline;
  cursor: pointer;
}
.loc-retry:hover {
  color: var(--gold-light);
}

/* Urgency */
.urgency-group {
  display: flex;
  gap: 0.625rem;
  flex-wrap: wrap;
}
.urgency-opt {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.8rem;
  font-weight: 600;
  cursor: pointer;
  padding: 0.5rem 0.875rem;
  border-radius: var(--r-md);
  border: 1.5px solid var(--border);
  background: var(--white);
  color: var(--ink-3);
  transition: all 0.15s;
  user-select: none;
}
.urgency-opt .urgency-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: currentColor;
  flex-shrink: 0;
  opacity: 0.4;
}
.urgency-opt--active {
  border-color: transparent;
  color: var(--white);
}
.urgency-opt--active .urgency-dot {
  opacity: 1;
}
.urgency-opt--low.urgency-opt--active {
  background: #16a34a;
  border-color: #16a34a;
}
.urgency-opt--medium.urgency-opt--active {
  background: #1d4ed8;
  border-color: #1d4ed8;
}
.urgency-opt--high.urgency-opt--active {
  background: #b45309;
  border-color: #b45309;
}
.urgency-opt--emergency.urgency-opt--active {
  background: #b91c1c;
  border-color: #b91c1c;
}
.urgency-opt--low:hover {
  border-color: #16a34a;
  color: #16a34a;
}
.urgency-opt--medium:hover {
  border-color: #1d4ed8;
  color: #1d4ed8;
}
.urgency-opt--high:hover {
  border-color: #b45309;
  color: #b45309;
}
.urgency-opt--emergency:hover {
  border-color: #b91c1c;
  color: #b91c1c;
}

/* Dropzone */
.dropzone {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  padding: 2.25rem 1.5rem;
  background: var(--white);
  border: 1.5px dashed var(--border);
  border-radius: var(--r-lg);
  cursor: pointer;
  text-align: center;
  transition:
    border-color 0.2s,
    background 0.2s;
}
.dropzone:hover {
  border-color: var(--gold);
  background: rgba(201, 168, 76, 0.03);
}
.dropzone-icon {
  width: 48px;
  height: 48px;
  border-radius: var(--r-md);
  background: var(--gold-dim);
  color: var(--gold);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 0.375rem;
}
.dropzone-text {
  font-size: 0.875rem;
  color: var(--ink-2);
}
.dropzone-primary {
  font-weight: 600;
  color: var(--navy);
}
.dropzone-hint {
  font-size: 0.775rem;
  color: var(--ink-3);
}

/* File list */
.file-list {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  margin-top: 0.875rem;
}
.file-chip {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--r-md);
  padding: 0.35rem 0.75rem;
  font-size: 0.775rem;
  color: var(--ink-2);
}
.file-name {
  max-width: 180px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.file-remove {
  background: none;
  border: none;
  cursor: pointer;
  color: var(--ink-3);
  display: flex;
  align-items: center;
  padding: 2px;
  border-radius: 3px;
  transition:
    color 0.15s,
    background 0.15s;
}
.file-remove:hover {
  color: var(--red);
  background: rgba(185, 28, 28, 0.08);
}

/* CAPTCHA */
.captcha-row {
  display: flex;
  gap: 1.25rem;
  align-items: flex-end;
  flex-wrap: wrap;
}
.captcha-box {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex-shrink: 0;
  background: var(--white);
  border: 1.5px solid var(--border);
  border-radius: var(--r-md);
  padding: 0.625rem 0.875rem;
}
.captcha-img {
  display: block;
  max-width: 160px;
  height: auto;
  border-radius: 4px;
}
.captcha-refresh {
  background: none;
  border: 1.5px solid var(--border);
  border-radius: var(--r-md);
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--ink-3);
  cursor: pointer;
  flex-shrink: 0;
  transition:
    color 0.15s,
    border-color 0.15s;
}
.captcha-refresh:hover {
  color: var(--navy);
  border-color: var(--navy);
}

/* Submit */
.submit-section {
  margin-top: 2.5rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.875rem;
}
.submit-btn {
  width: 100%;
  height: 52px;
  background: var(--navy);
  color: #fff;
  font-family: "DM Sans", sans-serif;
  font-size: 0.9375rem;
  font-weight: 600;
  letter-spacing: 0.04em;
  border: none;
  border-radius: var(--r-lg);
  cursor: pointer;
  transition:
    background 0.2s,
    box-shadow 0.2s,
    transform 0.15s;
  position: relative;
  overflow: hidden;
}
.submit-btn::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(
    135deg,
    rgba(201, 168, 76, 0.15) 0%,
    transparent 60%
  );
  opacity: 0;
  transition: opacity 0.3s;
}
.submit-btn:hover:not(:disabled) {
  background: var(--navy-mid);
  box-shadow: 0 8px 22px rgba(11, 37, 69, 0.22);
  transform: translateY(-1px);
}
.submit-btn:hover:not(:disabled)::after {
  opacity: 1;
}
.submit-btn:active:not(:disabled) {
  transform: translateY(0);
}
.submit-btn:disabled {
  opacity: 0.55;
  cursor: not-allowed;
}
.submit-inner {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  position: relative;
  z-index: 1;
}
.submit-hint {
  display: flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.775rem;
  color: var(--ink-3);
}

/* Spinner */
.spinner {
  width: 16px;
  height: 16px;
  border: 2px solid rgba(255, 255, 255, 0.25);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.65s linear infinite;
  flex-shrink: 0;
}
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

/* ── MODALS ──────────────────────────────────────────── */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(11, 37, 69, 0.7);
  backdrop-filter: blur(4px);
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1.5rem;
  animation: fadeIn 0.25s ease-out;
}
.modal-card {
  background: var(--white);
  width: 100%;
  max-width: 600px;
  border-radius: var(--r-xl);
  overflow: hidden;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  animation: modalSlideUp 0.3s ease-out;
}
.modal-card--welcome {
  max-width: 500px;
}
.modal-header {
  padding: 1.5rem 1.75rem;
  background: var(--paper);
  border-bottom: 1px solid var(--border);
  display: flex;
  gap: 1.25rem;
  align-items: center;
}
.modal-icon-wrap {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: #fef2f2;
  color: #ef4444;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.modal-icon-wrap--info {
  background: #eff6ff;
  color: #3b82f6;
}
.modal-title {
  font-family: "Playfair Display", serif;
  font-size: 1.125rem;
  font-weight: 800;
  color: var(--ink);
  margin-bottom: 0.25rem;
}
.modal-sub {
  font-size: 0.8125rem;
  color: var(--ink-2);
  line-height: 1.5;
}
.modal-body {
  padding: 1.5rem 1.75rem;
  max-height: 400px;
  overflow-y: auto;
}
.modal-footer {
  padding: 1.25rem 1.75rem;
  background: var(--paper);
  border-top: 1px solid var(--border);
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
}
.btn-secondary {
  background: none;
  border: 1.5px solid var(--border);
  padding: 0.625rem 1.25rem;
  border-radius: var(--r-md);
  font-size: 0.8125rem;
  font-weight: 600;
  color: var(--ink-2);
  cursor: pointer;
}
.btn-primary {
  background: var(--gold);
  color: #fff;
  border: none;
  padding: 0.625rem 1.25rem;
  border-radius: var(--r-md);
  font-size: 0.8125rem;
  font-weight: 600;
  cursor: pointer;
}

/* Matches */
.matches-list {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}
.match-item {
  padding: 1rem;
  background: var(--paper);
  border: 1px solid var(--border);
  border-radius: var(--r-md);
}
.match-meta {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 0.75rem;
}
.match-tag {
  font-size: 0.625rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  padding: 0.15rem 0.5rem;
  border-radius: 99px;
  color: #fff;
}
.urgency--low {
  background: #16a34a;
}
.urgency--medium {
  background: #1d4ed8;
}
.urgency--high {
  background: #b45309;
}
.urgency--emergency {
  background: #b91c1c;
}
.match-distance {
  font-size: 0.75rem;
  font-weight: 600;
  color: var(--gold);
}
.match-date {
  font-size: 0.75rem;
  color: var(--ink-3);
  margin-left: auto;
}
.match-location {
  display: flex;
  align-items: center;
  gap: 0.35rem;
  font-size: 0.8125rem;
  font-weight: 600;
  color: var(--ink);
  margin-bottom: 0.5rem;
}
.match-desc {
  font-size: 0.8125rem;
  color: var(--ink-2);
  line-height: 1.5;
  margin-bottom: 1rem;
}
.match-stats {
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.support-count {
  display: flex;
  align-items: center;
  gap: 0.35rem;
  font-size: 0.75rem;
  font-weight: 500;
  color: var(--ink-3);
}
.support-btn {
  background: var(--navy);
  color: #fff;
  border: none;
  padding: 0.4rem 1rem;
  border-radius: var(--r-md);
  font-size: 0.75rem;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s;
}
.support-btn:hover:not(:disabled) {
  background: var(--navy-mid);
}
.support-btn:disabled {
  opacity: 0.6;
}
.spinner-sm {
  display: inline-block;
  width: 12px;
  height: 12px;
  border: 2px solid rgba(255, 255, 255, 0.25);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.65s linear infinite;
}

/* Summary */
.summary-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}
.summary-item {
  padding: 0.875rem;
  background: var(--paper);
  border: 1px solid var(--border);
  border-radius: var(--r-md);
}
.summary-item--full {
  grid-column: span 2;
}
.summary-label {
  font-size: 0.675rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--ink-3);
  margin-bottom: 0.35rem;
}
.summary-value {
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--ink);
  line-height: 1.35;
  word-break: break-word;
}
.summary-value--pre {
  white-space: pre-wrap;
  font-weight: 500;
}

/* Smart reminder */
.smart-reminder {
  background: var(--white);
  border: 1px solid #e2e8f0;
  border-radius: var(--r-lg);
  padding: 1rem 1rem 0.875rem;
  margin-bottom: 1.75rem;
}
.smart-reminder-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 0.75rem;
}
.smart-reminder-title {
  font-family: "Playfair Display", serif;
  font-size: 1rem;
  font-weight: 800;
  color: var(--ink);
}
.smart-reminder-btn {
  background: none;
  border: 1.5px solid #d1d5db;
  border-radius: 999px;
  padding: 0.35rem 0.75rem;
  font-size: 0.75rem;
  font-weight: 700;
  color: var(--ink-2);
  cursor: pointer;
}
.smart-reminder-btn:hover {
  border-color: var(--navy);
  color: var(--navy);
}
.smart-reminder-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 0.75rem 1rem;
}
.smart-reminder-item--full {
  grid-column: span 2;
}
.smart-label {
  font-size: 0.675rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #64748b;
  margin-bottom: 0.25rem;
}
.smart-value {
  font-size: 0.875rem;
  font-weight: 700;
  color: #0f172a;
  word-break: break-word;
}
.smart-missing {
  margin-top: 0.875rem;
  font-size: 0.8125rem;
  font-weight: 600;
  color: #b45309;
  background: #fff7ed;
  border: 1px solid #fed7aa;
  border-radius: var(--r-md);
  padding: 0.625rem 0.75rem;
}

/* Welcome modal specifics */
.welcome-content {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}
.limit-info {
  display: flex;
  gap: 1rem;
  padding: 1rem;
  background: #f8fafc;
  border-radius: var(--r-md);
  border: 1px solid #e2e8f0;
}
.limit-icon {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: #fff;
  border: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #ea580c;
  flex-shrink: 0;
}
.limit-text strong {
  display: block;
  font-size: 0.875rem;
  color: var(--ink);
  margin-bottom: 0.25rem;
}
.limit-text p {
  font-size: 0.8125rem;
  color: var(--ink-2);
  line-height: 1.5;
}
.privacy-note p {
  font-size: 0.8125rem;
  color: var(--ink-3);
  font-style: italic;
  text-align: center;
  line-height: 1.5;
}

/* Emotion feedback */
.emotion-feedback {
  margin-top: 0.75rem;
  background: #eff6ff;
  border: 1px solid #bfdbfe;
  border-radius: var(--r-md);
  padding: 0.75rem 0.875rem;
  font-size: 0.8125rem;
  font-weight: 600;
  color: #1d4ed8;
  line-height: 1.5;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}
@keyframes modalSlideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* ── RESPONSIVE ──────────────────────────────────────── */
@media (max-width: 640px) {
  .field-row {
    flex-direction: column;
  }
  .captcha-row {
    flex-direction: column;
    align-items: stretch;
  }
  .urgency-group {
    gap: 0.5rem;
  }
  .summary-grid {
    grid-template-columns: 1fr;
  }
  .summary-item--full {
    grid-column: span 1;
  }
  .smart-reminder-grid {
    grid-template-columns: 1fr;
  }
  .smart-reminder-item--full {
    grid-column: span 1;
  }
}
</style>
