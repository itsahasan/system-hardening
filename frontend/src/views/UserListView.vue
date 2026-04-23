<template>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
      <div>
        <h1 class="text-3xl font-extrabold text-gray-900">User Management</h1>
        <p class="text-gray-500 text-sm mt-1">{{ users.length }} registered users</p>
      </div>

      <button
        @click="openAdd"
        class="flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition"
      >
        <span class="text-base leading-none">＋</span>
        {{ auth.isSuperAdmin() ? 'Add Admin' : 'Add Friend' }}
      </button>
    </div>

    <!-- Role legend -->
    <div class="flex flex-wrap gap-3 mb-6">
      <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 text-red-700 text-xs font-medium rounded-full border border-red-200">
        🔴 Super Admin — manages admins
      </span>
      <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-orange-50 text-orange-700 text-xs font-medium rounded-full border border-orange-200">
        🟠 Admin — manages comics &amp; friends
      </span>
      <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-50 text-green-700 text-xs font-medium rounded-full border border-green-200">
        🟢 Friends — browse comics
      </span>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center py-24 text-gray-400">
      <svg class="w-7 h-7 animate-spin mr-2" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
      </svg>
      Loading users…
    </div>

    <!-- Table -->
    <div v-else class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">User</th>
            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Role</th>
            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Joined</th>
            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50 transition">

            <!-- User info -->
            <td class="px-4 py-3">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">
                  {{ user.name.charAt(0).toUpperCase() }}
                </div>
                <div>
                  <p class="font-medium text-gray-900">{{ user.name }}</p>
                  <p class="text-xs text-gray-400">{{ user.email }}</p>
                </div>
              </div>
            </td>

            <!-- Role badge -->
            <td class="px-4 py-3">
              <span :class="roleBadge(user.role)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                {{ roleLabel(user.role) }}
              </span>
            </td>

            <!-- Status -->
            <td class="px-4 py-3">
              <span :class="user.status === 'active' ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50'"
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize">
                {{ user.status }}
              </span>
            </td>

            <!-- Date -->
            <td class="px-4 py-3 text-gray-400 text-xs">
              {{ formatDate(user.created_at) }}
            </td>

            <!-- Actions -->
            <td class="px-4 py-3 text-right">
              <div class="flex items-center justify-end gap-2" v-if="canManage(user)">
                <button @click="openEdit(user)"
                  class="text-xs px-2.5 py-1 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-lg font-medium transition">
                  Edit
                </button>
                <button @click="toggleStatus(user)"
                  :class="user.status === 'active' ? 'bg-yellow-50 text-yellow-600 hover:bg-yellow-100' : 'bg-green-50 text-green-600 hover:bg-green-100'"
                  class="text-xs px-2.5 py-1 rounded-lg font-medium transition">
                  {{ user.status === 'active' ? 'Ban' : 'Unban' }}
                </button>
                <button @click="promptDelete(user)"
                  class="text-xs px-2.5 py-1 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg font-medium transition">
                  Delete
                </button>
              </div>
              <span v-else class="text-xs text-gray-300">—</span>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="!users.length" class="py-16 text-center text-gray-400">
        <div class="text-4xl mb-2">👥</div>
        <p>No users found.</p>
      </div>
    </div>

    <!-- Add/Edit user modal -->
    <UserModal
      v-if="showModal"
      :user="editingUser"
      :actor-role="auth.state.user?.role"
      @close="showModal = false"
      @saved="handleSave"
    />

    <!-- Delete confirm -->
    <ConfirmModal
      v-if="deletingUser"
      title="Delete User?"
      :message="`Remove ${deletingUser.name} from the system?`"
      @confirm="handleDelete"
      @cancel="deletingUser = null"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import { useAuth } from '../store/auth.js';
import api from '../assets/js/main.js';
import UserModal    from '../components/UserModal.vue';
import ConfirmModal from '../components/ConfirmModal.vue';

const auth  = useAuth();
const toast = useToast();

const users       = ref([]);
const loading     = ref(false);
const showModal   = ref(false);
const editingUser = ref(null);
const deletingUser = ref(null);

async function fetchUsers() {
  loading.value = true;
  try {
    const res = await api.get('/users');
    users.value = res.data.users;
  } catch { toast.error('Failed to load users.'); }
  finally   { loading.value = false; }
}

function openAdd()       { editingUser.value = null; showModal.value = true; }
function openEdit(user)  { editingUser.value = user; showModal.value = true; }
function promptDelete(u) { deletingUser.value = u; }

async function handleSave(data) {
  try {
    if (data.id) {
      await api.put(`/users/${data.id}`, data);
      toast.success('User updated!');
    } else {
      await api.post('/users', data);
      toast.success('User created!');
    }
    showModal.value = false;
    await fetchUsers();
  } catch (e) {

    const res = e.response?.data;

     // Case 1: Laravel-style / structured validation errors
  if (res?.errors && typeof res.errors === "object") {
    Object.values(res.errors).forEach((msg) => {
      // msg can be string or array
      if (Array.isArray(msg)) {
        msg.forEach((m) => toast.error(m));
      } else {
        toast.error(msg);
      }
    });

  // Case 2: single error message
  } else {
    toast.error(res?.error || res?.message || "Save failed.");
  }


  }
}

async function toggleStatus(user) {
  try {
    const res = await api.patch(`/users/${user.id}/status`);
    toast.success(`User ${res.data.status === 'active' ? 'activated' : 'banned'}.`);
    await fetchUsers();
  } catch (e) {
    toast.error(e.response?.data?.message || 'Action failed.');
  }
}

async function handleDelete() {
  const user = deletingUser.value;
  deletingUser.value = null;
  try {
    await api.delete(`/users/${user.id}`);
    toast.success('User deleted.');
    await fetchUsers();
  } catch (e) {
    toast.error(e.response?.data?.message || 'Delete failed.');
  }
}

// Can current user manage this user?
function canManage(user) {
  const myRole = auth.state.user?.role;
  const myId   = auth.state.user?.id;
  if (user.id === myId)               return false; // can't self-manage here
  if (user.role === 'super_admin')    return false;
  if (myRole === 'super_admin')       return true;  // super_admin manages anyone below
  if (myRole === 'admin' && user.role === 'friends') return true;
  return false;
}

function roleBadge(role) {
  if (role === 'super_admin') return 'bg-red-100 text-red-700';
  if (role === 'admin')       return 'bg-orange-100 text-orange-700';
  return 'bg-green-100 text-green-700';
}

function roleLabel(role) {
  if (role === 'super_admin') return '🔴 Super Admin';
  if (role === 'admin')       return '🟠 Admin';
  return '🟢 Friend';
}

function formatDate(d) {
  if (!d) return '';
  return new Date(d).toLocaleDateString('nl-NL', { day: '2-digit', month: 'short', year: 'numeric' });
}

onMounted(fetchUsers);
</script>
