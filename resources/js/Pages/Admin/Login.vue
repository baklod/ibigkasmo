<template>
  <div class="login-page">
    <!-- Left panel -->
    <aside class="panel-left" aria-hidden="true">
      <div class="panel-texture"></div>
      <div class="panel-inner">
        <header class="panel-header">
          <div class="brand">
            <div class="brand-mark">
              <img
                src="/favicon.png"
                alt="I-BigkasMo Logo"
                class="brand-logo"
              />
            </div>
            <span class="brand-name">I-BigkasMo</span>
          </div>
          <div class="badge">Admin Portal</div>
        </header>

        <div class="panel-hero">
          <p class="panel-eyebrow">Iriga City Government</p>
          <h1 class="panel-headline">
            Efficient.<br />Transparent.<br />Responsive.
          </h1>
          <p class="panel-desc">
            Empowering city departments to resolve community concerns with
            speed, accountability, and care.
          </p>
        </div>

        <div class="panel-metrics">
          <div class="metric">
            <span class="metric-val">100%</span>
            <span class="metric-key">Anonymous</span>
          </div>
          <div class="metric-sep"></div>
          <div class="metric">
            <span class="metric-val">5+</span>
            <span class="metric-key">Departments</span>
          </div>
          <div class="metric-sep"></div>
          <div class="metric">
            <span class="metric-val">24/7</span>
            <span class="metric-key">Available</span>
          </div>
        </div>

        <footer class="panel-footer">
          <div class="footer-line"></div>
          <span>Iriga City, Camarines Sur — Philippines</span>
        </footer>
      </div>
    </aside>

    <!-- Right panel: form -->
    <main class="panel-right">
      <div class="form-container">
        <!-- Mobile brand -->
        <div class="mobile-brand">
          <div class="brand-mark brand-mark--dark">
            <img src="/favicon.png" alt="I-BigkasMo Logo" class="brand-logo" />
          </div>
          <span class="mobile-brand-name">I-BigkasMo</span>
        </div>

        <div class="form-head">
          <div class="form-overline">Secure Access</div>
          <h2 class="form-title">Sign in to your account</h2>
          <p class="form-sub">
            Authorized personnel only. All sessions are logged.
          </p>
        </div>

        <!-- Auth error -->
        <div v-if="form.errors.auth" class="alert-error" role="alert">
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
          <span>{{ form.errors.auth }}</span>
        </div>

        <form @submit.prevent="submit" novalidate>
          <div class="field-group">
            <!-- Email -->
            <div class="field">
              <label class="field-label" for="email">Email Address</label>
              <div
                class="input-shell"
                :class="{ 'input-shell--error': form.errors.auth }"
              >
                <span class="input-pfx">
                  <svg
                    width="14"
                    height="14"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                  >
                    <rect x="2" y="4" width="20" height="16" rx="2" />
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                  </svg>
                </span>
                <input
                  id="email"
                  type="email"
                  v-model="form.email"
                  class="field-input"
                  placeholder="your.email@example.com"
                  required
                  autofocus
                  autocomplete="email"
                />
              </div>
            </div>

            <!-- Password -->
            <div class="field">
              <label class="field-label" for="password">Password</label>
              <div
                class="input-shell"
                :class="{ 'input-shell--error': form.errors.auth }"
              >
                <span class="input-pfx">
                  <svg
                    width="14"
                    height="14"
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
                  id="password"
                  :type="showPassword ? 'text' : 'password'"
                  v-model="form.password"
                  class="field-input"
                  placeholder="Enter your password"
                  required
                  autocomplete="current-password"
                />
                <button
                  type="button"
                  class="toggle-vis"
                  @click="showPassword = !showPassword"
                  :aria-label="showPassword ? 'Hide password' : 'Show password'"
                >
                  <svg
                    v-if="!showPassword"
                    width="14"
                    height="14"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                  >
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                  <svg
                    v-else
                    width="14"
                    height="14"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                  >
                    <path
                      d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"
                    />
                    <line x1="1" y1="1" x2="23" y2="23" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <button type="submit" class="btn-submit" :disabled="form.processing">
            <span v-if="form.processing" class="btn-inner">
              <span class="spinner"></span>Signing in…
            </span>
            <span v-else class="btn-inner">
              Sign In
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
            </span>
          </button>
        </form>

        <div class="form-foot">
          <Link :href="route('home')" class="back-link">
            <svg
              width="13"
              height="13"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
              stroke-linecap="round"
            >
              <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Return to main site
          </Link>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { Link, useForm } from "@inertiajs/vue3";

const showPassword = ref(false);
const form = useForm({ email: "", password: "" });

const submit = () => {
  form.post(route("admin.login.post"), {
    onError: () => {
      form.password = "";
    },
  });
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap");

/* ── Tokens ──────────────────────────────────────────── */
.login-page {
  --navy: #0b2545;
  --navy-deep: #071a33;
  --navy-mid: #0f3060;
  --navy-light: #1a4680;
  --gold: #c9a84c;
  --gold-light: #e8c97a;
  --gold-dim: rgba(201, 168, 76, 0.2);
  --gold-border: rgba(201, 168, 76, 0.35);
  --white: #ffffff;
  --off-white: #f8f7f4;
  --paper: #fafaf8;
  --ink: #16213e;
  --ink-2: #4a5568;
  --ink-3: #8a93a8;
  --border: #e8e8e3;
  --border-focus: #0b2545;
  --red: #c0392b;
  --red-bg: #fef3f2;
  --red-border: #fbd5d1;
  --r-sm: 4px;
  --r-md: 8px;
  --r-lg: 12px;
}

*,
*::before,
*::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

/* ── Layout ──────────────────────────────────────────── */
.login-page {
  display: flex;
  min-height: 100vh;
  font-family: "DM Sans", sans-serif;
}

/* ── Left panel ──────────────────────────────────────── */
.panel-left {
  position: relative;
  width: 460px;
  flex-shrink: 0;
  background: var(--navy);
  overflow: hidden;
  display: flex;
}

/* Subtle grid texture */
.panel-texture {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
  background-size: 40px 40px;
  pointer-events: none;
}

/* Accent glow at bottom-right */
.panel-left::after {
  content: "";
  position: absolute;
  bottom: -80px;
  right: -80px;
  width: 320px;
  height: 320px;
  border-radius: 50%;
  background: radial-gradient(
    circle,
    rgba(201, 168, 76, 0.12) 0%,
    transparent 70%
  );
  pointer-events: none;
}

/* Top-left accent */
.panel-left::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 3px;
  height: 100%;
  background: linear-gradient(
    180deg,
    transparent 0%,
    var(--gold) 30%,
    var(--gold) 70%,
    transparent 100%
  );
}

.panel-inner {
  position: relative;
  z-index: 1;
  display: flex;
  flex-direction: column;
  width: 100%;
  padding: 3rem 3rem 2.75rem;
}

/* Brand */
.panel-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 4.5rem;
}

.brand {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.brand-mark {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  background: rgba(201, 168, 76, 0.15);
  border: 1px solid var(--gold-border);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.brand-name {
  font-size: 1.0625rem;
  font-weight: 600;
  color: var(--white);
  letter-spacing: 0.01em;
}

.badge {
  font-size: 0.6875rem;
  font-weight: 600;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: var(--gold);
  background: rgba(201, 168, 76, 0.12);
  border: 1px solid var(--gold-border);
  border-radius: 100px;
  padding: 0.3rem 0.75rem;
}

/* Hero text */
.panel-hero {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding-bottom: 2rem;
}

.panel-eyebrow {
  font-size: 0.75rem;
  font-weight: 600;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 1.5rem;
}

.panel-headline {
  font-family: "Playfair Display", Georgia, serif;
  font-size: 2.625rem;
  font-weight: 700;
  color: var(--white);
  line-height: 1.2;
  letter-spacing: -0.01em;
  margin-bottom: 1.5rem;
}

.panel-desc {
  font-size: 0.9rem;
  font-weight: 300;
  color: rgba(255, 255, 255, 0.55);
  line-height: 1.85;
  max-width: 330px;
}

/* Metrics */
.panel-metrics {
  display: flex;
  align-items: center;
  gap: 0;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: var(--r-lg);
  overflow: hidden;
  margin-bottom: 2.5rem;
}

.metric {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.3rem;
  padding: 1.5rem 0.5rem;
}

.metric-val {
  font-family: "Playfair Display", serif;
  font-size: 1.625rem;
  font-weight: 700;
  color: var(--gold-light);
  letter-spacing: -0.01em;
  line-height: 1;
}

.metric-key {
  font-size: 0.6875rem;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  color: rgba(255, 255, 255, 0.35);
}

.metric-sep {
  width: 1px;
  height: 2.5rem;
  background: rgba(255, 255, 255, 0.08);
  flex-shrink: 0;
}

/* Footer */
.panel-footer {
  display: flex;
  align-items: center;
  gap: 1rem;
  font-size: 0.75rem;
  font-weight: 400;
  color: rgba(255, 255, 255, 0.25);
  letter-spacing: 0.02em;
}

.footer-line {
  flex: 1;
  height: 1px;
  background: rgba(255, 255, 255, 0.08);
}

/* ── Right panel ─────────────────────────────────────── */
.panel-right {
  flex: 1;
  background: var(--paper);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 3rem 2.5rem;
}

.form-container {
  width: 100%;
  max-width: 400px;
}

/* Mobile brand */
.mobile-brand {
  display: none;
  align-items: center;
  gap: 0.625rem;
  margin-bottom: 2.75rem;
}

.brand-mark--dark {
  background: rgba(11, 37, 69, 0.08);
  border-color: rgba(11, 37, 69, 0.15);
}

.mobile-brand-name {
  font-size: 1rem;
  font-weight: 600;
  color: var(--ink);
  letter-spacing: 0.01em;
}

/* Form header */
.form-head {
  margin-bottom: 2.25rem;
}

.form-overline {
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

.form-overline::before {
  content: "";
  display: inline-block;
  width: 20px;
  height: 1.5px;
  background: var(--gold);
  flex-shrink: 0;
}

.form-title {
  font-family: "Playfair Display", serif;
  font-size: 1.875rem;
  font-weight: 700;
  color: var(--ink);
  letter-spacing: -0.015em;
  line-height: 1.25;
  margin-bottom: 0.625rem;
}

.form-sub {
  font-size: 0.875rem;
  font-weight: 400;
  color: var(--ink-3);
  line-height: 1.6;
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
  margin-bottom: 1.5rem;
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

/* Fields */
.field-group {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
  margin-bottom: 2rem;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.field-label {
  font-size: 0.75rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--ink-2);
}

.input-shell {
  position: relative;
  display: flex;
  align-items: center;
  background: var(--white);
  border: 1.5px solid var(--border);
  border-radius: var(--r-md);
  transition:
    border-color 0.2s,
    box-shadow 0.2s;
}

.input-shell:focus-within {
  border-color: var(--navy);
  box-shadow: 0 0 0 3px rgba(11, 37, 69, 0.07);
}

.input-shell:hover:not(:focus-within) {
  border-color: #cbd0da;
}

.input-shell--error,
.input-shell--error:hover {
  border-color: #f5a3a0;
  background: #fffbfb;
}

.input-pfx {
  position: absolute;
  left: 1rem;
  color: var(--ink-3);
  display: flex;
  align-items: center;
  pointer-events: none;
  transition: color 0.2s;
}

.input-shell:focus-within .input-pfx {
  color: var(--navy);
}

.field-input {
  width: 100%;
  height: 50px;
  background: transparent;
  border: none;
  outline: none;
  padding: 0 1rem 0 2.875rem;
  font-family: "DM Sans", sans-serif;
  font-size: 0.9rem;
  font-weight: 400;
  color: var(--ink);
}

.field-input::placeholder {
  color: #bec3ce;
  font-weight: 300;
}

.toggle-vis {
  position: absolute;
  right: 0.75rem;
  background: none;
  border: none;
  cursor: pointer;
  color: var(--ink-3);
  display: flex;
  align-items: center;
  padding: 0.5rem;
  border-radius: var(--r-sm);
  transition:
    color 0.2s,
    background 0.2s;
}

.toggle-vis:hover {
  color: var(--navy);
  background: rgba(11, 37, 69, 0.05);
}

/* Submit */
.btn-submit {
  width: 100%;
  height: 50px;
  background: var(--navy);
  color: var(--white);
  font-family: "DM Sans", sans-serif;
  font-size: 0.9rem;
  font-weight: 600;
  letter-spacing: 0.04em;
  border: none;
  border-radius: var(--r-md);
  cursor: pointer;
  transition:
    background 0.2s,
    transform 0.15s,
    box-shadow 0.2s;
  position: relative;
  overflow: hidden;
}

.btn-submit::after {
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

.btn-submit:hover:not(:disabled) {
  background: var(--navy-mid);
  box-shadow: 0 8px 20px rgba(11, 37, 69, 0.22);
  transform: translateY(-1px);
}

.btn-submit:hover:not(:disabled)::after {
  opacity: 1;
}

.btn-submit:active:not(:disabled) {
  transform: translateY(0);
  box-shadow: 0 2px 8px rgba(11, 37, 69, 0.15);
}

.btn-submit:disabled {
  opacity: 0.55;
  cursor: not-allowed;
}

.btn-inner {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  position: relative;
  z-index: 1;
}

/* Spinner */
.spinner {
  width: 16px;
  height: 16px;
  border: 2px solid rgba(255, 255, 255, 0.25);
  border-top-color: white;
  border-radius: 50%;
  animation: spin 0.65s linear infinite;
  flex-shrink: 0;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

/* Back link */
.form-foot {
  margin-top: 2rem;
  display: flex;
  justify-content: center;
}

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  font-family: "DM Sans", sans-serif;
  font-size: 0.8125rem;
  font-weight: 500;
  color: var(--ink-3);
  text-decoration: none;
  padding: 0.5rem 0.875rem;
  border-radius: 100px;
  transition:
    color 0.2s,
    background 0.2s;
}

.back-link:hover {
  color: var(--navy);
  background: rgba(11, 37, 69, 0.05);
}

.back-link svg {
  transition: transform 0.2s;
}

.back-link:hover svg {
  transform: translateX(-2px);
}

/* ── Responsive ──────────────────────────────────────── */
@media (max-width: 1024px) {
  .panel-left {
    width: 400px;
  }
  .panel-inner {
    padding: 2.5rem 2.5rem;
  }
  .panel-headline {
    font-size: 2.25rem;
  }
}

@media (max-width: 768px) {
  .panel-left {
    display: none;
  }
  .mobile-brand {
    display: flex;
  }
  .panel-right {
    background: var(--white);
    padding: 2.5rem 1.5rem;
    align-items: flex-start;
    padding-top: 3rem;
  }
  .form-container {
    max-width: 100%;
  }
  .form-title {
    font-size: 1.625rem;
  }
}

@media (max-width: 480px) {
  .panel-right {
    padding: 2rem 1.25rem;
  }
  .form-title {
    font-size: 1.5rem;
  }
  .field-input {
    height: 48px;
  }
  .btn-submit {
    height: 48px;
  }
}
</style>
