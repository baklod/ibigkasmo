<template>
  <AdminLayout>
    <div class="admin-page">
      <!-- Page Header -->
      <div class="page-header mb-4">
        <div class="header-info">
          <Link :href="route('admin.categories.index')" class="back-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Back to Categories
          </Link>
          <h1 class="page-title mt-2">Add New Category</h1>
          <p class="page-subtitle text-muted">Create a new reporting category</p>
        </div>
      </div>

      <div class="card form-card max-w-2xl">
        <div class="card-body">
          <form @submit.prevent="submit" class="admin-form">
            <div class="form-section">
              <label class="form-label" for="name">Category Name</label>
              <input
                id="name"
                type="text"
                v-model="form.name"
                class="form-input"
                :class="{ 'is-invalid': form.errors.name }"
                placeholder="Enter category name"
                required
              />
              <div v-if="form.errors.name" class="invalid-feedback">{{ form.errors.name }}</div>
            </div>

            <div class="form-section">
              <label class="form-label" for="description">Description</label>
              <textarea
                id="description"
                v-model="form.description"
                class="form-input"
                rows="4"
                :class="{ 'is-invalid': form.errors.description }"
                placeholder="Enter category description..."
              ></textarea>
              <div v-if="form.errors.description" class="invalid-feedback">{{ form.errors.description }}</div>
            </div>

            <div class="form-section">
              <label class="form-label" for="status">Active Status</label>
              <select
                id="status"
                v-model="form.is_active"
                class="form-select"
                :class="{ 'is-invalid': form.errors.is_active }"
                required
              >
                <option :value="1">Active</option>
                <option :value="0">Inactive</option>
              </select>
              <div v-if="form.errors.is_active" class="invalid-feedback">{{ form.errors.is_active }}</div>
            </div>

            <div class="form-actions mt-4">
              <Link :href="route('admin.categories.index')" class="btn btn-outline">Cancel</Link>
              <button type="submit" class="btn btn-primary" :disabled="form.processing">
                <span v-if="form.processing">Creating...</span>
                <span v-else>Create Category</span>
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
  description: "",
  is_active: 1,
});

const submit = () => {
  form.post(route("admin.categories.store"));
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
