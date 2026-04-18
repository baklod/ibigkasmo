<template>
  <AdminLayout>
    <div class="admin-page">
      <!-- Page Header -->
      <div class="page-header mb-4">
        <div class="header-info">
          <Link :href="route('admin.users.index')" class="back-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Back to Users
          </Link>
          <h1 class="page-title mt-2">Add New User</h1>
          <p class="page-subtitle text-muted">Create a new system administrator or user</p>
        </div>
      </div>

      <div class="card form-card max-w-2xl">
        <div class="card-body">
          <form @submit.prevent="submit" class="admin-form">
            <div class="form-section">
              <label class="form-label" for="name">Full Name</label>
              <input
                id="name"
                type="text"
                v-model="form.name"
                class="form-input"
                :class="{ 'is-invalid': form.errors.name }"
                placeholder="Enter user's full name"
                required
              />
              <div v-if="form.errors.name" class="invalid-feedback">{{ form.errors.name }}</div>
            </div>

            <div class="form-section">
              <label class="form-label" for="username">Username</label>
              <input
                id="username"
                type="text"
                v-model="form.username"
                class="form-input"
                :class="{ 'is-invalid': form.errors.username }"
                placeholder="Enter a unique username"
                required
              />
              <div v-if="form.errors.username" class="invalid-feedback">{{ form.errors.username }}</div>
            </div>

            <div class="form-section">
              <label class="form-label" for="email">Email Address</label>
              <input
                id="email"
                type="email"
                v-model="form.email"
                class="form-input"
                :class="{ 'is-invalid': form.errors.email }"
                placeholder="Enter user's email"
                required
              />
              <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
            </div>

            <div class="form-row">
              <div class="form-section flex-1">
                <label class="form-label" for="password">Password</label>
                <input
                  id="password"
                  type="password"
                  v-model="form.password"
                  class="form-input"
                  :class="{ 'is-invalid': form.errors.password }"
                  placeholder="Create a password"
                  required
                />
                <div v-if="form.errors.password" class="invalid-feedback">{{ form.errors.password }}</div>
              </div>

              <div class="form-section flex-1">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <input
                  id="password_confirmation"
                  type="password"
                  v-model="form.password_confirmation"
                  class="form-input"
                  placeholder="Repeat the password"
                  required
                />
              </div>
            </div>

            <div class="form-actions mt-4">
              <Link :href="route('admin.users.index')" class="btn btn-outline">Cancel</Link>
              <button type="submit" class="btn btn-primary" :disabled="form.processing">
                <span v-if="form.processing">Creating...</span>
                <span v-else>Create User</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { Link, useForm } from "@inertiajs/vue3";

const form = useForm({
  name: "",
  username: "",
  email: "",
  password: "",
  password_confirmation: "",
});

const submit = () => {
  form.post(route("admin.users.store"), {
    onFinish: () => form.reset("password", "password_confirmation"),
  });
};
</script>

<style scoped>
.admin-page {
  animation: fadeIn 0.4s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  color: var(--admin-text-muted);
  text-decoration: none;
  font-size: 0.875rem;
  font-weight: 500;
  transition: color 0.2s;
}

.back-link:hover {
  color: var(--admin-primary);
}

.page-title {
  font-size: 1.875rem;
  font-weight: 800;
  color: var(--admin-text-main);
  margin-bottom: 0.5rem;
}

.page-subtitle {
  font-size: 0.95rem;
  font-weight: 500;
  color: #52525b;
}

.text-muted {
  color: #52525b !important;
}

.max-w-2xl {
  max-width: 42rem;
}

.admin-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.form-row {
  display: flex;
  gap: 1.25rem;
  flex-wrap: wrap;
}

.flex-1 {
  flex: 1;
  min-width: 250px;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
  padding-top: 1rem;
  border-top: 1px solid var(--admin-border);
}

.invalid-feedback {
  color: #ef4444;
  font-size: 0.75rem;
  margin-top: 0.25rem;
  font-weight: 500;
}

.is-invalid {
  border-color: #ef4444 !important;
}

.is-invalid:focus {
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
}

.mt-2 { margin-top: 0.5rem; }
.mt-4 { margin-top: 1rem; }
</style>
