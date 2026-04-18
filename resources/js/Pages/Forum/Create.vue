<template>
  <MainLayout>
    <section class="page-hero">
      <div class="hero-grid" aria-hidden="true"></div>
      <div class="hero-glow" aria-hidden="true"></div>
      <div class="hero-inner">
        <div class="hero-icon" aria-hidden="true">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 20h9" />
            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
          </svg>
        </div>
        <div class="hero-label">I-BIGKASMO</div>
        <h1 class="hero-title">Start a New Discussion</h1>
        <p class="hero-sub">Post a topic for the community. Keep it respectful and on-topic.</p>
      </div>
      <div class="hero-fade" aria-hidden="true"></div>
    </section>
    <section class="page-body">
      <div class="container">
        <Link :href="route('forum.index')" class="back-link">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <path d="M19 12H5M12 5l-7 7 7 7" />
          </svg>
          Back to Forum
        </Link>
        <div class="card">
          <form class="form" @submit.prevent="submit">
            <div class="field">
              <label class="label">Your Name <span class="optional">(optional)</span></label>
              <input v-model="form.author_name" class="input" type="text" maxlength="60" placeholder="Anonymous" />
            </div>
            <div class="field">
              <label class="label">Title <span class="required">*</span></label>
              <input v-model="form.title" class="input" type="text" maxlength="200" required placeholder="What's on your mind?" />
              <div v-if="errors.title" class="error">{{ errors.title }}</div>
            </div>
            <div class="field">
              <label class="label">Category <span class="required">*</span></label>
              <select v-model="form.category" class="input" required>
                <option value="">Select a category</option>
                <option v-if="categoryOptions.length === 0" value="" disabled>No categories available</option>
                <option v-for="c in categoryOptions" :key="c.id" :value="c.id">{{ c.name }}</option>
              </select>
              <div v-if="errors.category" class="error">{{ errors.category }}</div>
            </div>
            <div class="field">
              <label class="label">Message <span class="required">*</span></label>
              <textarea v-model="form.body" class="input textarea" maxlength="5000" required rows="8" placeholder="Write your message…"></textarea>
              <div v-if="errors.body" class="error">{{ errors.body }}</div>
            </div>
            <div class="actions">
              <Link :href="route('forum.index')" class="btn btn-ghost">Cancel</Link>
              <button class="btn btn-primary" type="submit" :disabled="form.processing">
                {{ form.processing ? 'Posting…' : 'Post Discussion' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </section>
  </MainLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import MainLayout from '@/Layouts/MainLayout.vue'

const props = defineProps({
  categories: {
    type: [Array, Object],
    default: () => [],
  },
})

const errors = computed(() => usePage().props.errors || {})
const categoryOptions = computed(() => Array.isArray(props.categories) ? props.categories : Object.values(props.categories || {}))

const form = useForm({
  title: '',
  category: '',
  body: '',
  author_name: ''
})

function submit() {
  form.post(route('forum.store'))
}
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap");

.page-hero {
  position: relative;
  background: #060f1e;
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
  color: #c9a84c;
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
  background: #c9a84c;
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
  margin: 0;
  max-width: 70ch;
}

.hero-fade {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 80px;
  background: linear-gradient(to bottom, transparent, var(--gray-50));
  pointer-events: none;
}

.page-body {
  background: var(--gray-50);
  padding: 2.25rem 0 4rem;
  font-family: "DM Sans", sans-serif;
}

.container {
  max-width: 860px;
}

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.875rem;
  font-weight: 700;
  color: var(--gray-600);
  text-decoration: none;
  margin-bottom: 1rem;
}

.back-link:hover {
  color: var(--primary-color);
}

.card {
  background: white;
  border: 1px solid var(--gray-200);
  border-radius: 14px;
  box-shadow: var(--shadow-sm);
  padding: 1.5rem;
}

.form {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
}

.label {
  font-size: 0.875rem;
  font-weight: 700;
  color: var(--gray-800);
}

.optional {
  font-weight: 500;
  color: var(--gray-500);
}

.required {
  color: #ef4444;
}

.input {
  width: 100%;
  padding: 0.75rem 0.875rem;
  border: 1.5px solid var(--gray-300);
  border-radius: 10px;
  font-size: 0.9375rem;
  color: var(--gray-900);
  background: white;
  outline: none;
  transition: border-color 0.15s;
  box-sizing: border-box;
  font-family: inherit;
}

.input:focus {
  border-color: var(--primary-color);
}

.textarea {
  resize: vertical;
  min-height: 140px;
}

.error {
  font-size: 0.8125rem;
  color: #ef4444;
}

.actions {
  display: flex;
  justify-content: flex-end;
  gap: 0.75rem;
  margin-top: 0.25rem;
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  padding: 0.65rem 1.25rem;
  border-radius: 10px;
  font-size: 0.9rem;
  font-weight: 700;
  text-decoration: none;
  border: 1.5px solid transparent;
}

.btn-ghost {
  background: white;
  border-color: var(--gray-300);
  color: var(--gray-800);
}

.btn-ghost:hover {
  background: var(--gray-50);
}

.btn-primary {
  background: var(--primary-color);
  color: white;
}

.btn-primary:disabled {
  opacity: 0.65;
  cursor: not-allowed;
}

.btn-primary:hover:not(:disabled) {
  background: var(--primary-dark);
}

@media (max-width: 640px) {
  .hero-title {
    font-size: 1.875rem;
  }
  .hero-sub {
    font-size: 0.875rem;
  }
  .actions {
    flex-direction: column-reverse;
    align-items: stretch;
  }
}
</style>
