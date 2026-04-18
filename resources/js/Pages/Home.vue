<template>
  <MainLayout>
    <!-- ══════════════════════════════════════════
         HERO
    ═══════════════════════════════════════════ -->
    <section class="hero animate-fade-in">
      <!-- Background layers -->
      <div class="hero-bg-grid" aria-hidden="true"></div>
      <div class="hero-bg-glow hero-bg-glow--left" aria-hidden="true"></div>
      <div class="hero-bg-glow hero-bg-glow--right" aria-hidden="true"></div>
      <div class="hero-bg-line" aria-hidden="true"></div>

      <div class="hero-container">
        <!-- Top badge -->
        <div class="hero-badge">
          <span class="badge-pulse"></span>
          Official Civic Reporting Platform · Iriga City, Camarines Sur
        </div>

        <!-- Main content: icon left, text right on wide screens; stacked centered on mobile -->
        <div class="hero-body">
          <!-- Civic seal icon -->
          <div
            class="hero-seal hero-seal--clickable"
            :class="{ 'is-playing': isPlayingSound }"
            role="button"
            tabindex="0"
            aria-label="Play hero sound"
            @click="playSealSound"
            @keydown.enter.prevent="playSealSound"
            @keydown.space.prevent="playSealSound"
          >
            <!-- Bouncing outer layer when playing -->
            <div v-if="isPlayingSound" class="seal-bounce-ring" aria-hidden="true"></div>

            <div class="seal-outer">
              <div class="seal-mid">
                <div class="seal-inner">
                  <!-- Icon image -->
                  <img src="/favicon.png" alt="I-BigkasMo" class="seal-img" />
                </div>
              </div>
            </div>
            <!-- Rotating dashed ring -->
            <svg
              class="seal-ring"
              viewBox="0 0 200 200"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <circle
                cx="100"
                cy="100"
                r="92"
                stroke="#C9A84C"
                stroke-width="1"
                stroke-dasharray="4 8"
                opacity="0.3"
              />
            </svg>
            <!-- Orbit dots -->
            <div class="seal-orbit">
              <span class="orbit-dot orbit-dot--1"></span>
              <span class="orbit-dot orbit-dot--2"></span>
              <span class="orbit-dot orbit-dot--3"></span>
            </div>
          </div>

          <!-- Text block -->
          <div class="hero-text">
            <div class="hero-eyebrow">I-BigkasMo</div>
            <h1 class="hero-title">Speak directly<br />to your city.</h1>
            <p class="hero-subtitle">
              The official anonymous reporting platform of Iriga City. Submit
              concerns, track resolutions, and hold local government accountable
              — safely and securely.
            </p>

            <div class="hero-trust">
              <div class="trust-item">
                <svg
                  width="12"
                  height="12"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="3"
                  stroke-linecap="round"
                >
                  <polyline points="20 6 9 17 4 12" />
                </svg>
                No account required
              </div>
              <div class="trust-item">
                <svg
                  width="12"
                  height="12"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="3"
                  stroke-linecap="round"
                >
                  <polyline points="20 6 9 17 4 12" />
                </svg>
                Fully anonymous
              </div>
              <div class="trust-item">
                <svg
                  width="12"
                  height="12"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="3"
                  stroke-linecap="round"
                >
                  <polyline points="20 6 9 17 4 12" />
                </svg>
                Real-time tracking
              </div>
            </div>

            <div class="hero-actions">
              <Link :href="route('report.create')" class="btn-primary-hero">
                Report an Issue Now
              </Link>
              <div class="privacy-guarantee">
                <div class="privacy-guarantee-icon">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <span>Your identity is 100% anonymous</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom fade -->
      <div class="hero-fade" aria-hidden="true"></div>
    </section>

    <!-- Stats Bar -->
    <div class="stats-bar animate-fade-in delay-1">
      <div class="stats-inner">
        <div class="stat-item">
          <span class="stat-num">{{ stats.total }}+</span>
          <span class="stat-lbl">Reports Submitted</span>
        </div>
        <div class="stat-sep"></div>
        <div class="stat-item">
          <span class="stat-num">{{ stats.resolved }}+</span>
          <span class="stat-lbl">Issues Resolved</span>
        </div>
        <div class="stat-sep"></div>
        <div class="stat-item">
          <span class="stat-num">{{ stats.departments }}+</span>
          <span class="stat-lbl">City Departments</span>
        </div>
        <div class="stat-sep"></div>
        <div class="stat-item">
          <span class="stat-num">100%</span>
          <span class="stat-lbl">Anonymous</span>
        </div>
      </div>

      <!-- Barangay Carousel -->
      <div class="brgy-carousel">
        <div class="brgy-track">
          <div v-for="brgy in [...barangays, ...barangays]" :key="brgy" class="brgy-item">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="brgy-dot"><circle cx="12" cy="12" r="10"/></svg>
            {{ brgy }}
          </div>
        </div>
      </div>
    </div>

    <!-- How It Works -->
    <section class="section animate-fade-in delay-2">
      <div class="container">
        <div class="section-header">
          <span class="section-label">How It Works</span>
          <h2 class="section-title">Three steps to make your voice count</h2>
        </div>
        <div class="steps-grid">
          <div class="step-card">
            <div class="step-num">01</div>
            <div class="step-icon">
              <svg
                width="22"
                height="22"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <rect x="3" y="3" width="18" height="18" rx="4" />
                <path d="M9 15l6-6M9 9h.01M15 15h.01" />
              </svg>
            </div>
            <h3>Submit a Report</h3>
            <p>
              Fill out our simple form with issue details and optional photos.
              No personal information required — stay fully anonymous.
            </p>
          </div>
          <div class="step-connector" aria-hidden="true"></div>
          <div class="step-card">
            <div class="step-num">02</div>
            <div class="step-icon">
              <svg
                width="22"
                height="22"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
              >
                <circle cx="12" cy="12" r="10" />
                <path d="M12 6v6l4 2" />
              </svg>
            </div>
            <h3>Track Progress</h3>
            <p>
              Receive a unique code like <code>BIGKAS-2026-4F2A</code>. Use it
              anytime to check the live status of your report.
            </p>
          </div>
          <div class="step-connector" aria-hidden="true"></div>
          <div class="step-card">
            <div class="step-num">03</div>
            <div class="step-icon">
              <svg
                width="22"
                height="22"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
              >
                <circle cx="12" cy="12" r="10" />
                <polyline points="16 12 12 16 8 12" />
              </svg>
            </div>
            <h3>See Results</h3>
            <p>
              Watch as your report leads to real action. Every submission helps
              make Iriga City a better place to live and work.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Categories -->
    <section class="section section--alt animate-fade-in delay-3">
      <div class="container">
        <div class="section-header">
          <span class="section-label">Report Categories</span>
          <h2 class="section-title">What can you report?</h2>
          <p class="section-desc">
            I-BigkasMo accepts reports on a wide range of concerns affecting our
            community.
          </p>
        </div>
        <div class="categories-grid">
          <Link :href="route('report.create')" class="cat-card"
            ><div class="cat-ico">🏗️</div>
            <h4>Infrastructure</h4>
            <p>Roads, bridges, streetlights, drainage</p></Link
          >
          <Link :href="route('report.create')" class="cat-card"
            ><div class="cat-ico">🗑️</div>
            <h4>Garbage &amp; Sanitation</h4>
            <p>Waste management, illegal dumping</p></Link
          >
          <Link :href="route('report.create')" class="cat-card"
            ><div class="cat-ico">🌊</div>
            <h4>Disaster &amp; Flooding</h4>
            <p>Flood-prone areas, typhoon damage</p></Link
          >
          <Link :href="route('report.create')" class="cat-card"
            ><div class="cat-ico">🛡️</div>
            <h4>Public Safety</h4>
            <p>Crime, accidents, hazardous areas</p></Link
          >
          <Link :href="route('report.create')" class="cat-card"
            ><div class="cat-ico">⚖️</div>
            <h4>Corruption</h4>
            <p>Misconduct, bribery, irregularities</p></Link
          >
          <Link :href="route('report.create')" class="cat-card cat-card--other"
            ><div class="cat-ico">📋</div>
            <h4>Other Concerns</h4>
            <p>Anything not listed above</p></Link
          >
        </div>
      </div>
    </section>

    <!-- Timeline -->
    <section class="section animate-fade-in delay-4">
      <div class="container">
        <div class="section-header">
          <span class="section-label">The Process</span>
          <h2 class="section-title">From submission to resolution</h2>
          <p class="section-desc">
            Here's how your report moves through the system and drives real
            change.
          </p>
        </div>
        <div class="timeline">
          <div
            class="tl-item"
            v-for="(step, i) in timelineSteps"
            :key="i"
            :class="{ 'tl-item--last': i === timelineSteps.length - 1 }"
          >
            <div class="tl-marker" :class="{ 'tl-marker--done': step.done }">
              <svg
                v-if="step.done"
                width="14"
                height="14"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="3"
                stroke-linecap="round"
              >
                <polyline points="20 6 9 17 4 12" />
              </svg>
              <span v-else>{{ i + 1 }}</span>
            </div>
            <div class="tl-body">
              <h4>{{ step.title }}</h4>
              <p>{{ step.desc }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="cta-section animate-fade-in delay-5">
      <div class="container">
        <div class="cta-inner">
          <div class="cta-seal" aria-hidden="true">
            <img
              src="/favicon.png"
              alt="I-BigkasMo"
              class="cta-seal-img"
              style="width: 60px; height: 60px; object-fit: contain"
            />
          </div>
          <div class="cta-content">
            <h2>Ready to make a difference?</h2>
            <p>
              Your report can help improve Iriga City. Speak up, stay anonymous,
              and be part of the change.
            </p>
          </div>
          <div class="cta-actions">
            <Link :href="route('report.create')" class="btn-cta-primary"
              >Report an Issue Now</Link
            >
            <Link :href="route('report.track')" class="btn-cta-outline"
              >Track Existing Report</Link
            >
          </div>
        </div>
      </div>
    </section>

    <!-- Floating Bubble Chat Component -->
    <BubbleChat />
  </MainLayout>
</template>

<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import { Link } from "@inertiajs/vue3";
import BubbleChat from "../Components/BubbleChat.vue";
import { onBeforeUnmount, ref } from "vue";
import sealSoundSrc from "../assets/sounds/PixVerse_V5.6_Image_Text_540P_Voiceover_–_natu.mp3";

defineProps({
  stats: {
    type: Object,
    default: () => ({ total: 0, resolved: 0, inProgress: 0, departments: 5 }),
  },
});

const sealAudio = ref(null);
const isPlayingSound = ref(false);

const playSealSound = async () => {
  try {
    if (!sealAudio.value) {
      sealAudio.value = new Audio(sealSoundSrc);
      sealAudio.value.preload = "auto";
      sealAudio.value.addEventListener("ended", () => {
        isPlayingSound.value = false;
      });
      sealAudio.value.addEventListener("pause", () => {
        isPlayingSound.value = false;
      });
      sealAudio.value.addEventListener("play", () => {
        isPlayingSound.value = true;
      });
    }
    sealAudio.value.currentTime = 0;
    await sealAudio.value.play();
  } catch (e) {
    isPlayingSound.value = false;
    return;
  }
};

onBeforeUnmount(() => {
  if (sealAudio.value) {
    sealAudio.value.pause();
    sealAudio.value.src = "";
    sealAudio.value = null;
  }
});

const barangays = [
  "Antipolo", "Bacayan", "Bagumbayan", "Blanca Aurora", "Buenavista", "Bulang", "Buluarte", "Canaman", "Cristo Rey", "Del Rosario", "Francia", "La Anunciacion", "La Medalla", "La Purisima", "La Trinidad", "Niño Jesus", "Poblacion", "Sagrada", "Salvacion", "San Agustin", "San Andres", "San Antonio", "San Francisco", "San Isidro", "San Jose", "San Juan", "San Miguel", "San Nicolas", "San Pedro", "San Rafael", "San Ramon", "San Roque", "San Vicente Norte", "San Vicente Sur", "Santa Cruz Norte", "Santa Cruz Sur", "Santa Elena", "Santa Isabel", "Santa Maria", "Santa Teresita", "Santiago", "Sto. Domingo", "Sto. Niño"
];

const timelineSteps = [
  {
    title: "Submit your report",
    desc: "Describe the issue, upload photos or videos as evidence. No personal information collected.",
    done: false,
  },
  {
    title: "Receive your tracking code",
    desc: "Get a unique code to monitor your report status at any time.",
    done: false,
  },
  {
    title: "Admin review",
    desc: "City administrators verify the details and route it to the right department.",
    done: false,
  },
  {
    title: "Department action",
    desc: "The assigned department investigates and takes appropriate action.",
    done: false,
  },
  {
    title: "Track & get updates",
    desc: "Use your tracking code to see real-time status and progress updates.",
    done: false,
  },
  {
    title: "Issue resolved",
    desc: "Report marked as complete. Your voice made a difference in Iriga City.",
    done: true,
  },
];
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap");

/* ── Tokens ──────────────────────────────────────────── */
.hero,
.stats-bar,
.section,
.cta-section {
  --navy: #0b2545;
  --navy-deep: #060f1e;
  --navy-mid: #0f3060;
  --gold: #c9a84c;
  --gold-light: #e8c97a;
  --gold-dim: rgba(201, 168, 76, 0.15);
  --gold-border: rgba(201, 168, 76, 0.3);
  --white: #ffffff;
  --paper: #f9f8f5;
  --ink: #16213e;
  --ink-2: #4a5568;
  --ink-3: #8a93a8;
  --border: #e5e7eb;
  --green: #4ade80;
  --primary: #1a4eaa;
  --primary-dk: #0f3880;
  --r-sm: 4px;
  --r-md: 8px;
  --r-lg: 14px;
  --r-xl: 20px;
}

/* ── Animations ─────────────────────────────────────── */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  opacity: 0;
  animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.delay-1 {
  animation-delay: 0.1s;
}
.delay-2 {
  animation-delay: 0.2s;
}
.delay-3 {
  animation-delay: 0.3s;
}
.delay-4 {
  animation-delay: 0.4s;
}
.delay-5 {
  animation-delay: 0.5s;
}

*,
*::before,
*::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

.container {
  max-width: 1140px;
  margin: 0 auto;
  padding: 0 1.75rem;
}
.section {
  padding: 5.5rem 0;
}
.section--alt {
  background: var(--paper);
}

.section-header {
  max-width: 580px;
  margin-bottom: 3.25rem;
}
.section-label {
  display: inline-block;
  font-family: "DM Sans", sans-serif;
  font-size: 0.6875rem;
  font-weight: 600;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 0.875rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
.section-label::before {
  content: "";
  display: inline-block;
  width: 18px;
  height: 1.5px;
  background: var(--gold);
}
.section-title {
  font-family: "Playfair Display", serif;
  font-size: clamp(1.75rem, 3vw, 2.25rem);
  font-weight: 800;
  color: var(--ink);
  line-height: 1.22;
  letter-spacing: -0.015em;
  margin-bottom: 0.875rem;
}
.section-desc {
  font-family: "DM Sans", sans-serif;
  font-size: 0.9375rem;
  color: var(--ink-3);
  line-height: 1.75;
}

/* ══ HERO ════════════════════════════════════════════ */
.hero {
  position: relative;
  background: var(--navy-deep);
  overflow: hidden;
  font-family: "DM Sans", sans-serif;
}

.hero-bg-grid {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(255, 255, 255, 0.018) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.018) 1px, transparent 1px);
  background-size: 44px 44px;
  pointer-events: none;
}

.hero-bg-glow {
  position: absolute;
  border-radius: 50%;
  pointer-events: none;
}
.hero-bg-glow--left {
  top: -200px;
  left: -200px;
  width: 700px;
  height: 700px;
  background: radial-gradient(
    circle,
    rgba(26, 78, 170, 0.28) 0%,
    transparent 65%
  );
}
.hero-bg-glow--right {
  bottom: -100px;
  right: -100px;
  width: 500px;
  height: 500px;
  background: radial-gradient(
    circle,
    rgba(201, 168, 76, 0.07) 0%,
    transparent 65%
  );
}

/* Horizontal accent line across mid-hero */
.hero-bg-line {
  position: absolute;
  top: 50%;
  left: 0;
  right: 0;
  height: 1px;
  background: linear-gradient(
    90deg,
    transparent 0%,
    rgba(201, 168, 76, 0.18) 30%,
    rgba(201, 168, 76, 0.18) 70%,
    transparent 100%
  );
  pointer-events: none;
}

.hero-container {
  position: relative;
  z-index: 2;
  max-width: 1200px;
  margin: 0 auto;
  padding: 3.5rem 2rem 4.5rem;
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* Badge */
.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.6875rem;
  font-weight: 600;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.38);
  background: rgba(255, 255, 255, 0.035);
  border: 1px solid rgba(255, 255, 255, 0.07);
  border-radius: 100px;
  padding: 0.4rem 1rem;
  margin-bottom: 3.5rem;
}
.badge-pulse {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--green);
  box-shadow: 0 0 7px rgba(74, 222, 128, 0.7);
  flex-shrink: 0;
  animation: pulse-green 2s ease-in-out infinite;
}
@keyframes pulse-green {
  0%,
  100% {
    opacity: 1;
    transform: scale(1);
  }
  50% {
    opacity: 0.7;
    transform: scale(1.3);
  }
}

/* Hero body: icon + text side by side */
.hero-body {
  display: flex;
  align-items: center;
  gap: 4.5rem;
  width: 100%;
  max-width: 1100px;
}

/* ── Seal icon ── */
.hero-seal {
  flex-shrink: 0;
  width: 220px;
  height: 220px;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
}

.hero-seal--clickable {
  cursor: pointer;
}

.hero-seal--clickable:focus-visible {
  outline: 3px solid rgba(201, 168, 76, 0.45);
  outline-offset: 6px;
  border-radius: 9999px;
}

/* Bouncing audio ring */
.seal-bounce-ring {
  position: absolute;
  inset: -12px; /* extend beyond the outer bounds */
  border-radius: 50%;
  border: 2px solid var(--gold);
  opacity: 0;
  pointer-events: none;
  animation: audio-bounce 1.5s cubic-bezier(0.25, 0.46, 0.45, 0.94) infinite;
}

@keyframes audio-bounce {
  0% {
    transform: scale(0.9);
    opacity: 0.8;
  }
  100% {
    transform: scale(1.25);
    opacity: 0;
  }
}

.seal-outer {
  width: 176px;
  height: 176px;
  border-radius: 50%;
  border: 1.5px solid rgba(201, 168, 76, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
}
.seal-mid {
  width: 140px;
  height: 140px;
  border-radius: 50%;
  background: rgba(201, 168, 76, 0.06);
  border: 1px solid rgba(201, 168, 76, 0.15);
  display: flex;
  align-items: center;
  justify-content: center;
}
.seal-inner {
  width: 104px;
  height: 104px;
  border-radius: 50%;
  background: rgba(201, 168, 76, 0.1);
  border: 1px solid rgba(201, 168, 76, 0.25);
  display: flex;
  align-items: center;
  justify-content: center;
}
.seal-svg {
  width: 58px;
  height: 58px;
}
.seal-img {
  width: 64px;
  height: 64px;
  object-fit: contain;
}

/* Rotating dashed ring */
.seal-ring {
  position: absolute;
  inset: 0;
  width: 220px;
  height: 220px;
  animation: spin-slow 28s linear infinite;
  pointer-events: none;
}
@keyframes spin-slow {
  to {
    transform: rotate(360deg);
  }
}

/* Orbit dots */
.seal-orbit {
  position: absolute;
  inset: 0;
  animation: spin-slow 28s linear infinite;
}
.orbit-dot {
  position: absolute;
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--gold);
}
.orbit-dot--1 {
  top: 4px;
  left: 50%;
  transform: translateX(-50%);
  opacity: 0.6;
}
.orbit-dot--2 {
  bottom: 4px;
  left: 50%;
  transform: translateX(-50%);
  opacity: 0.4;
}
.orbit-dot--3 {
  top: 50%;
  right: 4px;
  transform: translateY(-50%);
  opacity: 0.5;
}

/* ── Hero text ── */
.hero-text {
  flex: 1;
}

.hero-eyebrow {
  font-family: "DM Sans", sans-serif;
  font-size: 0.75rem;
  font-weight: 600;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 1.125rem;
  display: flex;
  align-items: center;
  gap: 0.625rem;
}
.hero-eyebrow::before {
  content: "";
  display: inline-block;
  width: 24px;
  height: 1.5px;
  background: var(--gold);
}

.hero-title {
  font-family: "Playfair Display", serif;
  font-size: clamp(3rem, 5.5vw, 5.25rem);
  font-weight: 800;
  color: #fff;
  line-height: 1.06;
  letter-spacing: -0.03em;
  margin-bottom: 1.5rem;
}

.hero-subtitle {
  font-size: 1.0625rem;
  font-weight: 300;
  color: rgba(255, 255, 255, 0.52);
  line-height: 1.85;
  margin-bottom: 1.875rem;
  max-width: 560px;
}

.hero-trust {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem 1.75rem;
  margin-bottom: 2.25rem;
}
.trust-item {
  display: flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.8125rem;
  font-weight: 500;
  color: rgba(255, 255, 255, 0.4);
}
.trust-item svg {
  color: var(--green);
  flex-shrink: 0;
}

.hero-actions {
  display: flex;
  align-items: center;
  gap: 1.5rem;
  flex-wrap: wrap;
  margin-top: 1rem;
}

.privacy-guarantee {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  color: rgba(255, 255, 255, 0.6);
  font-size: 0.8125rem;
  font-weight: 500;
}

.privacy-guarantee-icon {
  width: 28px;
  height: 28px;
  background: rgba(74, 222, 128, 0.15);
  border: 1px solid rgba(74, 222, 128, 0.3);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #4ade80;
  flex-shrink: 0;
}

.btn-primary-hero {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  font-family: "DM Sans", sans-serif;
  font-size: 0.9375rem;
  font-weight: 600;
  color: #fff;
  background: var(--primary);
  border: 1.5px solid var(--primary);
  border-radius: var(--r-md);
  padding: 0.8rem 1.75rem;
  text-decoration: none;
  transition:
    background 0.15s,
    box-shadow 0.15s,
    transform 0.1s;
}
.btn-primary-hero:hover {
  background: var(--primary-dk);
  border-color: var(--primary-dk);
  box-shadow: 0 6px 22px rgba(26, 78, 170, 0.45);
  transform: translateY(-1px);
}

.btn-ghost-hero {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  font-family: "DM Sans", sans-serif;
  font-size: 0.9375rem;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.65);
  background: rgba(255, 255, 255, 0.05);
  border: 1.5px solid rgba(255, 255, 255, 0.1);
  border-radius: var(--r-md);
  padding: 0.8rem 1.75rem;
  text-decoration: none;
  transition:
    background 0.15s,
    color 0.15s;
}
.btn-ghost-hero:hover {
  background: rgba(255, 255, 255, 0.09);
  color: rgba(255, 255, 255, 0.9);
}

.hero-fade {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 80px;
  background: linear-gradient(to bottom, transparent, rgba(6, 15, 30, 0.6));
  pointer-events: none;
}

/* ══ STATS BAR ════════════════════════════════════════ */
.stats-bar {
  background: #0d1e35;
  border-bottom: 1px solid rgba(255, 255, 255, 0.06);
  font-family: "DM Sans", sans-serif;
}
.stats-inner {
  max-width: 1140px;
  margin: 0 auto;
  padding: 1.75rem;
  display: flex;
  align-items: center;
  justify-content: space-around;
}
.stat-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.2rem;
}
.stat-num {
  font-family: "Playfair Display", serif;
  font-size: 1.875rem;
  font-weight: 800;
  color: #fff;
  letter-spacing: -0.02em;
  line-height: 1;
}
.stat-lbl {
  font-size: 0.725rem;
  font-weight: 500;
  color: rgba(255, 255, 255, 0.32);
  text-transform: uppercase;
  letter-spacing: 0.06em;
}
.stat-sep {
  width: 1px;
  height: 2.25rem;
  background: rgba(255, 255, 255, 0.08);
}

/* ── Barangay Carousel ────────────────────────────────── */
.brgy-carousel {
  position: relative;
  width: 100%;
  overflow: hidden;
  padding: 1rem 0 1.75rem;
  background: rgba(0, 0, 0, 0.1);
  border-top: 1px solid rgba(255, 255, 255, 0.04);
}

.brgy-carousel::before,
.brgy-carousel::after {
  content: "";
  position: absolute;
  top: 0;
  bottom: 0;
  width: 100px;
  z-index: 2;
  pointer-events: none;
}

.brgy-carousel::before {
  left: 0;
  background: linear-gradient(to right, #0d1e35, transparent);
}

.brgy-carousel::after {
  right: 0;
  background: linear-gradient(to left, #0d1e35, transparent);
}

.brgy-track {
  display: flex;
  gap: 2.5rem;
  width: max-content;
  animation: scroll-brgy 80s linear infinite;
}

.brgy-item {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  font-family: "DM Sans", sans-serif;
  font-size: 0.725rem;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.45);
  text-transform: uppercase;
  letter-spacing: 0.1em;
  white-space: nowrap;
}

.brgy-dot {
  color: var(--gold);
  opacity: 0.6;
}

@keyframes scroll-brgy {
  0% {
    transform: translateX(0);
  }
  100% {
    transform: translateX(-50%);
  }
}

/* ══ STEPS ════════════════════════════════════════════ */
.steps-grid {
  display: grid;
  grid-template-columns: 1fr auto 1fr auto 1fr;
  align-items: start;
  font-family: "DM Sans", sans-serif;
}
.step-connector {
  width: 44px;
  height: 1px;
  background: var(--border);
  margin-top: 2.625rem;
  position: relative;
}
.step-connector::after {
  content: "";
  position: absolute;
  right: -3px;
  top: -3px;
  border: 3px solid transparent;
  border-left-color: var(--border);
}
.step-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  padding: 2rem;
  transition:
    box-shadow 0.2s,
    transform 0.2s;
}
.step-card:hover {
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07);
  transform: translateY(-2px);
}
.step-num {
  font-size: 0.6875rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  color: var(--gold);
  margin-bottom: 0.875rem;
}
.step-icon {
  width: 44px;
  height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(201, 168, 76, 0.1);
  border-radius: var(--r-md);
  color: var(--gold);
  margin-bottom: 1.125rem;
}
.step-card h3 {
  font-family: "Playfair Display", serif;
  font-size: 1.0625rem;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 0.5rem;
}
.step-card p {
  font-size: 0.875rem;
  color: var(--ink-3);
  line-height: 1.7;
}
.step-card code {
  font-size: 0.8em;
  background: var(--paper);
  border: 1px solid var(--border);
  border-radius: 4px;
  padding: 0.1em 0.4em;
  color: var(--navy);
  font-family: "SF Mono", "Fira Code", monospace;
}

/* ══ CATEGORIES ══════════════════════════════════════ */
.categories-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
  font-family: "DM Sans", sans-serif;
}
.cat-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  padding: 1.625rem;
  text-decoration: none;
  display: block;
  transition:
    box-shadow 0.2s,
    transform 0.2s,
    border-color 0.2s;
}
.cat-card:hover {
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.07);
  transform: translateY(-2px);
  border-color: rgba(201, 168, 76, 0.4);
}
.cat-ico {
  font-size: 1.75rem;
  margin-bottom: 0.875rem;
  line-height: 1;
}
.cat-card h4 {
  font-family: "Playfair Display", serif;
  font-size: 0.9375rem;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 0.375rem;
}
.cat-card p {
  font-size: 0.8375rem;
  color: var(--ink-3);
  line-height: 1.55;
}
.cat-card--other {
  border-style: dashed;
}

/* ══ TIMELINE ════════════════════════════════════════ */
.timeline {
  position: relative;
  max-width: 680px;
  font-family: "DM Sans", sans-serif;
}
.timeline::before {
  content: "";
  position: absolute;
  left: 16px;
  top: 0;
  bottom: 0;
  width: 1px;
  background: var(--border);
}
.tl-item {
  display: flex;
  gap: 1.5rem;
  padding-bottom: 2rem;
  position: relative;
}
.tl-item--last {
  padding-bottom: 0;
}
.tl-marker {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: #fff;
  border: 2px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  font-size: 0.8rem;
  font-weight: 700;
  color: var(--ink-3);
  position: relative;
  z-index: 1;
}
.tl-marker--done {
  background: var(--gold);
  border-color: var(--gold);
  color: var(--navy-deep);
}
.tl-body h4 {
  font-family: "Playfair Display", serif;
  font-size: 0.9375rem;
  font-weight: 700;
  color: var(--ink);
  margin: 0.35rem 0 0.375rem;
}
.tl-body p {
  font-size: 0.875rem;
  color: var(--ink-3);
  line-height: 1.65;
}

/* ══ CTA ══════════════════════════════════════════════ */
.cta-section {
  background: var(--navy-deep);
  padding: 5rem 0;
  font-family: "DM Sans", sans-serif;
}
.cta-inner {
  display: flex;
  align-items: center;
  gap: 2.5rem;
  border: 1px solid rgba(201, 168, 76, 0.15);
  background: rgba(201, 168, 76, 0.04);
  border-radius: var(--r-xl);
  padding: 3rem 3.5rem;
  flex-wrap: wrap;
}
.cta-seal {
  flex-shrink: 0;
  opacity: 0.7;
}
.cta-content {
  flex: 1;
  min-width: 280px;
}
.cta-content h2 {
  font-family: "Playfair Display", serif;
  font-size: clamp(1.625rem, 3vw, 2.125rem);
  font-weight: 800;
  color: #fff;
  margin-bottom: 0.625rem;
  line-height: 1.2;
}
.cta-content p {
  font-size: 0.9375rem;
  color: rgba(255, 255, 255, 0.5);
  max-width: 420px;
  line-height: 1.75;
}
.cta-actions {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
  flex-shrink: 0;
}

.btn-cta-primary {
  display: inline-flex;
  align-items: center;
  font-family: "DM Sans", sans-serif;
  font-size: 0.9375rem;
  font-weight: 600;
  color: var(--navy-deep);
  background: var(--gold);
  border: 1.5px solid var(--gold);
  border-radius: var(--r-md);
  padding: 0.8rem 1.75rem;
  text-decoration: none;
  transition:
    background 0.15s,
    box-shadow 0.15s;
}
.btn-cta-primary:hover {
  background: var(--gold-light);
  box-shadow: 0 6px 20px rgba(201, 168, 76, 0.35);
}

.btn-cta-outline {
  display: inline-flex;
  align-items: center;
  font-family: "DM Sans", sans-serif;
  font-size: 0.9375rem;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.65);
  background: rgba(255, 255, 255, 0.05);
  border: 1.5px solid rgba(255, 255, 255, 0.1);
  border-radius: var(--r-md);
  padding: 0.8rem 1.75rem;
  text-decoration: none;
  transition:
    background 0.15s,
    color 0.15s;
}
.btn-cta-outline:hover {
  background: rgba(255, 255, 255, 0.09);
  color: rgba(255, 255, 255, 0.9);
}

/* ══ RESPONSIVE ══════════════════════════════════════ */
@media (max-width: 960px) {
  .hero-body {
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 3rem;
  }
  .hero-eyebrow {
    justify-content: center;
  }
  .hero-trust {
    justify-content: center;
  }
  .hero-actions {
    justify-content: center;
  }
  .hero-subtitle {
    margin-left: auto;
    margin-right: auto;
  }
  .stats-inner {
    flex-wrap: nowrap;
    justify-content: space-around;
    padding: 1.25rem 1rem;
  }
  .stat-num {
    font-size: 1.375rem;
  }
  .steps-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  .step-connector {
    display: none;
  }
  .categories-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .cta-inner {
    flex-direction: column;
    align-items: flex-start;
    padding: 2rem;
  }
}
@media (max-width: 600px) {
  .categories-grid {
    grid-template-columns: 1fr;
  }
  .hero-title {
    font-size: 2.75rem;
  }
  .hero-seal {
    width: 176px;
    height: 176px;
  }
  .seal-outer {
    width: 144px;
    height: 144px;
  }
  .seal-mid {
    width: 112px;
    height: 112px;
  }
  .seal-inner {
    width: 84px;
    height: 84px;
  }
  .seal-ring {
    width: 176px;
    height: 176px;
  }
}
</style>
