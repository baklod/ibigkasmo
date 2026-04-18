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
        <h1 class="hero-title">Community Forum</h1>
        <p class="hero-sub">Join the conversation. Share ideas. Build a better Iriga City together.</p>
        <div class="hero-stats" aria-label="Forum statistics">
          <div class="hero-stat">
            <div class="hero-stat-value">{{ stats.discussions }}</div>
            <div class="hero-stat-label">Discussions</div>
          </div>
          <div class="hero-stat">
            <div class="hero-stat-value">{{ stats.members }}</div>
            <div class="hero-stat-label">Members</div>
          </div>
          <div class="hero-stat">
            <div class="hero-stat-value">{{ stats.replies }}</div>
            <div class="hero-stat-label">Replies</div>
          </div>
          <div class="hero-stat">
            <div class="hero-stat-value">{{ onlineNow }}</div>
            <div class="hero-stat-label">Online Now</div>
          </div>
        </div>
      </div>
      <div class="hero-fade" aria-hidden="true"></div>
    </section>

    <section class="forum-content">
      <div class="container">
        <div class="forum-layout">
          <!-- Main Column -->
          <div class="forum-main">
            <div class="forum-header">
              <h2 class="forum-section-title">Recent Discussions</h2>
              <Link :href="route('forum.create')" class="btn-new-discussion">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 5v14" />
                  <path d="M5 12h14" />
                </svg>
                New Discussion
              </Link>
            </div>

            <div class="discussion-list">
              <Link v-for="discussion in discussions" :key="discussion.id" :href="route('forum.show', discussion.id)" class="discussion-card">
                <div class="discussion-avatar">
                  <div class="avatar-circle">{{ discussion.author.charAt(0) }}</div>
                </div>
                <div class="discussion-body">
                  <h3 class="discussion-title">{{ discussion.title }}</h3>
                  <div class="discussion-meta">
                    <span class="meta-author">{{ discussion.author }}</span>
                    <span class="meta-dot">•</span>
                    <span class="meta-time">{{ discussion.time }}</span>
                    <span class="meta-dot">•</span>
                    <span class="meta-category">{{ discussion.category }}</span>
                  </div>
                  <p class="discussion-excerpt">{{ discussion.excerpt }}</p>
                </div>
                <div class="discussion-stats">
                  <div class="stat-badge">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z" />
                    </svg>
                    {{ discussion.replies }}
                  </div>
                  <div class="stat-badge">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z" />
                      <circle cx="12" cy="12" r="3" />
                    </svg>
                    {{ discussion.views }}
                  </div>
                </div>
              </Link>
            </div>
          </div>

          <!-- Sidebar -->
          <aside class="forum-sidebar">
            <!-- Categories Widget -->
            <div class="sidebar-widget">
              <h3 class="widget-title">Categories</h3>
              <div class="category-list">
                <button v-for="cat in categories" :key="cat.id" type="button" class="category-item">
                  <span class="category-name">{{ cat.name }}</span>
                  <span class="category-count">{{ cat.count }}</span>
                </button>
              </div>
            </div>

            <!-- Popular Topics Widget -->
            <div class="sidebar-widget">
              <h3 class="widget-title">Popular Topics</h3>
              <div class="topic-list">
                <Link v-for="topic in popularTopics" :key="topic.id" :href="route('forum.show', topic.id)" class="topic-item">
                  <div class="topic-title">{{ topic.title }}</div>
                  <div class="topic-meta">{{ topic.replies }} replies</div>
                </Link>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </section>
  </MainLayout>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

const props = defineProps({
  stats: Object,
  discussions: Array,
  categories: Array,
  popularTopics: Array
});

const onlineNow = ref(props.stats?.online ?? 0);
let intervalId;

function getDeviceId() {
  const key = 'presence_device_id';
  const existing = window.localStorage.getItem(key);
  if (existing) return existing;
  const id =
    (window.crypto && typeof window.crypto.randomUUID === 'function')
      ? window.crypto.randomUUID()
      : `${Date.now()}-${Math.random().toString(16).slice(2)}`;
  window.localStorage.setItem(key, id);
  return id;
}

async function pingPresence() {
  const device = getDeviceId();
  try {
    const res = await window.axios.get(route('presence.ping'), { params: { device } });
    if (res?.data && typeof res.data.count === 'number') onlineNow.value = res.data.count;
  } catch {
  }
}

onMounted(() => {
  pingPresence();
  intervalId = window.setInterval(pingPresence, 30000);
});

onBeforeUnmount(() => {
  if (intervalId) window.clearInterval(intervalId);
});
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
  margin-bottom: 1.5rem;
}

.hero-stats {
  width: 100%;
  max-width: 760px;
  margin-top: 0.25rem;
  display: flex;
  align-items: stretch;
  justify-content: center;
  gap: 1.25rem;
  padding-top: 1.25rem;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.hero-stat {
  text-align: center;
  min-width: 120px;
}

.hero-stat-value {
  font-size: 1.35rem;
  font-weight: 800;
  color: #fff;
  line-height: 1.1;
}

.hero-stat-label {
  font-size: 0.75rem;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.46);
  margin-top: 0.35rem;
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

/* Forum Content */
.forum-content {
  padding: 2.75rem 0 4rem;
  background: var(--gray-50);
}

.forum-layout {
  display: grid;
  grid-template-columns: 1fr 320px;
  gap: 2rem;
  align-items: start;
}

/* Main Column */
.forum-main {
  background: white;
  border-radius: 12px;
  border: 1px solid var(--gray-200);
  overflow: hidden;
  box-shadow: var(--shadow-sm);
}

.forum-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.5rem;
  border-bottom: 1px solid var(--gray-200);
}

.forum-section-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--primary-color);
  margin: 0;
}

.btn-new-discussion {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  background: var(--primary-color);
  color: white;
  border: none;
  text-decoration: none;
  padding: 0.625rem 1.25rem;
  border-radius: 8px;
  font-size: 0.875rem;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.15s;
}

.btn-new-discussion:hover {
  background: var(--primary-dark);
}

/* Discussion List */
.discussion-list {
  display: flex;
  flex-direction: column;
}

.discussion-card {
  display: grid;
  grid-template-columns: auto 1fr auto;
  gap: 1rem;
  padding: 1.5rem;
  border-bottom: 1px solid var(--gray-200);
  transition: background 0.15s;
  text-decoration: none;
}

.discussion-card:hover {
  background: var(--gray-50);
}

.discussion-card:last-child {
  border-bottom: none;
}

.discussion-avatar {
  padding-top: 0.25rem;
}

.avatar-circle {
  width: 44px;
  height: 44px;
  background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 700;
  font-size: 1rem;
}

.discussion-body {
  min-width: 0;
}

.discussion-title {
  font-size: 1.0625rem;
  font-weight: 600;
  color: var(--primary-color);
  margin: 0 0 0.5rem;
  cursor: pointer;
  transition: color 0.15s;
}

.discussion-title:hover {
  color: var(--primary-light);
}

.discussion-meta {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.8125rem;
  color: var(--gray-500);
  margin-bottom: 0.625rem;
}

.meta-author {
  font-weight: 600;
  color: var(--gray-700);
}

.meta-dot {
  color: var(--gray-300);
}

.meta-category {
  color: var(--primary-color);
  font-weight: 500;
}

.discussion-excerpt {
  font-size: 0.9375rem;
  color: var(--gray-600);
  line-height: 1.6;
  margin: 0;
}

.discussion-stats {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  padding-top: 0.25rem;
}

.stat-badge {
  display: flex;
  align-items: center;
  gap: 0.375rem;
  font-size: 0.8125rem;
  color: var(--gray-500);
  font-weight: 500;
}

.stat-badge svg {
  flex-shrink: 0;
}

/* Sidebar */
.forum-sidebar {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.sidebar-widget {
  background: white;
  border: 1px solid var(--gray-200);
  border-radius: 12px;
  overflow: hidden;
  box-shadow: var(--shadow-sm);
}

.widget-title {
  font-size: 0.9375rem;
  font-weight: 700;
  color: var(--primary-color);
  margin: 0;
  padding: 1.25rem;
  border-bottom: 1px solid var(--gray-200);
}

.category-list {
  display: flex;
  flex-direction: column;
}

.category-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.875rem 1.25rem;
  text-decoration: none;
  border-bottom: 1px solid var(--gray-100);
  transition: background 0.15s;
  width: 100%;
  border-left: 0;
  border-right: 0;
  border-top: 0;
  background: transparent;
  text-align: left;
  cursor: default;
}

.category-item:hover {
  background: var(--gray-50);
}

.category-item:last-child {
  border-bottom: none;
}

.category-name {
  font-size: 0.875rem;
  font-weight: 500;
  color: var(--gray-700);
}

.category-count {
  font-size: 0.8125rem;
  font-weight: 600;
  color: var(--gray-500);
  background: var(--gray-100);
  padding: 0.25rem 0.625rem;
  border-radius: 12px;
}

.topic-list {
  display: flex;
  flex-direction: column;
}

.topic-item {
  padding: 0.875rem 1.25rem;
  text-decoration: none;
  border-bottom: 1px solid var(--gray-100);
  transition: background 0.15s;
  display: block;
}

.topic-item:hover {
  background: var(--gray-50);
}

.topic-item:last-child {
  border-bottom: none;
}

.topic-title {
  font-size: 0.875rem;
  font-weight: 500;
  color: var(--gray-700);
  margin-bottom: 0.25rem;
  line-height: 1.4;
}

.topic-meta {
  font-size: 0.75rem;
  color: var(--gray-400);
}

/* Responsive */
@media (max-width: 1024px) {
  .forum-layout {
    grid-template-columns: 1fr;
  }

  .forum-sidebar {
    order: -1;
  }

  .hero-stats {
    flex-wrap: wrap;
    gap: 1rem 1.25rem;
  }
}

@media (max-width: 640px) {
  .hero-title {
    font-size: 1.875rem;
  }
  .hero-sub {
    font-size: 0.875rem;
  }
  .hero-stats {
    justify-content: space-between;
    gap: 0.75rem 1rem;
  }
  .hero-stat {
    min-width: 0;
    width: calc(50% - 0.5rem);
  }

  .forum-header {
    flex-direction: column;
    align-items: stretch;
    gap: 1rem;
  }

  .btn-new-discussion {
    justify-content: center;
  }

  .discussion-card {
    grid-template-columns: 1fr;
  }

  .discussion-stats {
    flex-direction: row;
    gap: 1rem;
  }
}
</style>
