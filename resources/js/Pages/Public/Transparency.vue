<template>
  <MainLayout>
    <!-- ── PAGE HERO ─────────────────────────────────── -->
    <section class="page-hero">
      <div class="hero-grid" aria-hidden="true"></div>
      <div class="hero-glow" aria-hidden="true"></div>
      <div class="hero-inner">
        <div class="hero-icon" aria-hidden="true">
          <svg
            width="28"
            height="28"
            viewBox="0 0 24 24"
            fill="none"
            stroke="#C9A84C"
            stroke-width="1.75"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M3 3v18h18" />
            <path d="m19 9-5 5-4-4-3 3" />
          </svg>
        </div>
        <div class="hero-label">Iriga City Government</div>
        <h1 class="hero-title">Transparency Portal</h1>
        <p class="hero-sub">
          See how I-BigkasMo is making a difference in Iriga City. Browse
          recently resolved cases and track our collective progress.
        </p>
      </div>
      <div class="hero-fade" aria-hidden="true"></div>
    </section>

    <div class="portal-body">
      <div class="container">
        <!-- ── STAT CARDS ─────────────────────────────── -->
        <div class="stats-row">
          <div class="stat-card">
            <div class="stat-icon stat-icon--default">
              <svg
                width="18"
                height="18"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
              >
                <rect x="3" y="3" width="18" height="18" rx="3" />
                <path d="M3 9h18M9 21V9" />
              </svg>
            </div>
            <div class="stat-body">
              <div class="stat-label">Total Reports</div>
              <div class="stat-value">{{ stats.total }}</div>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-icon stat-icon--green">
              <svg
                width="18"
                height="18"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2.5"
                stroke-linecap="round"
              >
                <polyline points="20 6 9 17 4 12" />
              </svg>
            </div>
            <div class="stat-body">
              <div class="stat-label">Resolved</div>
              <div class="stat-value stat-value--green">
                {{ stats.resolved }}
              </div>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-icon stat-icon--blue">
              <svg
                width="18"
                height="18"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
              >
                <polyline points="1 4 1 10 7 10" />
                <path d="M3.51 15a9 9 0 1 0 .49-3.5" />
              </svg>
            </div>
            <div class="stat-body">
              <div class="stat-label">In Progress</div>
              <div class="stat-value stat-value--blue">
                {{ stats.inProgress }}
              </div>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-icon stat-icon--gold">
              <svg
                width="18"
                height="18"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
              >
                <path d="M3 3v18h18" />
                <path d="m19 9-5 5-4-4-3 3" />
              </svg>
            </div>
            <div class="stat-body">
              <div class="stat-label">Resolution Rate</div>
              <div class="stat-value stat-value--gold">
                {{ stats.resolutionRate }}%
              </div>
            </div>
          </div>
        </div>

        <!-- ── CATEGORY BREAKDOWN ─────────────────────── -->
        <div class="panel">
          <div class="panel-head">
            <div class="panel-head-left">
              <div class="panel-icon panel-icon--gold">
                <svg
                  width="15"
                  height="15"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                >
                  <rect x="3" y="3" width="7" height="7" rx="1" />
                  <rect x="14" y="3" width="7" height="7" rx="1" />
                  <rect x="3" y="14" width="7" height="7" rx="1" />
                  <rect x="14" y="14" width="7" height="7" rx="1" />
                </svg>
              </div>
              <h2 class="panel-title">Reports by Category</h2>
            </div>
          </div>
          <div class="panel-body">
            <div class="cat-grid">
              <div
                class="cat-item"
                v-for="(count, category) in categoryStats"
                :key="category"
              >
                <div class="cat-icon">
                  {{ categoryEmoji[category] || "📋" }}
                </div>
                <div class="cat-count">{{ count }}</div>
                <div class="cat-name">{{ category }}</div>
                <div class="cat-bar-wrap">
                  <div
                    class="cat-bar"
                    :style="{
                      width: Math.round((count / stats.total) * 100) + '%',
                    }"
                  ></div>
                </div>
                <div class="cat-pct">
                  {{ Math.round((count / stats.total) * 100) }}%
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ── TRENDING ISSUES ───────────────────────────── -->
        <div v-if="trendingIssues?.length > 0" class="panel">
          <div class="panel-head trending-panel-head">
            <div class="panel-head-left">
              <div class="panel-icon panel-icon--fire">
                <svg
                  width="15"
                  height="15"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.5"
                  stroke-linecap="round"
                >
                  <path d="M12 2c0 2-2 3.5-3 5.5s0 4 2 5.5-2 3.5-3 5.5 2 4 4 4 4-2 4-4-2-3.5-3-5.5 2-4 2-5.5-2-3.5-3-5.5z" />
                </svg>
              </div>
              <h2 class="panel-title">Trending Community Issues</h2>
            </div>
            <div class="trending-label">Most Supported</div>
          </div>
          <div class="panel-body">
            <div class="trending-grid">
              <div v-for="issue in trendingIssues" :key="issue.tracking_code" class="trending-card">
                <div class="trending-card-head">
                  <span class="trending-cat">{{ issue.category }}</span>
                  <span class="trending-support">
                    👍 {{ issue.supports_count }}
                  </span>
                </div>
                <p class="trending-desc">{{ issue.description }}</p>
                <div class="trending-meta">
                  <div class="trending-loc">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    {{ issue.barangay }}
                  </div>
                  <Link :href="route('report.track', { code: issue.tracking_code })" class="trending-link">
                    Track Issue
                  </Link>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ── RESOLVED CASES TABLE ───────────────────── -->
        <div class="panel">
          <div class="panel-head">
            <div class="panel-head-left">
              <div class="panel-icon panel-icon--gold">
                <svg
                  width="15"
                  height="15"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                >
                  <polyline points="9 11 12 14 22 4" />
                  <path
                    d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"
                  />
                </svg>
              </div>
              <h2 class="panel-title">Recently Resolved Cases</h2>
            </div>
            <div class="resolved-count">
              <span class="dot-green"></span>
              {{ stats.resolved }} resolved
            </div>
          </div>

          <div class="panel-body panel-body--flush">
            <!-- Empty state -->
            <div v-if="resolvedReports.length === 0" class="empty-state">
              <div class="empty-icon">
                <svg
                  width="28"
                  height="28"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                >
                  <circle cx="12" cy="12" r="10" />
                  <path d="M12 8v4M12 16h.01" />
                </svg>
              </div>
              <p class="empty-text">
                No resolved cases to display at this time.
              </p>
            </div>

            <!-- Table -->
            <div v-else class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Tracking Code</th>
                    <th>Category</th>
                    <th>Barangay</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Date Resolved</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="report in resolvedReports"
                    :key="report.tracking_code"
                  >
                    <td>
                      <span class="tracking-code">{{
                        report.tracking_code
                      }}</span>
                    </td>
                    <td>
                      <span
                        class="cat-badge"
                        :class="getCategoryClass(report.category)"
                      >
                        {{ report.category }}
                      </span>
                    </td>
                    <td class="td-muted">{{ report.barangay }}</td>
                    <td class="td-muted td-location">{{ report.location }}</td>
                    <td>
                      <span class="status-badge">
                        <span class="dot-green"></span>
                        Resolved
                      </span>
                    </td>
                    <td class="td-muted">
                      {{ formatDate(report.resolved_at) }}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- ── CTA ────────────────────────────────────── -->
        <div class="cta-block">
          <div class="cta-seal" aria-hidden="true">
            <img src="/favicon.png" alt="I-BigkasMo" class="cta-seal-img" />
          </div>
          <div class="cta-text">
            <h2 class="cta-title">Have an issue to report?</h2>
            <p class="cta-desc">
              Join citizens across Iriga City who are making their community
              better. Your report is anonymous, safe, and reaches the right
              department directly.
            </p>
          </div>
          <Link :href="route('report.create')" class="cta-btn">
            Submit a Report
            <svg
              width="14"
              height="14"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
              stroke-linecap="round"
            >
              <path d="M5 12h14M12 5l7 7-7 7" />
            </svg>
          </Link>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import { Link } from "@inertiajs/vue3";

defineProps({
  stats: Object,
  categoryStats: Object,
  resolvedReports: Array,
  trendingIssues: Array,
});

const categoryEmoji = {
  Infrastructure: "🏗️",
  Garbage: "🗑️",
  "Garbage & Sanitation": "🗑️",
  "Public Safety": "🛡️",
  Disaster: "🌊",
  "Disaster & Flooding": "🌊",
  Corruption: "⚖️",
  Others: "📋",
};

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
  });
};

const getCategoryClass = (category) => {
  const map = {
    Infrastructure: "cat-badge--blue",
    Garbage: "cat-badge--amber",
    "Garbage & Sanitation": "cat-badge--amber",
    "Public Safety": "cat-badge--red",
    Disaster: "cat-badge--teal",
    "Disaster & Flooding": "cat-badge--teal",
    Corruption: "cat-badge--purple",
    Others: "cat-badge--gray",
  };
  return map[category] || "cat-badge--gray";
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap");

/* ── Tokens ──────────────────────────────────────────── */
.page-hero,
.portal-body {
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
  --green: #16a34a;
  --green-bg: #dcfce7;
  --blue-bg: #dbeafe;
  --blue-text: #1d4ed8;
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

.container {
  max-width: 1100px;
  margin: 0 auto;
  padding: 0 1.75rem;
}

/* ── PAGE HERO ──────────────────────────────────────── */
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
  height: 400px;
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
  max-width: 760px;
  margin: 0 auto;
  padding: 3.5rem 2rem 4rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}
.hero-icon {
  width: 68px;
  height: 68px;
  border-radius: 50%;
  background: rgba(201, 168, 76, 0.08);
  border: 1.5px solid rgba(201, 168, 76, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.375rem;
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
  font-size: clamp(2rem, 5vw, 3.25rem);
  font-weight: 800;
  color: #fff;
  letter-spacing: -0.02em;
  line-height: 1.12;
  margin-bottom: 1rem;
}
.hero-sub {
  font-size: 0.9375rem;
  font-weight: 300;
  color: rgba(255, 255, 255, 0.48);
  line-height: 1.8;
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

/* ── BODY ──────────────────────────────────────────── */
.portal-body {
  background: var(--paper);
  padding: 3rem 0 5rem;
  font-family: "DM Sans", sans-serif;
}

/* ── STATS ──────────────────────────────────────────── */
.stats-row {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.125rem;
  margin-bottom: 1.75rem;
}
.stat-card {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  padding: 1.5rem;
  display: flex;
  align-items: center;
  gap: 1.125rem;
  transition:
    box-shadow 0.2s,
    transform 0.2s;
}
.stat-card:hover {
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
  transform: translateY(-2px);
}

.stat-icon {
  width: 44px;
  height: 44px;
  flex-shrink: 0;
  border-radius: var(--r-md);
  display: flex;
  align-items: center;
  justify-content: center;
}
.stat-icon--default {
  background: rgba(11, 37, 69, 0.07);
  color: var(--navy);
}
.stat-icon--green {
  background: var(--green-bg);
  color: var(--green);
}
.stat-icon--blue {
  background: var(--blue-bg);
  color: var(--blue-text);
}
.stat-icon--gold {
  background: var(--gold-dim);
  color: var(--gold);
}

.stat-label {
  font-size: 0.725rem;
  font-weight: 600;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: var(--ink-3);
  margin-bottom: 0.3rem;
}
.stat-value {
  font-family: "Playfair Display", serif;
  font-size: 2rem;
  font-weight: 800;
  color: var(--ink);
  line-height: 1;
  letter-spacing: -0.02em;
}
.stat-value--green {
  color: var(--green);
}
.stat-value--blue {
  color: var(--blue-text);
}
.stat-value--gold {
  color: var(--gold);
}

/* ── PANEL ──────────────────────────────────────────── */
.panel {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  overflow: hidden;
  margin-bottom: 1.75rem;
}
.panel-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.5rem 1.625rem;
  border-bottom: 1px solid var(--border);
  gap: 1rem;
  min-height: min-content;
}

.trending-panel-head {
  flex-wrap: wrap;
}

.panel-head-left {
  display: flex;
  align-items: center;
  gap: 0.875rem;
  min-width: 0;
  max-width: 100%;
  flex-wrap: wrap;
}

.panel-icon {
  width: 32px;
  height: 32px;
  border-radius: 7px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.panel-icon--gold {
  background: var(--gold-dim);
  color: var(--gold);
}
.panel-icon--fire {
  background: #fff7ed;
  color: #ea580c;
}

.panel-title {
  font-family: "Playfair Display", serif;
  font-size: 1.125rem;
  font-weight: 700;
  color: var(--ink);
  line-height: 1.3;
  margin-bottom: 0;
  word-break: break-word;
  overflow-wrap: break-word;
}

.trending-label {
  font-size: 0.6875rem;
  font-weight: 700;
  text-transform: uppercase;
  color: #ea580c;
  background: #fff7ed;
  padding: 0.3rem 0.75rem;
  border-radius: 99px;
  letter-spacing: 0.05em;
  white-space: nowrap;
  flex-shrink: 0;
  margin-left: auto;
}

.trending-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.25rem;
}

.trending-card {
  background: var(--paper);
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  padding: 1.25rem;
  display: flex;
  flex-direction: column;
}

.trending-card-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 0.75rem;
}

.trending-cat {
  font-size: 0.625rem;
  font-weight: 700;
  text-transform: uppercase;
  color: var(--ink-3);
  letter-spacing: 0.05em;
}

.trending-support {
  font-size: 0.75rem;
  font-weight: 800;
  color: var(--navy);
  background: #fff;
  padding: 0.2rem 0.5rem;
  border-radius: 6px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.03);
}

.trending-desc {
  font-size: 0.8125rem;
  color: var(--ink-2);
  line-height: 1.5;
  margin-bottom: 1.25rem;
  flex-grow: 1;
}

.trending-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 0.75rem;
  border-top: 1px dashed var(--border);
}

.trending-loc {
  font-size: 0.75rem;
  font-weight: 600;
  color: var(--ink-3);
  display: flex;
  align-items: center;
  gap: 0.25rem;
}

.trending-link {
  font-size: 0.75rem;
  font-weight: 700;
  color: var(--gold);
  text-decoration: none;
}

.trending-link:hover {
  text-decoration: underline;
}

.panel-body {
  padding: 1.625rem;
}
.panel-body--flush {
  padding: 0;
}

.resolved-count {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.8125rem;
  font-weight: 600;
  color: var(--green);
  background: var(--green-bg);
  border-radius: 100px;
  padding: 0.3rem 0.875rem;
}
.dot-green {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--green);
  flex-shrink: 0;
  box-shadow: 0 0 5px rgba(22, 163, 74, 0.5);
}

/* ── CATEGORY GRID ──────────────────────────────────── */
.cat-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.25rem;
}
.cat-item {
  background: var(--paper);
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  padding: 1.375rem;
  text-align: center;
}
.cat-icon {
  font-size: 1.75rem;
  margin-bottom: 0.625rem;
  line-height: 1;
}
.cat-count {
  font-family: "Playfair Display", serif;
  font-size: 2rem;
  font-weight: 800;
  color: var(--navy);
  letter-spacing: -0.02em;
  line-height: 1;
  margin-bottom: 0.25rem;
}
.cat-name {
  font-size: 0.8125rem;
  font-weight: 500;
  color: var(--ink-3);
  margin-bottom: 0.875rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}
.cat-bar-wrap {
  height: 4px;
  background: var(--border);
  border-radius: 100px;
  overflow: hidden;
  margin-bottom: 0.375rem;
}
.cat-bar {
  height: 100%;
  background: var(--gold);
  border-radius: 100px;
  transition: width 0.6s ease;
}
.cat-pct {
  font-size: 0.75rem;
  font-weight: 600;
  color: var(--gold);
}

/* ── TABLE ──────────────────────────────────────────── */
.table-wrap {
  overflow-x: auto;
}
.data-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.875rem;
  font-family: "DM Sans", sans-serif;
}
.data-table thead tr {
  background: var(--paper);
  border-bottom: 1px solid var(--border);
}
.data-table th {
  padding: 0.875rem 1.5rem;
  font-size: 0.6875rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--ink-3);
  text-align: left;
  white-space: nowrap;
}
.data-table tbody tr {
  border-bottom: 1px solid var(--border);
  transition: background 0.15s;
}
.data-table tbody tr:last-child {
  border-bottom: none;
}
.data-table tbody tr:hover {
  background: rgba(201, 168, 76, 0.03);
}
.data-table td {
  padding: 1rem 1.5rem;
  vertical-align: middle;
}

.tracking-code {
  font-family: "SF Mono", "Fira Code", monospace;
  font-size: 0.8rem;
  font-weight: 700;
  color: var(--navy);
  background: rgba(11, 37, 69, 0.06);
  border: 1px solid rgba(11, 37, 69, 0.1);
  border-radius: 5px;
  padding: 0.2rem 0.55rem;
}

.td-muted {
  color: var(--ink-2);
}
.td-location {
  max-width: 200px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Status badge */
.status-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.75rem;
  font-weight: 600;
  color: var(--green);
  background: var(--green-bg);
  border-radius: 100px;
  padding: 0.3rem 0.75rem;
}

/* Category badges */
.cat-badge {
  display: inline-block;
  font-size: 0.725rem;
  font-weight: 600;
  letter-spacing: 0.04em;
  border-radius: 100px;
  padding: 0.25rem 0.7rem;
}
.cat-badge--blue {
  background: #dbeafe;
  color: #1d4ed8;
}
.cat-badge--amber {
  background: #fef3c7;
  color: #b45309;
}
.cat-badge--red {
  background: #fee2e2;
  color: #b91c1c;
}
.cat-badge--teal {
  background: #ccfbf1;
  color: #0f766e;
}
.cat-badge--purple {
  background: #ede9fe;
  color: #6d28d9;
}
.cat-badge--gray {
  background: #f3f4f6;
  color: #6b7280;
}

/* Empty state */
.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 4rem 2rem;
  gap: 1rem;
}
.empty-icon {
  width: 56px;
  height: 56px;
  border-radius: 50%;
  background: var(--paper);
  border: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--ink-3);
}
.empty-text {
  font-size: 0.9rem;
  color: var(--ink-3);
}

/* ── CTA ─────────────────────────────────────────────── */
.cta-block {
  display: flex;
  align-items: center;
  gap: 2.5rem;
  background: var(--navy-deep);
  border: 1px solid rgba(201, 168, 76, 0.15);
  border-radius: var(--r-xl);
  padding: 2.5rem 3rem;
}
.cta-seal {
  flex-shrink: 0;
  opacity: 0.7;
}

.cta-seal-img {
  width: 40px;
  height: 40px;
  object-fit: contain;
}
.cta-text {
  flex: 1;
}
.cta-title {
  font-family: "Playfair Display", serif;
  font-size: 1.5rem;
  font-weight: 800;
  color: #fff;
  margin-bottom: 0.5rem;
}
.cta-desc {
  font-size: 0.9rem;
  color: rgba(255, 255, 255, 0.48);
  line-height: 1.75;
  max-width: 480px;
}
.cta-btn {
  flex-shrink: 0;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  font-family: "DM Sans", sans-serif;
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--navy-deep);
  background: var(--gold);
  border: 1.5px solid var(--gold);
  border-radius: var(--r-md);
  padding: 0.8rem 1.625rem;
  text-decoration: none;
  transition:
    background 0.15s,
    box-shadow 0.15s;
  white-space: nowrap;
}
.cta-btn:hover {
  background: var(--gold-light);
  box-shadow: 0 6px 20px rgba(201, 168, 76, 0.35);
}

/* ── RESPONSIVE ──────────────────────────────────────── */
@media (max-width: 960px) {
  .stats-row {
    grid-template-columns: repeat(2, 1fr);
  }
  .cat-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .trending-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .cta-block {
    flex-direction: column;
    align-items: flex-start;
    padding: 2rem 1.75rem;
    gap: 1.5rem;
  }
}
@media (max-width: 640px) {
  .container {
    padding: 0 1rem;
  }
  .panel-head {
    padding: 1rem !important;
    flex-direction: column;
    align-items: flex-start !important;
    gap: 0.75rem;
  }
  .panel-head-left {
    width: 100%;
    gap: 0.5rem;
  }
  .panel-title {
    font-size: 1rem !important;
  }
  .trending-label, .resolved-count {
    font-size: 0.65rem;
    padding: 0.25rem 0.6rem;
    margin-left: 0 !important;
    align-self: flex-start;
  }
  .stats-row {
    grid-template-columns: 1fr;
  }
  .cat-grid {
    grid-template-columns: 1fr;
  }
  .trending-grid {
    grid-template-columns: 1fr;
  }
}
</style>
