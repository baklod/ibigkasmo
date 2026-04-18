<template>
  <div class="app">
    <!-- Navigation -->
    <header class="header" :class="{ 'header--scrolled': scrolled }">
      <div class="container header-inner">
        <!-- Brand -->
        <Link :href="route('home')" class="brand">
          <div class="brand-mark">
            <img src="/favicon.png" alt="E-BigkasMo Logo" class="brand-logo" />
          </div>
          <div class="brand-text">
            <span class="brand-name">I-BigkasMo</span>
            <span class="brand-sub">Iriga City</span>
          </div>
        </Link>

        <!-- Desktop Nav -->
        <nav class="nav-desktop" aria-label="Main navigation">
          <Link
            :href="route('home')"
            class="nav-link"
            :class="{ 'nav-link--active': $page.url === '/' }"
            >Home</Link
          >
          <Link
            :href="route('report.create')"
            class="nav-link"
            :class="{ 'nav-link--active': $page.url.startsWith('/report') }"
            >Report Issue</Link
          >
          <Link
            :href="route('report.track')"
            class="nav-link"
            :class="{ 'nav-link--active': $page.url.startsWith('/track') }"
            >Track Report</Link
          >
          <Link
            :href="route('about')"
            class="nav-link"
            :class="{ 'nav-link--active': $page.url.startsWith('/about') }"
            >About</Link
          >
          <Link
            :href="route('transparency')"
            class="nav-link"
            :class="{
              'nav-link--active': $page.url.startsWith('/transparency'),
            }"
            >Transparency</Link
          >
          <Link
            :href="route('forum.index')"
            class="nav-link"
            :class="{ 'nav-link--active': $page.url.startsWith('/forum') }"
            >Forum</Link
          >
        </nav>

        <!-- Right actions -->
        <div class="header-actions">
          <Link :href="route('admin.login')" class="btn-admin">
            <svg
              width="15"
              height="15"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.25"
              stroke-linecap="round"
            >
              <path
                d="M15.75 9V5.75A2.75 2.75 0 0 0 13 3H6.75A2.75 2.75 0 0 0 4 5.75v12.5A2.75 2.75 0 0 0 6.75 21H13a2.75 2.75 0 0 0 2.75-2.75V15"
              />
              <path d="M19 12l-4-4m0 0l4-4m-4 4h8" />
            </svg>
            Admin
          </Link>

          <!-- Mobile toggle -->
          <button
            class="nav-toggle"
            @click="menuOpen = !menuOpen"
            :aria-expanded="menuOpen"
            aria-label="Toggle menu"
          >
            <span
              class="toggle-line"
              :class="{ 'toggle-line--top-open': menuOpen }"
            ></span>
            <span
              class="toggle-line"
              :class="{ 'toggle-line--mid-open': menuOpen }"
            ></span>
            <span
              class="toggle-line"
              :class="{ 'toggle-line--bot-open': menuOpen }"
            ></span>
          </button>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div class="nav-mobile" :class="{ 'nav-mobile--open': menuOpen }">
        <div class="container">
          <nav class="nav-mobile-links">
            <Link
              :href="route('home')"
              class="nav-mobile-link"
              :class="{ 'nav-mobile-link--active': $page.url === '/' }"
              @click="menuOpen = false"
              >Home</Link
            >
            <Link
              :href="route('report.create')"
              class="nav-mobile-link"
              :class="{
                'nav-mobile-link--active': $page.url.startsWith('/report'),
              }"
              @click="menuOpen = false"
              >Report Issue</Link
            >
            <Link
              :href="route('report.track')"
              class="nav-mobile-link"
              :class="{
                'nav-mobile-link--active': $page.url.startsWith('/track'),
              }"
              @click="menuOpen = false"
              >Track Report</Link
            >
            <Link
              :href="route('about')"
              class="nav-mobile-link"
              :class="{
                'nav-mobile-link--active': $page.url.startsWith('/about'),
              }"
              @click="menuOpen = false"
              >About</Link
            >
            <Link
              :href="route('transparency')"
              class="nav-mobile-link"
              :class="{
                'nav-mobile-link--active':
                  $page.url.startsWith('/transparency'),
              }"
              @click="menuOpen = false"
              >Transparency</Link
            >
            <Link
              :href="route('forum.index')"
              class="nav-mobile-link"
              :class="{ 'nav-mobile-link--active': $page.url.startsWith('/forum') }"
              @click="menuOpen = false"
              >Forum</Link
            >
            <Link
              :href="route('admin.login')"
              class="nav-mobile-link nav-mobile-link--admin"
              @click="menuOpen = false"
            >
              <svg
                width="15"
                height="15"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2.25"
                stroke-linecap="round"
              >
                <path
                  d="M15.75 9V5.75A2.75 2.75 0 0 0 13 3H6.75A2.75 2.75 0 0 0 4 5.75v12.5A2.75 2.75 0 0 0 6.75 21H13a2.75 2.75 0 0 0 2.75-2.75V15"
                />
                <path d="M19 12l-4-4m0 0l4-4m-4 4h8" />
              </svg>
              Admin Login
            </Link>
          </nav>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main>
      <slot />
    </main>

    <!-- Developer Modal -->
    <div
      v-if="developerModalOpen"
      class="modal-overlay"
      @click="developerModalOpen = false"
    >
      <div class="modal-content" @click.stop>
        <button class="modal-close" @click="developerModalOpen = false">
          <svg
            width="20"
            height="20"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.5"
            stroke-linecap="round"
          >
            <line x1="18" y1="6" x2="6" y2="18" />
            <line x1="6" y1="6" x2="18" y2="18" />
          </svg>
        </button>
        <div class="developer-header">
          <img
            :src="programmerImage"
            alt="John Lloyd Blanquera"
            class="developer-avatar-image"
          />
          <h2>John Lloyd Blanquera</h2>
          <p class="developer-role-large">Programmer</p>
        </div>
        <div class="developer-info">
          <p>
            Passionate developer dedicated to building secure and efficient
            solutions for I-BigkasMo. Committed to empowering citizens through
            technology.
          </p>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
      <div class="container">
        <div class="footer-top">
          <!-- Brand col -->
          <div class="footer-brand-col">
            <div class="footer-brand">
              <div class="brand-mark brand-mark--sm">
                <img
                  src="/favicon.png"
                  alt="I-BigkasMo Logo"
                  class="brand-logo"
                />
              </div>
              <span class="footer-brand-name">I-BigkasMo</span>
            </div>
            <p class="footer-tagline">
              A safe and anonymous platform for Iriga City citizens to report
              issues, raise concerns, and help build a stronger community.
            </p>
            <div class="footer-privacy-box">
              <div class="privacy-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>100% Anonymous</span>
              </div>
              <div class="privacy-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="m4.93 4.93 14.14 14.14"/></svg>
                <span>No Personal Data Collected</span>
              </div>
            </div>
          </div>

          <!-- Links -->
          <div class="footer-col">
            <h5 class="footer-col-title">Navigate</h5>
            <ul class="footer-link-list">
              <li><Link :href="route('home')">Home</Link></li>
              <li>
                <Link :href="route('report.create')">Report an Issue</Link>
              </li>
              <li>
                <Link :href="route('report.track')">Track My Report</Link>
              </li>
              <li><Link :href="route('transparency')">Transparency</Link></li>
            </ul>
          </div>

          <div class="footer-col">
            <h5 class="footer-col-title">Categories</h5>
            <ul class="footer-link-list">
              <li><a href="#">Infrastructure</a></li>
              <li><a href="#">Garbage &amp; Sanitation</a></li>
              <li><a href="#">Disaster &amp; Flooding</a></li>
              <li><a href="#">Public Safety</a></li>
              <li><a href="#">Corruption</a></li>
            </ul>
          </div>

          <div class="footer-col">
            <h5 class="footer-col-title">Contact</h5>
            <ul class="footer-contact-list">
              <li>
                <svg
                  width="14"
                  height="14"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                >
                  <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                  <circle cx="12" cy="10" r="3" />
                </svg>
                Iriga City, Camarines Sur, Philippines
              </li>
              <li>
                <svg
                  width="14"
                  height="14"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                >
                  <path
                    d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"
                  />
                  <polyline points="22,6 12,13 2,6" />
                </svg>
                <a href="mailto:support@ebigkasmo.gov.ph"
                  >support@ebigkasmo.gov.ph</a
                >
              </li>
              <li>
                <svg
                  width="14"
                  height="14"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                >
                  <path
                    d="M22 16.92v3a2.07 2.07 0 0 1-2.23 2A19.79 19.79 0 0 1 3.21 5.23a2.07 2.07 0 0 1 2-2h3a2.07 2.07 0 0 1 2.09 1.55c.13.68.27 1.34.42 1.98a2.07 2.07 0 0 1-.45 1.87L9.91 10a16.05 16.05 0 0 0 .86 3.94l2.28-1a2.07 2.07 0 0 1 1.95.45z"
                  />
                </svg>
                <a href="tel:+639194199816">+63 (919) 419-9816</a>
              </li>
              <li>
                <svg
                  width="14"
                  height="14"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                >
                  <path
                    d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"
                  />
                </svg>
                <a
                  href="https://www.facebook.com/pcpt.bella.cereno"
                  target="_blank"
                  rel="noopener"
                  >Pcpt Bella Cereno</a
                >
              </li>
            </ul>
          </div>
        </div>

        <div class="footer-bottom">
          <div class="footer-bottom-left">
            <p class="footer-copy">
              &copy; {{ currentYear }} I-BigkasMo — Iriga City. All rights
              reserved.
            </p>
            <p class="footer-motto">Speak up. Stay anonymous. Create change.</p>
          </div>
          <button
            @click="developerModalOpen = true"
            class="footer-developers-link"
          >
            <svg
              width="14"
              height="14"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <path
                d="M20 21H4a2 2 0 0 1-2-2v-9a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2z"
              />
              <polyline points="2 21 22 21" />
            </svg>
            Developers
          </button>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from "vue";
import { Link } from "@inertiajs/vue3";
import programmerImage from "../assets/programmer.png";

const menuOpen = ref(false);
const scrolled = ref(false);
const developerModalOpen = ref(false);
const currentYear = new Date().getFullYear();
let presenceIntervalId;

function handleScroll() {
  scrolled.value = window.scrollY > 16;
}

function getDeviceId() {
  const key = "presence_device_id";
  const existing = window.localStorage.getItem(key);
  if (existing) return existing;
  const id =
    window.crypto && typeof window.crypto.randomUUID === "function"
      ? window.crypto.randomUUID()
      : `${Date.now()}-${Math.random().toString(16).slice(2)}`;
  window.localStorage.setItem(key, id);
  return id;
}

async function pingPresence() {
  const device = getDeviceId();
  try {
    await window.axios.get(route("presence.ping"), { params: { device } });
  } catch {
  }
}

onMounted(() => {
  window.addEventListener("scroll", handleScroll, { passive: true });
  pingPresence();
  presenceIntervalId = window.setInterval(pingPresence, 30000);
});

onUnmounted(() => {
  window.removeEventListener("scroll", handleScroll);
  if (presenceIntervalId) window.clearInterval(presenceIntervalId);
});
</script>

<style>
/* ─── Tokens ──────────────────────────────────────────────── */
:root {
  --primary: #0f5fd7;
  --ink: #111827;
  --ink-muted: #6b7280;
  --border: #e5e7eb;
  --surface: #ffffff;
  --surface-alt: #f7f8fa;
  --radius-md: 10px;
  --shadow-nav: 0 1px 0 #e5e7eb;
  --shadow-scrolled: 0 4px 16px rgba(0, 0, 0, 0.07);
}

/* ─── Header ──────────────────────────────────────────────── */
.header {
  position: sticky;
  top: 0;
  z-index: 100;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  box-shadow: var(--shadow-nav);
  transition: box-shadow 0.2s;
}
.header--scrolled {
  box-shadow: var(--shadow-scrolled);
}
.header-inner {
  display: flex;
  align-items: center;
  gap: 2rem;
  height: 64px;
}
.container {
  max-width: 1100px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

/* ─── Brand ───────────────────────────────────────────────── */
.brand {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  text-decoration: none;
  flex-shrink: 0;
}
.brand-mark {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
}
.brand-logo {
  width: 100%;
  height: 100%;
  object-fit: contain;
}
.brand-text {
  display: flex;
  flex-direction: column;
  line-height: 1;
}
.brand-name {
  font-size: 1rem;
  font-weight: 800;
  color: var(--ink);
  letter-spacing: -0.02em;
}
.brand-sub {
  font-size: 0.68rem;
  font-weight: 500;
  color: var(--ink-muted);
  letter-spacing: 0.02em;
  margin-top: 2px;
}

/* ─── Desktop nav ─────────────────────────────────────────── */
.nav-desktop {
  display: flex;
  align-items: center;
  gap: 0.25rem;
  flex: 1;
  margin-left: 0.5rem;
}
.nav-link {
  font-size: 0.875rem;
  font-weight: 500;
  color: var(--ink-muted);
  text-decoration: none;
  padding: 0.45rem 0.75rem;
  border-radius: var(--radius-md);
  transition:
    color 0.15s,
    background 0.15s;
}
.nav-link:hover {
  color: var(--ink);
  background: var(--surface-alt);
}
.nav-link--active {
  color: var(--primary);
  background: #ebf2fe;
}

/* ─── Header actions ──────────────────────────────────────── */
.header-actions {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-left: auto;
}
.btn-admin {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--ink);
  text-decoration: none;
  background: var(--surface);
  border: 1.5px solid var(--border);
  border-radius: var(--radius-md);
  padding: 0.45rem 1rem;
  transition:
    background 0.15s,
    border-color 0.15s;
}
.btn-admin:hover {
  background: var(--surface-alt);
  border-color: #d1d5db;
}

/* ─── Mobile toggle ───────────────────────────────────────── */
.nav-toggle {
  display: none;
  flex-direction: column;
  gap: 5px;
  background: none;
  border: none;
  cursor: pointer;
  padding: 0.5rem;
  border-radius: var(--radius-md);
}
.nav-toggle:hover {
  background: var(--surface-alt);
}
.toggle-line {
  display: block;
  width: 20px;
  height: 1.75px;
  background: var(--ink);
  border-radius: 2px;
  transform-origin: center;
  transition:
    transform 0.2s,
    opacity 0.2s;
}
.toggle-line--top-open {
  transform: translateY(6.75px) rotate(45deg);
}
.toggle-line--mid-open {
  opacity: 0;
}
.toggle-line--bot-open {
  transform: translateY(-6.75px) rotate(-45deg);
}

/* ─── Mobile menu ─────────────────────────────────────────── */
.nav-mobile {
  display: none;
  overflow: hidden;
  max-height: 0;
  transition:
    max-height 0.25s ease,
    padding 0.25s;
  border-top: 1px solid var(--border);
  background: var(--surface);
}
.nav-mobile--open {
  max-height: 360px;
  padding: 0.5rem 0 1rem;
}
.nav-mobile-links {
  display: flex;
  flex-direction: column;
  gap: 0.125rem;
}
.nav-mobile-link {
  font-size: 0.9375rem;
  font-weight: 500;
  color: var(--ink-muted);
  text-decoration: none;
  padding: 0.65rem 0.75rem;
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  gap: 0.5rem;
  transition:
    color 0.15s,
    background 0.15s;
}
.nav-mobile-link:hover,
.nav-mobile-link--active {
  color: var(--ink);
  background: var(--surface-alt);
}
.nav-mobile-link--admin {
  margin-top: 0.5rem;
  color: var(--primary);
  border-top: 1px solid var(--border);
  padding-top: 0.875rem;
  border-radius: 0;
}

/* ─── Footer ──────────────────────────────────────────────── */
.footer {
  background: #0a1628;
  padding: 4rem 0 0;
}
.footer-top {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 3rem;
  padding-bottom: 3rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

/* Brand col */
.footer-brand {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  margin-bottom: 1rem;
}
.brand-mark--sm {
  display: flex;
}
.footer-brand-name {
  font-size: 1rem;
  font-weight: 800;
  color: #ffffff;
  letter-spacing: -0.02em;
}
.footer-tagline {
  font-size: 0.875rem;
  color: rgba(255, 255, 255, 0.5);
  line-height: 1.7;
  margin: 0 0 1.25rem;
  max-width: 280px;
}
.footer-privacy-box {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  margin-top: 1.5rem;
}
.privacy-item {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  font-size: 0.75rem;
  font-weight: 600;
  color: #4ade80;
  background: rgba(74, 222, 128, 0.08);
  border: 1px solid rgba(74, 222, 128, 0.15);
  padding: 0.5rem 0.875rem;
  border-radius: 8px;
  width: fit-content;
}
.privacy-item svg {
  flex-shrink: 0;
}

/* Link columns */
.footer-col-title {
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.35);
  margin: 0 0 1rem;
}
.footer-link-list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 0.625rem;
}
.footer-link-list li a,
.footer-link-list li a:visited {
  font-size: 0.875rem;
  color: rgba(255, 255, 255, 0.55);
  text-decoration: none;
  transition: color 0.15s;
}
.footer-link-list li a:hover {
  color: rgba(255, 255, 255, 0.9);
}

/* Contact column */
.footer-contact-list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}
.footer-contact-list li {
  display: flex;
  align-items: flex-start;
  gap: 0.5rem;
  font-size: 0.875rem;
  color: rgba(255, 255, 255, 0.55);
  line-height: 1.5;
}
.footer-contact-list li svg {
  flex-shrink: 0;
  margin-top: 2px;
  opacity: 0.6;
}
.footer-contact-list li a {
  color: rgba(255, 255, 255, 0.55);
  text-decoration: none;
  transition: color 0.15s;
}
.footer-contact-list li a:hover {
  color: rgba(255, 255, 255, 0.9);
}

/* Bottom bar */
.footer-bottom {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.25rem 0;
  flex-wrap: wrap;
  gap: 1rem;
}
.footer-bottom-left {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  flex-grow: 1;
  flex-wrap: wrap;
}
.footer-copy {
  font-size: 0.8rem;
  color: rgba(255, 255, 255, 0.3);
  margin: 0;
}
.footer-motto {
  font-size: 0.8rem;
  color: rgba(255, 255, 255, 0.25);
  font-style: italic;
  margin: 0;
}
.footer-developers-link {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.8rem;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.55);
  text-decoration: none;
  padding: 0.35rem 0.75rem;
  border: 1px solid rgba(255, 255, 255, 0.15);
  border-radius: 6px;
  background: none;
  cursor: pointer;
  transition:
    color 0.15s,
    border-color 0.15s,
    background 0.15s;
}
.footer-developers-link:hover {
  color: rgba(255, 255, 255, 0.9);
  border-color: rgba(255, 255, 255, 0.3);
  background: rgba(255, 255, 255, 0.05);
}

/* ─── Modal styles ──────────────────────────────────────── */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 1rem;
  animation: fade-in 0.2s ease;
}

@keyframes fade-in {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.modal-content {
  background: white;
  border-radius: 12px;
  max-width: 450px;
  width: 100%;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  position: relative;
  overflow: hidden;
  animation: slide-up 0.3s ease;
}

@keyframes slide-up {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.modal-close {
  position: absolute;
  top: 1rem;
  right: 1rem;
  background: rgba(255, 255, 255, 0.9);
  border: none;
  cursor: pointer;
  color: #0f2d5e;
  transition: all 0.15s;
  padding: 0.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 8px;
  z-index: 10;
}

.modal-close:hover {
  background: white;
  color: #0f2d5e;
}

.developer-header {
  background: linear-gradient(135deg, #051127 0%, #0d2449 100%);
  padding: 3rem 2rem 2rem;
  text-align: center;
  color: white;
}

.developer-avatar-large {
  width: 90px;
  height: 90px;
  background: rgba(255, 255, 255, 0.2);
  border: 3px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 800;
  font-size: 1.875rem;
  margin: 0 auto 1rem;
  backdrop-filter: blur(10px);
}

.developer-avatar-image {
  width: 110px;
  height: 110px;
  object-fit: cover;
  border-radius: 50%;
  border: 4px solid rgba(255, 255, 255, 0.3);
  margin: 0 auto 1rem;
  display: block;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
}

.developer-header h2 {
  font-size: 1.875rem;
  font-weight: 800;
  color: white;
  margin: 0 0 0.5rem 0;
  letter-spacing: -0.02em;
}

.developer-role-large {
  font-size: 0.95rem;
  color: rgba(255, 255, 255, 0.85);
  margin: 0;
  font-weight: 600;
  letter-spacing: 0.05em;
  text-transform: uppercase;
}

.developer-info {
  padding: 2rem;
}

.developer-info p {
  font-size: 0.9rem;
  color: #4a5568;
  line-height: 1.8;
  margin: 0;
  text-align: center;
}

/* ─── Responsive ──────────────────────────────────────────── */
@media (max-width: 900px) {
  .nav-desktop {
    display: none !important;
  }
  .nav-toggle {
    display: flex !important;
    z-index: 110;
  }
  .nav-mobile {
    display: block !important;
  }

  .header-actions .btn-admin {
    display: none !important;
  }

  .nav-mobile-link--admin {
    display: none !important;
  }

  .footer-top {
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
  }
  .footer-brand-col {
    grid-column: span 2;
  }
}
@media (max-width: 600px) {
  .footer-top {
    grid-template-columns: 1fr;
    gap: 2rem;
  }
  .footer-brand-col {
    grid-column: span 1;
  }
  .footer-bottom {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }
  .footer-bottom-left {
    flex-direction: column;
    align-items: flex-start;
    width: 100%;
  }
}
</style>
