<template>
  <MainLayout>
    <!-- ── PAGE HERO ─────────────────────────────────── -->
    <section class="page-hero">
      <div class="page-hero-bg-grid" aria-hidden="true"></div>
      <div class="page-hero-glow" aria-hidden="true"></div>
      <div class="page-hero-inner">
        <div class="page-hero-seal" aria-hidden="true">
          <img src="/favicon.png" alt="I-BigkasMo" class="hero-seal-img" />
        </div>
        <div class="page-hero-label">Official Platform</div>
        <h1 class="page-hero-title">About I-BigkasMo</h1>
        <p class="page-hero-sub">
          The official anonymous civic reporting platform of Iriga City,
          Camarines Sur — built to empower citizens and strengthen government
          transparency.
        </p>
      </div>
      <div class="page-hero-fade" aria-hidden="true"></div>
    </section>

    <div class="about-body">
      <!-- ── MISSION ─────────────────────────────────── -->
      <section class="ab-section">
        <div class="container">
          <div class="two-col">
            <div class="two-col-left">
              <div class="section-label">Our Mission</div>
              <h2 class="section-title">Empowering citizens to speak up.</h2>
            </div>
            <div class="two-col-right">
              <p class="prose">
                I-BigkasMo is a digital civic platform that allows any resident
                of Iriga City to submit concerns, track their resolutions, and
                hold local government accountable — safely, securely, and
                without revealing their identity. Reports are routed directly to
                the appropriate city department for review and action.
              </p>
              <p class="prose">
                I-BigkasMo was established to bridge the gap between citizens
                and local government, providing a trusted, accessible channel
                for community feedback that operates around the clock.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- ── KEY FEATURES ───────────────────────────── -->
      <section class="ab-section ab-section--alt">
        <div class="container">
          <div class="section-header-centered">
            <div class="section-label">Platform Features</div>
            <h2 class="section-title">Designed for transparency and trust.</h2>
          </div>
          <div class="features-grid">
            <div
              class="feature-card"
              v-for="feat in features"
              :key="feat.title"
            >
              <div class="feature-icon">
                <component :is="'div'" v-html="feat.icon"></component>
              </div>
              <h3 class="feature-title">{{ feat.title }}</h3>
              <p class="feature-desc">{{ feat.desc }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- ── HOW IT WORKS ───────────────────────────── -->
      <section class="ab-section">
        <div class="container">
          <div class="two-col">
            <div class="two-col-left">
              <div class="section-label">The Process</div>
              <h2 class="section-title">From submission to resolution.</h2>
              <p class="prose" style="margin-top: 1rem">
                Every report submitted through I-BigkasMo follows a structured
                workflow designed to ensure accountability and timely action by
                city departments.
              </p>
            </div>
            <div class="two-col-right">
              <div class="process-list">
                <div
                  class="process-item"
                  v-for="(step, i) in processSteps"
                  :key="i"
                >
                  <div class="process-num">
                    {{ String(i + 1).padStart(2, "0") }}
                  </div>
                  <div class="process-body">
                    <h4 class="process-title">{{ step.title }}</h4>
                    <p class="process-desc">{{ step.desc }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ── WHY USE ────────────────────────────────── -->
      <section class="ab-section ab-section--alt">
        <div class="container">
          <div class="section-header-centered">
            <div class="section-label">Why I-BigkasMo</div>
            <h2 class="section-title">
              Your voice matters. Here's why it's safe.
            </h2>
          </div>
          <div class="why-grid">
            <div class="why-card" v-for="item in whyItems" :key="item.title">
              <div class="why-marker">
                <svg
                  width="13"
                  height="13"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="3"
                  stroke-linecap="round"
                >
                  <polyline points="20 6 9 17 4 12" />
                </svg>
              </div>
              <div>
                <h4 class="why-title">{{ item.title }}</h4>
                <p class="why-desc">{{ item.desc }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ── TEAM ───────────────────────────────────── -->
      <section class="ab-section">
        <div class="container">
          <div class="section-header-centered">
            <div class="section-label">Team &amp; Credits</div>
            <h2 class="section-title">The people behind the platform.</h2>
            <p class="section-desc">
              I-BigkasMo was developed by a dedicated team of professionals
              committed to enhancing civic engagement and government
              transparency in Iriga City.
            </p>
          </div>
          <div class="team-grid">
            <div class="team-card" v-for="member in team" :key="member.role">
              <div class="team-icon-wrap">
                <img
                  v-if="member.image"
                  :src="member.image"
                  :alt="member.role"
                  class="team-member-img"
                />
                <div v-else class="team-icon" v-html="member.svg"></div>
              </div>
              <div class="team-body">
                <h3 class="team-title">{{ member.role }}</h3>
                <div class="team-sub">{{ member.dept }}</div>
                <p class="team-desc">{{ member.desc }}</p>
                <div v-if="member.name" class="team-name">
                  {{ member.name }}
                </div>
                <a
                  v-if="member.facebook"
                  :href="member.facebook"
                  target="_blank"
                  rel="noopener"
                  class="team-facebook"
                  >Visit Facebook</a
                >
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ── CONTACT ────────────────────────────────── -->
      <section class="contact-section">
        <div class="container">
          <div class="contact-inner">
            <div class="contact-icon" aria-hidden="true">
              <svg
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="#C9A84C"
                stroke-width="1.75"
                stroke-linecap="round"
              >
                <rect x="2" y="4" width="20" height="16" rx="2" />
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
              </svg>
            </div>
            <div class="contact-text">
              <h3 class="contact-title">Contact &amp; Support</h3>
              <p class="contact-desc">
                For questions, feedback, or support regarding I-BigkasMo, please
                contact the Iriga City Public Information Office or visit the
                City Hall, Iriga City, Camarines Sur.
              </p>
            </div>
          </div>
        </div>
      </section>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import founderImg from "../assets/649555136_982608391117624_7577704951116458555_n.png";
import projectLeadImg from "../assets/rosalie.png";
import uiUxImg from "../assets/gras.png";
import qaImg from "../assets/injil.png";

const features = [
  {
    title: "No Account Required",
    desc: "Any citizen can submit a report immediately without registration, removing barriers to civic participation.",
    icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/><line x1="18" y1="8" x2="23" y2="13"/><line x1="23" y1="8" x2="18" y2="13"/></svg>`,
  },
  {
    title: "Fully Anonymous",
    desc: "No personal information is collected. Citizens can report freely without fear of identification or retaliation.",
    icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>`,
  },
  {
    title: "Real-Time Tracking",
    desc: "A unique code is issued for every report, enabling citizens to monitor status and progress at any time.",
    icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>`,
  },
  {
    title: "Multiple Categories",
    desc: "Reports span infrastructure, sanitation, public safety, disaster response, corruption, and more.",
    icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>`,
  },
  {
    title: "Departmental Routing",
    desc: "Verified reports are automatically routed to the correct city department for swift and accountable action.",
    icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>`,
  },
  {
    title: "24 / 7 Availability",
    desc: "The platform is accessible at any hour, ensuring citizens can report issues as soon as they arise.",
    icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>`,
  },
];

const processSteps = [
  {
    title: "Submit your report",
    desc: "Describe the issue and attach optional photos or videos as evidence. No personal information is collected.",
  },
  {
    title: "Receive a tracking code",
    desc: "A unique alphanumeric code is issued immediately so you can monitor your report at any time.",
  },
  {
    title: "Administrative review",
    desc: "City administrators verify the details and route the report to the appropriate department.",
  },
  {
    title: "Department action",
    desc: "The assigned department investigates the concern and takes the appropriate corrective action.",
  },
  {
    title: "Resolution & closure",
    desc: "The report is marked resolved. Citizens can confirm the outcome using their tracking code.",
  },
];

const whyItems = [
  {
    title: "Promotes government accountability",
    desc: "Every submitted report creates an official record that city departments are obligated to address.",
  },
  {
    title: "Protects citizen privacy",
    desc: "The platform is architected from the ground up to ensure no identifying information is stored or shared.",
  },
  {
    title: "Strengthens community engagement",
    desc: "Citizens become active participants in shaping the quality of public services in Iriga City.",
  },
  {
    title: "Speeds up issue resolution",
    desc: "Direct routing to the right department eliminates bureaucratic delays and accelerates response times.",
  },
];

const iconStroke = (path) =>
  `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">${path}</svg>`;

const team = [
  {
    role: "Founder & Main Author",
    dept: "Vision & Leadership",
    desc: "The visionary and founder of I-BigkasMo, dedicated to creating a transparent and accountable platform for civic engagement in Iriga City.",
    image: founderImg,
    name: "BELLA CERENO",
    facebook: "https://www.facebook.com/pcpt.bella.cereno",
  },
  {
    role: "Project Lead",
    dept: "System Architecture & Strategy",
    desc: "Responsible for overall project direction, technical strategy, and implementation oversight.",
    image: projectLeadImg,
    name: "ROSALIE NACARIO",
    facebook: "https://www.facebook.com/brixyx03",
  },
  {
    role: "UI / UX Designer",
    dept: "Design & User Experience",
    desc: "Crafts interface design, interaction flows, and accessibility standards across the platform.",
    image: uiUxImg,
    name: "GRAZELA KHRYSTAL FROYALDE",
    facebook: "https://www.facebook.com/share/1DdW3pUGj2/",
  },

  {
    role: "Quality Assurance",
    dept: "Testing & Optimization",
    desc: "Verifies platform reliability, cross-device compatibility, and overall performance under load.",
    image: qaImg,
    name: "ANGELINE ESCURO",
    facebook: "https://www.facebook.com/angeline.escuro.9",
  },
];
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap");

/* ── Tokens ──────────────────────────────────────────── */
.page-hero,
.about-body {
  --navy: #0b2545;
  --navy-deep: #060f1e;
  --gold: #c9a84c;
  --gold-light: #e8c97a;
  --gold-dim: rgba(201, 168, 76, 0.12);
  --gold-border: rgba(201, 168, 76, 0.28);
  --white: #ffffff;
  --paper: #f9f8f5;
  --ink: #16213e;
  --ink-2: #4a5568;
  --ink-3: #8a93a8;
  --border: #e5e7eb;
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

.page-hero-bg-grid {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(255, 255, 255, 0.016) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.016) 1px, transparent 1px);
  background-size: 44px 44px;
  pointer-events: none;
}

.page-hero-glow {
  position: absolute;
  top: -150px;
  left: 50%;
  transform: translateX(-50%);
  width: 600px;
  height: 400px;
  border-radius: 50%;
  background: radial-gradient(
    ellipse,
    rgba(26, 78, 170, 0.25) 0%,
    transparent 70%
  );
  pointer-events: none;
}

.page-hero-inner {
  position: relative;
  z-index: 2;
  max-width: 780px;
  margin: 0 auto;
  padding: 4rem 2rem 4.5rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

.page-hero-seal {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background: rgba(201, 168, 76, 0.08);
  border: 1.5px solid rgba(201, 168, 76, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.5rem;
}

.hero-seal-img {
  width: 52px;
  height: 52px;
  object-fit: contain;
}

.page-hero-label {
  font-size: 0.6875rem;
  font-weight: 600;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 1rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
.page-hero-label::before,
.page-hero-label::after {
  content: "";
  display: inline-block;
  width: 20px;
  height: 1.5px;
  background: var(--gold);
}

.page-hero-title {
  font-family: "Playfair Display", serif;
  font-size: clamp(2.25rem, 5vw, 3.5rem);
  font-weight: 800;
  color: #fff;
  letter-spacing: -0.02em;
  line-height: 1.12;
  margin-bottom: 1.125rem;
}

.page-hero-sub {
  font-size: 1rem;
  font-weight: 300;
  color: rgba(255, 255, 255, 0.5);
  line-height: 1.8;
  max-width: 620px;
}

.page-hero-fade {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 80px;
  background: linear-gradient(to bottom, transparent, #f9f8f5);
  pointer-events: none;
}

/* ── BODY ──────────────────────────────────────────── */
.about-body {
  background: var(--paper);
  font-family: "DM Sans", sans-serif;
}
.ab-section {
  padding: 5rem 0;
  background: var(--white);
}
.ab-section--alt {
  background: var(--paper);
}

/* Section labels */
.section-label {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.6875rem;
  font-weight: 600;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 0.875rem;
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
  font-size: clamp(1.625rem, 3vw, 2.125rem);
  font-weight: 800;
  color: var(--ink);
  line-height: 1.22;
  letter-spacing: -0.015em;
  margin-bottom: 0.875rem;
}

.section-desc {
  font-size: 0.9375rem;
  color: var(--ink-3);
  line-height: 1.75;
  max-width: 560px;
  margin: 0 auto;
}

.section-header-centered {
  text-align: center;
  margin-bottom: 3rem;
}
.section-header-centered .section-label {
  justify-content: center;
}
.section-header-centered .section-label::before {
  display: none;
}
.section-header-centered .section-label::after {
  content: "";
  display: inline-block;
  width: 18px;
  height: 1.5px;
  background: var(--gold);
}

/* ── TWO-COL ─────────────────────────────────────── */
.two-col {
  display: grid;
  grid-template-columns: 340px 1fr;
  gap: 5rem;
  align-items: start;
}
.prose {
  font-size: 0.9375rem;
  color: var(--ink-2);
  line-height: 1.85;
  margin-bottom: 1.125rem;
}
.prose:last-child {
  margin-bottom: 0;
}

/* ── FEATURES ────────────────────────────────────── */
.features-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.25rem;
}

.feature-card {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  padding: 1.875rem;
  transition:
    box-shadow 0.2s,
    transform 0.2s,
    border-color 0.2s;
}
.feature-card:hover {
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
  transform: translateY(-2px);
  border-color: var(--gold-border);
}

.feature-icon {
  width: 44px;
  height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--gold-dim);
  border-radius: var(--r-md);
  color: var(--gold);
  margin-bottom: 1.125rem;
}
.feature-title {
  font-family: "Playfair Display", serif;
  font-size: 1rem;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 0.5rem;
}
.feature-desc {
  font-size: 0.875rem;
  color: var(--ink-3);
  line-height: 1.7;
}

/* ── PROCESS ─────────────────────────────────────── */
.process-list {
  display: flex;
  flex-direction: column;
  gap: 0;
}

.process-item {
  display: flex;
  gap: 1.5rem;
  align-items: flex-start;
  padding: 1.375rem 0;
  border-bottom: 1px solid var(--border);
}
.process-item:last-child {
  border-bottom: none;
}

.process-num {
  font-family: "Playfair Display", serif;
  font-size: 1.375rem;
  font-weight: 800;
  color: var(--gold);
  letter-spacing: -0.02em;
  line-height: 1;
  flex-shrink: 0;
  min-width: 2.5rem;
  padding-top: 0.1rem;
}
.process-title {
  font-size: 0.9375rem;
  font-weight: 600;
  color: var(--ink);
  margin-bottom: 0.3rem;
}
.process-desc {
  font-size: 0.875rem;
  color: var(--ink-3);
  line-height: 1.7;
}

/* ── WHY ─────────────────────────────────────────── */
.why-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.25rem;
}

.why-card {
  display: flex;
  gap: 1.125rem;
  align-items: flex-start;
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  padding: 1.625rem;
}
.why-marker {
  width: 30px;
  height: 30px;
  flex-shrink: 0;
  background: var(--gold-dim);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--gold);
}
.why-title {
  font-size: 0.9375rem;
  font-weight: 600;
  color: var(--ink);
  margin-bottom: 0.35rem;
}
.why-desc {
  font-size: 0.875rem;
  color: var(--ink-3);
  line-height: 1.7;
}

/* ── TEAM ────────────────────────────────────────── */
.team-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
}

.team-grid .team-card:first-child {
  grid-column: 1 / -1;
  max-width: 420px;
  margin: 0 auto -0.25rem auto;
}

.team-card {
  position: relative;
  background:
    linear-gradient(var(--white), var(--white)) padding-box,
    linear-gradient(
        135deg,
        rgba(201, 168, 76, 0.55),
        rgba(15, 48, 96, 0.28),
        rgba(201, 168, 76, 0.55)
      )
      border-box;
  border: 1.5px solid transparent;
  border-radius: var(--r-lg);
  overflow: hidden;
  transition:
    box-shadow 0.2s,
    transform 0.2s,
    background 0.2s;
}
.team-card:hover {
  box-shadow: 0 14px 34px rgba(0, 0, 0, 0.1);
  transform: translateY(-2px);
  background:
    linear-gradient(var(--white), var(--white)) padding-box,
    linear-gradient(
        135deg,
        rgba(232, 201, 122, 0.75),
        rgba(15, 48, 96, 0.34),
        rgba(232, 201, 122, 0.75)
      )
      border-box;
}

.team-icon-wrap {
  background: linear-gradient(135deg, var(--navy-deep) 0%, #0f3060 100%);
  padding: 1.75rem;
  display: flex;
  align-items: center;
  justify-content: center;
  border-bottom: 1px solid rgba(201, 168, 76, 0.15);
  overflow: hidden;
}
.team-icon {
  color: var(--gold);
  display: flex;
  align-items: center;
  justify-content: center;
}
.team-member-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.team-body {
  padding: 1.5rem;
}
.team-title {
  font-family: "Playfair Display", serif;
  font-size: 1rem;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 0.35rem;
}
.team-sub {
  font-size: 0.725rem;
  font-weight: 600;
  letter-spacing: 0.07em;
  text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 0.75rem;
}
.team-desc {
  font-size: 0.8375rem;
  color: var(--ink-3);
  line-height: 1.65;
  margin-bottom: 0.75rem;
}
.team-name {
  font-size: 0.8125rem;
  font-weight: 600;
  color: var(--ink);
  margin-bottom: 0.5rem;
}
.team-facebook {
  display: inline-block;
  font-size: 0.75rem;
  font-weight: 600;
  color: var(--gold);
  text-decoration: none;
  border-bottom: 1px solid var(--gold);
  transition: color 0.2s;
}
.team-facebook:hover {
  color: var(--gold-light);
  border-bottom-color: var(--gold-light);
}

/* ── CONTACT ─────────────────────────────────────── */
.contact-section {
  background: var(--navy-deep);
  padding: 4rem 0;
}

.contact-inner {
  display: flex;
  gap: 2rem;
  align-items: center;
  background: rgba(201, 168, 76, 0.05);
  border: 1px solid rgba(201, 168, 76, 0.15);
  border-radius: var(--r-xl);
  padding: 2.5rem 3rem;
}
.contact-icon {
  width: 60px;
  height: 60px;
  flex-shrink: 0;
  background: rgba(201, 168, 76, 0.1);
  border: 1px solid rgba(201, 168, 76, 0.25);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}
.contact-title {
  font-family: "Playfair Display", serif;
  font-size: 1.375rem;
  font-weight: 800;
  color: #fff;
  margin-bottom: 0.5rem;
}
.contact-desc {
  font-size: 0.9rem;
  color: rgba(255, 255, 255, 0.5);
  line-height: 1.75;
  max-width: 560px;
}

/* ── RESPONSIVE ──────────────────────────────────── */
@media (max-width: 960px) {
  .two-col {
    grid-template-columns: 1fr;
    gap: 2.5rem;
  }
  .features-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .team-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .team-grid .team-card:first-child {
    grid-column: 1 / -1;
  }
}

@media (max-width: 640px) {
  .ab-section {
    padding: 3.5rem 0;
  }
  .features-grid {
    grid-template-columns: 1fr;
  }
  .why-grid {
    grid-template-columns: 1fr;
  }
  .team-grid {
    grid-template-columns: 1fr;
  }
  .contact-inner {
    flex-direction: column;
    padding: 2rem 1.5rem;
    text-align: center;
  }
}
</style>
