<template>
  <MainLayout>
    <section class="page-hero">
      <div class="hero-grid" aria-hidden="true"></div>
      <div class="hero-glow" aria-hidden="true"></div>
      <div class="hero-inner">
        <div class="hero-icon" aria-hidden="true">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z" />
          </svg>
        </div>
        <div class="hero-label">I-BIGKASMO</div>
        <h1 class="hero-title">Forum Discussion</h1>
        <p class="hero-sub">Read the post and share your thoughts in the comments.</p>
      </div>
      <div class="hero-fade" aria-hidden="true"></div>
    </section>

    <div class="forum-page">
      <div class="container">

        <div class="back-row">
          <Link :href="route('forum.index')" class="back-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
            Back to Forum
          </Link>
        </div>

        <div class="show-layout">
          <!-- Topic -->
          <article class="topic-article">
            <div class="topic-head">
              <span class="topic-cat-badge">{{ topic.category }}</span>
              <h1 class="topic-title">{{ topic.title }}</h1>
              <div class="topic-meta">
                <span class="meta-author">{{ topic.author_name }}</span>
                <span>·</span>
                <span>{{ formatDate(topic.created_at) }}</span>
                <span>·</span>
                <span>{{ topic.views }} views</span>
              </div>
            </div>
            <div class="topic-body">{{ topic.body }}</div>
          </article>

          <!-- Comments -->
          <section class="comments-section">
            <h2 class="comments-title">{{ topic.comments.length }} Comment{{ topic.comments.length !== 1 ? 's' : '' }}</h2>

            <div v-if="topic.comments.length === 0" class="no-comments">
              No comments yet. Be the first to reply!
            </div>

            <div class="comment-list">
              <div v-for="comment in topic.comments" :key="comment.id" class="comment-card">
                <div class="comment-header">
                  <span class="comment-author">{{ comment.author_name }}</span>
                  <span class="comment-date">{{ timeAgo(comment.created_at) }}</span>
                </div>
                <p class="comment-body">{{ comment.body }}</p>
              </div>
            </div>

            <!-- Comment Form -->
            <div class="comment-form-wrap">
              <h3 class="comment-form-title">Leave a Comment</h3>
              <form @submit.prevent="submitComment">
                <div class="field">
                  <label class="field-label">Your Name <span class="optional">(optional)</span></label>
                  <input v-model="commentForm.author_name" type="text" class="field-input" placeholder="Anonymous" maxlength="60" />
                </div>
                <div class="field">
                  <label class="field-label">Comment <span class="required">*</span></label>
                  <textarea v-model="commentForm.body" class="field-input field-textarea" placeholder="Write your comment…" maxlength="2000" required rows="4"></textarea>
                </div>
                <div v-if="errors.body" class="form-error">{{ errors.body }}</div>
                <button type="submit" class="btn-submit" :disabled="submitting">
                  {{ submitting ? 'Posting…' : 'Post Comment' }}
                </button>
              </form>
            </div>
          </section>
        </div>

      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import MainLayout from '@/Layouts/MainLayout.vue'

const props = defineProps({ topic: Object })

const submitting = ref(false)
const errors = computed(() => usePage().props.errors || {})

const commentForm = useForm({ body: '', author_name: '' })

function submitComment() {
  submitting.value = true
  commentForm.post(route('forum.comment', props.topic.id), {
    preserveScroll: true,
    onSuccess: () => commentForm.reset(),
    onFinish: () => { submitting.value = false },
  })
}

function formatDate(dateStr) {
  return new Date(dateStr).toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' })
}

function timeAgo(dateStr) {
  const diff = Math.floor((Date.now() - new Date(dateStr)) / 1000)
  if (diff < 60) return 'just now'
  if (diff < 3600) return `${Math.floor(diff / 60)}m ago`
  if (diff < 86400) return `${Math.floor(diff / 3600)}h ago`
  return `${Math.floor(diff / 86400)}d ago`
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
  margin: 0 0 0.875rem;
  max-width: 48ch;
}

.hero-sub {
  font-size: 0.9375rem;
  font-weight: 300;
  color: rgba(255, 255, 255, 0.48);
  line-height: 1.8;
  margin: 0;
  max-width: 80ch;
}

.hero-fade {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 80px;
  background: linear-gradient(to bottom, transparent, var(--gray-100));
  pointer-events: none;
}

.forum-page {
  min-height: 60vh;
  padding: 2.25rem 0 4rem;
  background: var(--gray-100);
}

.back-row {
  max-width: 760px;
  margin: 0 auto 1rem;
}

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.875rem;
  font-weight: 700;
  color: var(--gray-600);
  text-decoration: none;
}

.back-link:hover {
  color: var(--primary-color);
}

.show-layout {
  display: grid;
  grid-template-columns: 1fr;
  gap: 2rem;
  max-width: 760px;
  margin: 0 auto;
}

.topic-article {
  background: var(--white);
  border: 1.5px solid var(--gray-200);
  border-radius: 12px;
  padding: 2rem;
  box-shadow: var(--shadow-sm);
}

.topic-head {
  margin-bottom: 1.5rem;
}

.topic-cat-badge {
  display: inline-block;
  font-size: 0.7rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--primary-color);
  background: #ebf2fe;
  padding: 0.2rem 0.6rem;
  border-radius: 9999px;
  margin-bottom: 0.75rem;
}

.topic-title {
  font-size: 1.35rem;
  font-weight: 900;
  color: var(--gray-900);
  letter-spacing: -0.02em;
  line-height: 1.25;
  margin: 0 0 0.75rem;
}

.topic-meta {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  flex-wrap: wrap;
  font-size: 0.82rem;
  color: var(--gray-600);
}

.meta-author {
  font-weight: 800;
  color: var(--gray-900);
}
.topic-body {
  font-size: 0.95rem;
  color: var(--gray-800);
  line-height: 1.8;
  white-space: pre-wrap;
  white-space: pre-wrap;
}

/* Comments */
.comments-section {
  background: var(--white);
  border: 1.5px solid var(--gray-200);
  border-radius: 12px;
  padding: 2rem;
  box-shadow: var(--shadow-sm);
}
.comments-title {
  font-size: 1.1rem;
  font-weight: 800;
  color: var(--gray-900);
  margin: 0 0 1.25rem;
}
.no-comments {
  text-align: center;
  padding: 2rem;
  color: var(--gray-500);
  font-size: 0.9rem;
  border: 1.5px dashed var(--gray-200);
  border-radius: 8px;
  margin-bottom: 1.5rem;
}
.comment-list { display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem; }
.comment-card {
  padding: 1rem 1.25rem;
  background: var(--gray-50);
  border-radius: 10px;
  border: 1px solid var(--gray-200);
}
.comment-header {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 0.5rem;
}
.comment-author { font-size: 0.85rem; font-weight: 700; color: var(--gray-900); }
.comment-date { font-size: 0.78rem; color: var(--gray-500); margin-left: auto; }
.comment-body { font-size: 0.9rem; color: var(--gray-800); line-height: 1.7; margin: 0; white-space: pre-wrap; }

/* Comment form */
.comment-form-wrap {
  border-top: 1.5px solid var(--gray-200);
  padding-top: 1.5rem;
}
.comment-form-title {
  font-size: 1rem;
  font-weight: 700;
  color: var(--gray-900);
  margin: 0 0 1rem;
}
.field { margin-bottom: 1rem; }
.field-label { display: block; font-size: 0.8rem; font-weight: 600; color: var(--gray-900); margin-bottom: 0.35rem; }
.optional { font-weight: 400; color: var(--gray-500); }
.required { color: #ef4444; }
.field-input {
  width: 100%;
  padding: 0.55rem 0.75rem;
  border: 1.5px solid var(--gray-200);
  border-radius: 8px;
  font-size: 0.875rem;
  color: var(--gray-900);
  background: var(--white);
  outline: none;
  transition: border-color 0.15s;
  box-sizing: border-box;
  font-family: inherit;
}
.field-input:focus { border-color: var(--primary-color); }
.field-textarea { resize: vertical; min-height: 90px; }
.form-error { font-size: 0.8rem; color: #ef4444; margin-bottom: 0.75rem; }
.btn-submit {
  padding: 0.65rem 1.5rem;
  background: var(--primary-color);
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 0.9rem;
  font-weight: 700;
  cursor: pointer;
  transition: opacity 0.15s;
}
.btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }
.btn-submit:hover:not(:disabled) { opacity: 0.9; }
</style>
