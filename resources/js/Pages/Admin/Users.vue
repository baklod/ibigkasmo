<template>
  <AdminLayout>
    <div class="admin-page">
      <!-- Page Header -->
      <div class="page-header mb-6">
        <div class="header-info">
          <h1 class="dashboard-title">Users</h1>
          <p class="dashboard-subtitle">Manage system administrators and users</p>
        </div>
        <div class="header-actions">
          <Link :href="route('admin.users.create')" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            Add User
          </Link>
        </div>
      </div>

      <!-- Filters -->
      <div class="card mb-6">
        <div class="card-body">
          <div class="filter-grid">
            <div class="filter-item search">
              <label class="form-label">Search</label>
              <input
                type="text"
                v-model="filterForm.search"
                class="form-input"
                placeholder="Search by name or email..."
                @keyup.enter="applyFilters"
              />
            </div>
            <div class="filter-actions">
              <button @click="applyFilters" class="btn btn-primary">Filter</button>
              <button @click="resetFilters" class="btn btn-outline">Reset</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Users Table -->
      <div class="card">
        <div class="card-body p-0">
          <div v-if="users.data.length === 0" class="empty-state">
            <svg class="empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <p class="text-muted-foreground">No users found.</p>
          </div>

          <div v-else class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th style="width: 80px">ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th class="d-none d-sm-table-cell text-right">Joined Date</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="user in users.data" :key="user.id">
                  <td class="text-muted-foreground">#{{ user.id }}</td>
                  <td class="font-medium">{{ user.name }}</td>
                  <td>{{ user.email }}</td>
                  <td class="d-none d-sm-table-cell text-right text-muted-foreground">
                    {{ formatDate(user.created_at) }}
                  </td>
                </tr>
              </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination-container" v-if="users.links.length > 3">
              <div class="pagination-info d-none d-md-block text-muted-foreground">
                Showing {{ users.from }} to {{ users.to }} of {{ users.total }} users
              </div>
              <div class="pagination-links">
                <Link
                  v-for="(link, index) in users.links"
                  :key="index"
                  :href="link.url"
                  :class="['pagination-link', { active: link.active, disabled: !link.url }]"
                  v-html="link.label"
                  preserve-scroll
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { Link, useForm } from "@inertiajs/vue3";

const props = defineProps({
  users: Object,
  filters: Object,
});

const filterForm = useForm({
  search: props.filters.search || "",
});

const applyFilters = () => {
  filterForm.get(route("admin.users.index"), {
    preserveState: true,
    preserveScroll: true,
  });
};

const resetFilters = () => {
  filterForm.search = "";
  applyFilters();
};

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
  });
};
</script>

<style scoped>
.admin-page {
  animation: fadeIn 0.4s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: translateY(0); }
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  flex-wrap: wrap;
  gap: 1rem;
}

.text-right {
  text-align: right;
}

/* Filters */
.filter-grid {
  display: flex;
  gap: 1.25rem;
  align-items: flex-end;
  flex-wrap: wrap;
}

.filter-item.search {
  flex: 1;
  min-width: 250px;
}

.filter-actions {
  display: flex;
  gap: 0.75rem;
}

/* Empty State */
.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
}

.empty-icon {
  width: 48px;
  height: 48px;
  color: #a1a1aa;
}

/* Pagination */
.pagination-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  border-top: 1px solid var(--admin-border);
}

.pagination-links {
  display: flex;
  gap: 0.25rem;
}

.pagination-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 32px;
  height: 32px;
  padding: 0 0.5rem;
  font-size: 0.875rem;
  font-weight: 500;
  color: #18181b;
  text-decoration: none;
  border-radius: 4px;
  border: 1px solid #e4e4e7;
  background: #ffffff;
  transition: all 0.2s;
}

.pagination-link:hover:not(.disabled) {
  background-color: #f4f4f5;
}

.pagination-link.active {
  background: #18181b;
  border-color: #18181b;
  color: #ffffff;
}

.pagination-link.disabled {
  opacity: 0.5;
  cursor: not-allowed;
  background: #fafafa;
}
</style>
