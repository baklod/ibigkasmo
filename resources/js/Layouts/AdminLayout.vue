<template>
  <div class="admin-layout" :class="{ 'sidebar-collapsed': sidebarCollapsed }">
    <!-- Sidebar Overlay for Mobile -->
    <div
      v-if="mobileSidebarOpen"
      class="sidebar-overlay"
      @click="mobileSidebarOpen = false"
    ></div>

    <!-- Sidebar -->
    <aside
      class="sidebar"
      :class="{ 'sidebar-open': mobileSidebarOpen, collapsed: sidebarCollapsed }"
    >
      <div class="sidebar-header">
        <Link :href="route('admin.dashboard')" class="sidebar-brand">
          <div class="brand-logo-container">
            <img src="/favicon.png" alt="I-BigkasMo Logo" class="brand-logo" />
          </div>
          <span class="brand-text" v-if="!sidebarCollapsed">I-BigkasMo</span>
        </Link>
        <button
          class="sidebar-close-btn"
          @click="mobileSidebarOpen = false"
          aria-label="Close Sidebar"
        >
          <svg
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <line x1="18" y1="6" x2="6" y2="18" />
            <line x1="6" y1="6" x2="18" y2="18" />
          </svg>
        </button>
      </div>

      <div class="sidebar-content">
        <nav class="sidebar-nav">
          <Link
            :href="route('admin.dashboard')"
            :class="['nav-item', { active: $page.url === '/admin/dashboard' }]"
          >
            <div class="nav-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
            </div>
            <span class="nav-label" v-if="!sidebarCollapsed">Dashboard</span>
          </Link>

          <Link
            :href="route('admin.reports.index')"
            :class="[
              'nav-item',
              { active: $page.url.startsWith('/admin/reports') },
            ]"
          >
            <div class="nav-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <span class="nav-label" v-if="!sidebarCollapsed">Reports</span>
          </Link>

          <Link
            :href="route('admin.reports.map')"
            :class="[
              'nav-item',
              { active: $page.url === '/admin/map' },
            ]"
          >
            <div class="nav-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <span class="nav-label" v-if="!sidebarCollapsed">Map View</span>
          </Link>

          <Link
            :href="route('admin.users.index')"
            :class="[
              'nav-item',
              { active: $page.url.startsWith('/admin/users') },
            ]"
          >
            <div class="nav-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <span class="nav-label" v-if="!sidebarCollapsed">Users</span>
          </Link>

          <Link
            :href="route('admin.categories.index')"
            :class="[
              'nav-item',
              { active: $page.url.startsWith('/admin/categories') },
            ]"
          >
            <div class="nav-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="5" x="2" y="3" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/><path d="M10 12h4"/></svg>
            </div>
            <span class="nav-label" v-if="!sidebarCollapsed">Categories</span>
          </Link>

          <Link
            :href="route('admin.departments.index')"
            :class="[
              'nav-item',
              { active: $page.url.startsWith('/admin/departments') },
            ]"
          >
            <div class="nav-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z"/><path d="M3 9V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v4"/><path d="M12 12v6"/><path d="M8 15h8"/></svg>
            </div>
            <span class="nav-label" v-if="!sidebarCollapsed">Departments</span>
          </Link>

          <Link
            :href="route('admin.forum.index')"
            :class="[
              'nav-item',
              { active: $page.url.startsWith('/admin/forum') },
            ]"
          >
            <div class="nav-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/><path d="M7 8h10"/><path d="M7 12h6"/></svg>
            </div>
            <span class="nav-label" v-if="!sidebarCollapsed">Forum</span>
          </Link>
        </nav>
      </div>

      <div class="sidebar-footer">
        <Link
          :href="route('admin.logout')"
          method="post"
          as="button"
          class="nav-item logout-btn"
        >
          <div class="nav-icon">
            <svg
              width="20"
              height="20"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
              <polyline points="16 17 21 12 16 7" />
              <line x1="21" y1="12" x2="9" y2="12" />
            </svg>
          </div>
          <span class="nav-label" v-if="!sidebarCollapsed">Logout</span>
        </Link>
      </div>
    </aside>

    <!-- Main Content Area -->
    <div class="main-wrapper">
      <!-- Top Header -->
      <header class="top-header">
        <div class="header-left">
          <button
            @click="sidebarCollapsed = !sidebarCollapsed"
            class="sidebar-toggle-btn d-none d-lg-flex"
            :title="sidebarCollapsed ? 'Expand Sidebar' : 'Collapse Sidebar'"
          >
            <svg
              width="20"
              height="20"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <line x1="3" y1="12" x2="21" y2="12" />
              <line x1="3" y1="6" x2="21" y2="6" />
              <line x1="3" y1="18" x2="21" y2="18" />
            </svg>
          </button>
          <button
            @click="mobileSidebarOpen = true"
            class="sidebar-toggle-btn d-flex d-lg-none"
            aria-label="Open Sidebar"
          >
            <svg
              width="20"
              height="20"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <line x1="3" y1="12" x2="21" y2="12" />
              <line x1="3" y1="6" x2="21" y2="6" />
              <line x1="3" y1="18" x2="21" y2="18" />
            </svg>
          </button>
          <h2 class="page-title d-none d-sm-block">
            {{ pageTitle }}
          </h2>
        </div>

        <div class="header-right">
          <div class="user-profile">
            <div class="user-info d-none d-md-flex">
              <span class="user-name">{{ $page.props.auth.user?.name }}</span>
              <span class="user-role">Administrator</span>
            </div>
            <div class="user-avatar">
              {{ $page.props.auth.user?.name?.charAt(0).toUpperCase() || "A" }}
            </div>
          </div>
        </div>
      </header>

      <!-- Content Area -->
      <main class="page-content">
        <div class="content-container">
          <slot />
        </div>
      </main>

      <!-- Footer -->
      <footer class="admin-footer">
        <p>
          &copy; {{ new Date().getFullYear() }} I-BigkasMo Admin Portal. All
          rights reserved.
        </p>
      </footer>
    </div>
  </div>
</template>

<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { ref, computed, watch } from "vue";
import { useToast } from "vue-toastification";

const sidebarCollapsed = ref(false);
const mobileSidebarOpen = ref(false);
const toast = useToast();

const page = usePage();

// Flash message watcher
watch(
  () => page.props.flash,
  (flash) => {
    if (flash?.success) {
      toast.success(flash.success);
    }
    if (flash?.error) {
      toast.error(flash.error);
    }
  },
  { deep: true, immediate: true }
);

const pageTitle = computed(() => {
  const url = page.url;
  if (url === "/admin/dashboard") return "Dashboard";
  if (url === "/admin/map") return "Map View";
  if (url.startsWith("/admin/reports")) return "Report Management";
  if (url.startsWith("/admin/users")) return "User Management";
  if (url.startsWith("/admin/categories")) return "Category Management";
  if (url.startsWith("/admin/departments")) return "Department Management";
  return "Admin Portal";
});
</script>

<style>
/* ─── Global Admin Styles (Shadcn Inspired) ──────────────── */
:root {
  --admin-sidebar-width: 260px;
  --admin-sidebar-collapsed-width: 72px;
  --admin-header-height: 64px;
  --admin-bg: #ffffff;
  --admin-sidebar-bg: #09090b;
  --admin-sidebar-hover: #27272a;
  --admin-primary: #18181b;
  --admin-primary-dark: #09090b;
  --admin-text-main: #09090b;
  --admin-text-muted: #71717a;
  --admin-border: #e4e4e7;
  --admin-input: #e4e4e7;
  --admin-card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
  --radius: 0.5rem;
}

.admin-layout {
  display: flex;
  min-height: 100vh;
  background-color: #fafafa;
  color: var(--admin-text-main);
  font-family: "Inter", system-ui, -apple-system, sans-serif;
}

/* ─── Sidebar ────────────────────────────────────────────── */
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  bottom: 0;
  width: var(--admin-sidebar-width);
  background-color: var(--admin-sidebar-bg);
  color: #fafafa;
  z-index: 1000;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  display: flex;
  flex-direction: column;
  border-right: 1px solid var(--admin-border);
}

.sidebar.collapsed {
  width: var(--admin-sidebar-collapsed-width);
}

.sidebar-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  z-index: 999;
  backdrop-filter: blur(4px);
}

.sidebar-header {
  height: var(--admin-header-height);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 1rem;
  border-bottom: 1px solid #27272a;
}

.sidebar-brand {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  text-decoration: none;
  color: #fafafa;
  font-weight: 600;
  font-size: 1rem;
  overflow: hidden;
  white-space: nowrap;
}

.brand-logo-container {
  width: 32px;
  height: 32px;
  background: #fafafa;
  border-radius: 6px;
  padding: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.brand-logo {
  width: 100%;
  height: 100%;
  object-fit: contain;
}

.sidebar-close-btn {
  display: none;
  background: none;
  border: none;
  color: #fafafa;
  cursor: pointer;
  padding: 4px;
}

.sidebar-content {
  flex: 1;
  overflow-y: auto;
  padding: 1rem 0.5rem;
}

.sidebar-nav {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.5rem 0.75rem;
  color: #a1a1aa;
  text-decoration: none;
  border-radius: var(--radius);
  transition: all 0.2s;
  border: none;
  background: none;
  width: 100%;
  text-align: left;
  cursor: pointer;
  font-size: 0.875rem;
  font-weight: 500;
}

.nav-item:hover {
  background-color: var(--admin-sidebar-hover);
  color: #fafafa;
}

.nav-item.active {
  background-color: var(--admin-sidebar-hover);
  color: #fafafa;
}

.nav-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 20px;
  flex-shrink: 0;
}

.nav-label {
  white-space: nowrap;
}

.sidebar-footer {
  padding: 1rem 0.5rem;
  border-top: 1px solid #27272a;
}

.logout-btn {
  color: #f87171;
}

.logout-btn:hover {
  background-color: rgba(239, 68, 68, 0.1);
  color: #fca5a5;
}

/* ─── Main Wrapper ───────────────────────────────────────── */
.main-wrapper {
  flex: 1;
  margin-left: var(--admin-sidebar-width);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  display: flex;
  flex-direction: column;
  overflow-x: hidden;
  min-width: 0;
}

.sidebar-collapsed .main-wrapper {
  margin-left: var(--admin-sidebar-collapsed-width);
}

/* ─── Top Header ─────────────────────────────────────────── */
.top-header {
  height: var(--admin-header-height);
  background-color: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(8px);
  border-bottom: 1px solid var(--admin-border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 1.5rem;
  position: sticky;
  top: 0;
  z-index: 900;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.sidebar-toggle-btn {
  background: transparent;
  border: 1px solid var(--admin-border);
  color: var(--admin-text-main);
  width: 32px;
  height: 32px;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s;
}

.sidebar-toggle-btn:hover {
  background-color: #f4f4f5;
}

.page-title {
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--admin-text-main);
  margin: 0;
}

.header-right {
  display: flex;
  align-items: center;
}

.user-profile {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.25rem 0.5rem;
  border-radius: 8px;
  transition: background-color 0.2s;
  cursor: pointer;
}

.user-profile:hover {
  background-color: #f4f4f5;
}

.user-info {
  display: flex;
  flex-direction: column;
  text-align: right;
}

.user-name {
  font-weight: 600;
  font-size: 0.875rem;
  color: var(--admin-text-main);
}

.user-role {
  font-size: 0.75rem;
  color: var(--admin-text-muted);
}

.user-avatar {
  width: 32px;
  height: 32px;
  background: var(--admin-primary);
  color: #ffffff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  font-size: 0.75rem;
}

/* ─── Page Content ───────────────────────────────────────── */
.page-content {
  flex: 1;
  padding: 1.5rem;
}

.content-container {
  width: 100%;
  max-width: 100%;
  margin: 0 auto;
}

.admin-footer {
  padding: 1.5rem;
  text-align: center;
  color: var(--admin-text-muted);
  font-size: 0.75rem;
  border-top: 1px solid var(--admin-border);
  background-color: #ffffff;
}

/* ─── Responsive ─────────────────────────────────────────── */
@media (max-width: 991px) {
  .sidebar {
    transform: translateX(-100%);
    width: 260px !important;
  }

  .sidebar.sidebar-open {
    transform: translateX(0);
  }

  .sidebar-close-btn {
    display: flex;
  }

  .main-wrapper,
  .sidebar-collapsed .main-wrapper {
    margin-left: 0;
  }

  .top-header {
    padding: 0 1rem;
  }

  .page-content {
    padding: 1rem;
  }
}

.d-none {
  display: none !important;
}
.d-flex {
  display: flex !important;
}

@media (min-width: 576px) {
  .d-sm-block {
    display: block !important;
  }
}

@media (min-width: 768px) {
  .d-md-flex {
    display: flex !important;
  }
}

@media (min-width: 992px) {
  .d-lg-none {
    display: none !important;
  }
  .d-lg-flex {
    display: flex !important;
  }
}

/* ─── Shadcn Components ───────────────────────────────────── */
.dashboard-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 1rem;
  margin-bottom: 1rem;
}

.stat-card {
  background: #ffffff;
  padding: 1.5rem;
  border-radius: var(--radius);
  border: 1px solid var(--admin-border);
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.stat-card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.stat-card-title {
  font-size: 0.875rem;
  font-weight: 500;
  color: var(--admin-text-main);
}

.stat-card-icon {
  width: 16px;
  height: 16px;
  color: var(--admin-text-muted);
}

.stat-card-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--admin-text-main);
  letter-spacing: -0.025em;
}

.card {
  background: #ffffff;
  border-radius: var(--radius);
  border: 1px solid var(--admin-border);
  overflow: hidden;
}

.card-header {
  padding: 1.5rem;
  background: #ffffff;
  border-bottom: 1px solid var(--admin-border);
}

.card-header h3 {
  font-size: 1rem;
  font-weight: 600;
  margin: 0;
  letter-spacing: -0.025em;
}

.card-header p {
  font-size: 0.875rem;
  color: var(--admin-text-muted);
  margin: 0.25rem 0 0 0;
}

.card-body {
  padding: 1.5rem;
}

.table-container {
  width: 100%;
  overflow-x: auto;
}

.table {
  width: 100%;
  border-collapse: collapse;
}

.table th {
  text-align: left;
  padding: 0.75rem 1rem;
  font-size: 0.75rem;
  font-weight: 500;
  color: var(--admin-text-muted);
  border-bottom: 1px solid var(--admin-border);
  background-color: #fafafa;
}

.table td {
  padding: 1rem;
  font-size: 0.875rem;
  border-bottom: 1px solid var(--admin-border);
  color: var(--admin-text-main);
}

.table tr:last-child td {
  border-bottom: none;
}

.table tr:hover td {
  background-color: #fafafa;
}

.badge {
  padding: 0.25rem 0.5rem;
  font-size: 0.7rem;
  font-weight: 600;
  border-radius: 4px;
  display: inline-flex;
  align-items: center;
  text-transform: uppercase;
}

/* ─── Buttons ────────────────────────────────────────── */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  font-size: 0.875rem;
  font-weight: 500;
  border-radius: var(--radius);
  cursor: pointer;
  transition: all 0.2s;
  text-decoration: none;
  border: 1px solid transparent;
  white-space: nowrap;
}

.btn-primary {
  background-color: var(--admin-primary);
  color: #ffffff;
}

.btn-primary:hover {
  opacity: 0.9;
}

.btn-outline {
  background-color: transparent;
  border-color: var(--admin-border);
  color: var(--admin-text-main);
}

.btn-outline:hover {
  background-color: #f4f4f5;
}

.btn-sm {
  padding: 0.25rem 0.5rem;
  font-size: 0.75rem;
  border-radius: 4px;
}

/* ─── Forms ─────────────────────────────────────────── */
.form-label {
  display: block;
  font-size: 0.875rem;
  font-weight: 500;
  color: var(--admin-text-main);
  margin-bottom: 0.375rem;
}

.form-input,
.form-select {
  width: 100%;
  padding: 0.5rem 0.75rem;
  background-color: #ffffff;
  border: 1px solid var(--admin-border);
  border-radius: var(--radius);
  font-size: 0.875rem;
  transition: all 0.2s;
  color: var(--admin-text-main);
}

.form-input:focus,
.form-select:focus {
  outline: none;
  border-color: #a1a1aa;
}

.form-input::placeholder {
  color: var(--admin-text-muted);
}
</style>
