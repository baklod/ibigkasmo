<template>
  <AdminLayout>
    <div class="forum-admin">
      <div class="page-header mb-6">
        <div class="header-content-wrapper">
          <div>
            <h1 class="dashboard-title">Forum Settings</h1>
            <p class="dashboard-subtitle">Monitor posts, detect spam, and manage bans</p>
          </div>
        </div>
      </div>

      <div class="grid-2 mb-6">
        <div class="card">
          <div class="card-body">
            <div class="card-title">Spam Protection</div>
            <div class="form-grid">
              <div class="form-item">
                <label class="form-label">Topics per minute (per IP)</label>
                <input v-model.number="settingsForm.topics_per_minute" type="number" min="0" class="form-input" />
              </div>
              <div class="form-item">
                <label class="form-label">Comments per minute (per IP)</label>
                <input v-model.number="settingsForm.comments_per_minute" type="number" min="0" class="form-input" />
              </div>
              <div class="form-item">
                <label class="form-label">Auto-ban minutes</label>
                <input v-model.number="settingsForm.auto_ban_minutes" type="number" min="1" class="form-input" />
              </div>
              <div class="form-item">
                <label class="form-label">Default ban minutes</label>
                <input v-model.number="settingsForm.default_ban_minutes" type="number" min="1" class="form-input" />
              </div>
            </div>
            <div class="actions">
              <button class="btn btn-primary" :disabled="settingsForm.processing" @click="saveSettings">
                {{ settingsForm.processing ? 'Saving…' : 'Save Settings' }}
              </button>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <div class="card-title">Ban an IP</div>
            <div class="form-grid">
              <div class="form-item">
                <label class="form-label">IP Address</label>
                <input v-model="banForm.ip_address" type="text" class="form-input" placeholder="e.g. 203.0.113.10" />
              </div>
              <div class="form-item">
                <label class="form-label">Ban minutes</label>
                <input v-model.number="banForm.minutes" type="number" min="1" class="form-input" />
              </div>
              <div class="form-item form-item--full">
                <label class="form-label">Reason (optional)</label>
                <input v-model="banForm.reason" type="text" class="form-input" placeholder="Spam / abuse" />
              </div>
            </div>
            <div class="actions">
              <button class="btn btn-outline" type="button" @click="prefillDefaultBan">Use Default</button>
              <button class="btn btn-primary" :disabled="banForm.processing" @click="banIp">
                {{ banForm.processing ? 'Banning…' : 'Ban IP' }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="card mb-6">
        <div class="card-body p-0">
          <div class="card-head">
            <div class="card-title">Active Bans</div>
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>IP</th>
                  <th>Reason</th>
                  <th>Banned Until</th>
                  <th class="text-right">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="activeBans.length === 0">
                  <td colspan="4" class="empty-row">No active bans</td>
                </tr>
                <tr v-for="b in activeBans" :key="b.id">
                  <td class="mono">{{ b.ip_address }}</td>
                  <td class="muted">{{ b.reason || '—' }}</td>
                  <td>{{ formatDateTime(b.banned_until) }}</td>
                  <td class="text-right">
                    <button class="btn btn-outline btn-sm" type="button" @click="unban(b.id)">
                      Unban
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="grid-2">
        <div class="card">
          <div class="card-body p-0">
            <div class="card-head">
              <div class="card-title">Recent Topics</div>
            </div>
            <div class="table-container">
              <table class="table">
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>IP</th>
                    <th>Date</th>
                    <th class="text-right">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="topics.length === 0">
                    <td colspan="4" class="empty-row">No topics yet</td>
                  </tr>
                  <tr v-for="t in topics" :key="t.id">
                    <td>
                      <div class="row-title">{{ t.title }}</div>
                      <div class="row-sub muted">{{ t.category }} · {{ t.author_name }}</div>
                    </td>
                    <td class="mono">{{ t.ip_address || '—' }}</td>
                    <td>{{ formatDateTime(t.created_at) }}</td>
                    <td class="text-right">
                      <button class="btn btn-outline btn-sm" type="button" :disabled="!t.ip_address" @click="quickBan(t.ip_address)">
                        Ban IP
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-body p-0">
            <div class="card-head">
              <div class="card-title">Recent Comments</div>
            </div>
            <div class="table-container">
              <table class="table">
                <thead>
                  <tr>
                    <th>Comment</th>
                    <th>IP</th>
                    <th>Date</th>
                    <th class="text-right">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="comments.length === 0">
                    <td colspan="4" class="empty-row">No comments yet</td>
                  </tr>
                  <tr v-for="c in comments" :key="c.id">
                    <td>
                      <div class="row-title">{{ c.body }}</div>
                      <div class="row-sub muted">{{ c.topic_title || '—' }} · {{ c.author_name }}</div>
                    </td>
                    <td class="mono">{{ c.ip_address || '—' }}</td>
                    <td>{{ formatDateTime(c.created_at) }}</td>
                    <td class="text-right">
                      <button class="btn btn-outline btn-sm" type="button" :disabled="!c.ip_address" @click="quickBan(c.ip_address)">
                        Ban IP
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

const props = defineProps({
  settings: Object,
  topics: Array,
  comments: Array,
  activeBans: Array,
})

const settingsForm = useForm({
  topics_per_minute: props.settings.topics_per_minute,
  comments_per_minute: props.settings.comments_per_minute,
  default_ban_minutes: props.settings.default_ban_minutes,
  auto_ban_minutes: props.settings.auto_ban_minutes,
})

const banForm = useForm({
  ip_address: '',
  minutes: props.settings.default_ban_minutes,
  reason: '',
})

function saveSettings() {
  settingsForm.post(route('admin.forum.settings.update'))
}

function prefillDefaultBan() {
  banForm.minutes = settingsForm.default_ban_minutes
}

function banIp() {
  banForm.post(route('admin.forum.bans.store'), {
    onSuccess: () => banForm.reset('ip_address', 'reason'),
  })
}

function quickBan(ip) {
  banForm.ip_address = ip
  prefillDefaultBan()
  banIp()
}

function unban(id) {
  useForm({}).put(route('admin.forum.bans.unban', id))
}

function formatDateTime(iso) {
  try {
    return new Date(iso).toLocaleString('en-PH', { year: 'numeric', month: 'short', day: '2-digit', hour: '2-digit', minute: '2-digit' })
  } catch {
    return iso
  }
}
</script>

<style scoped>
.forum-admin {
  padding-bottom: 2rem;
}

.header-content-wrapper {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 1.5rem;
}

.grid-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.form-item--full {
  grid-column: 1 / -1;
}

.actions {
  display: flex;
  justify-content: flex-end;
  gap: 0.75rem;
  margin-top: 1rem;
}

.card-head {
  padding: 1rem 1.25rem;
  border-bottom: 1px solid var(--admin-border);
  background: #fafafa;
}

.card-title {
  font-weight: 800;
}

.table-container {
  overflow-x: auto;
}

.empty-row {
  padding: 1.25rem;
  text-align: center;
  color: var(--admin-text-muted);
}

.row-title {
  font-weight: 700;
  color: var(--admin-text);
}

.row-sub {
  font-size: 0.8rem;
}

.muted {
  color: var(--admin-text-muted);
}

.mono {
  font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
  font-size: 0.85rem;
}

@media (max-width: 1024px) {
  .grid-2 {
    grid-template-columns: 1fr;
  }
  .form-grid {
    grid-template-columns: 1fr;
  }
}
</style>

