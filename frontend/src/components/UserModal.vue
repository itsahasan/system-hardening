<template>
  <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">

      <!-- Header -->
      <div class="flex items-center justify-between p-6 border-b border-gray-100">
        <div>
          <h2 class="text-lg font-bold text-gray-900">
            {{ isEdit ? 'Edit User' : 'Create User' }}
          </h2>
          <p class="text-xs text-gray-400 mt-0.5">
            {{ actorRole === 'super_admin' ? 'Creating an admin account' : 'Creating a friend account' }}
          </p>
        </div>
        <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
      </div>

      <!-- Form -->
      <div class="p-6 space-y-4">

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="text-sm font-medium text-gray-700 mb-1 block">
              Full Name <span class="text-red-500">*</span>
            </label>
            <input v-model="form.name" type="text"
              class="input" placeholder="Jane Doe" />
          </div>

          <div>
            <label class="text-sm font-medium text-gray-700 mb-1 block">
              Username <span class="text-red-500">*</span>
            </label>
            <input v-model="form.username" type="text"
              class="input" placeholder="janedoe" />
          </div>
        </div>

        <div>
          <label class="text-sm font-medium text-gray-700 mb-1 block">
            Email <span class="text-red-500">*</span>
          </label>
          <input v-model="form.email" type="email"
            class="input" placeholder="jane@example.com" />
        </div>

        <!-- Password -->
        <div>
          <label class="text-sm font-medium text-gray-700 mb-1 block">
            Password {{ isEdit ? '(leave blank to keep)' : '*' }}
          </label>
          <div class="relative">
            <input
              :type="showPassword ? 'text' : 'password'"
              v-model="form.password"
              class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 pr-10"
              placeholder="••••••••"
            />

            <button
              type="button"
              @click="showPassword = !showPassword"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400"
            >
              {{ showPassword ? '🙈' : '👁️' }}
            </button>

            </div>
        </div>

        <!-- Confirm Password -->
        <div>
          <label class="text-sm font-medium text-gray-700 mb-1 block">
            Confirm Password {{ isEdit ? '(required if changing)' : '*' }}
          </label>



            <div class="relative">
              <input
                :type="showConfirmPassword ? 'text' : 'password'"
                v-model="confirmPassword"
                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 pr-10"
                placeholder="••••••••"
              />

              <button
                type="button"
                @click="showConfirmPassword = !showConfirmPassword"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400"
              >
                {{ showConfirmPassword ? '🙈' : '👁️' }}
              </button>
            </div>



        </div>

        <!-- Role -->
        <div v-if="!isEdit">
          <label class="text-sm font-medium text-gray-700 mb-1 block">Role</label>
          <div class="input bg-gray-50 text-gray-600">
            {{ actorRole === 'super_admin' ? '🟠 Admin' : '🟢 Friend' }}
          </div>
        </div>

        <!-- Error -->
        <div v-if="error" class="p-3 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">
          {{ error }}
        </div>

      </div>

      <!-- Footer -->
      <div class="flex gap-3 p-6 pt-0">
        <button @click="$emit('close')" class="btn-secondary">
          Cancel
        </button>

        <button @click="submit" :disabled="loading" class="btn-primary">
          <svg v-if="loading" class="w-4 h-4 animate-spin" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
          </svg>
          {{ loading ? 'Saving…' : (isEdit ? 'Save Changes' : 'Create User') }}
        </button>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const props = defineProps({ user: Object, actorRole: String });
const emit  = defineEmits(['close', 'saved']);

const isEdit = !!props.user;

const loading = ref(false);
const error = ref('');
const confirmPassword = ref('');

const targetRole = props.actorRole === 'super_admin' ? 'admin' : 'friends';

const form = ref({
  name: props.user?.name || '',
  username: props.user?.username || '',
  email: props.user?.email || '',
  password: '',
  role: targetRole,
});

// Strong password rule
function isStrongPassword(password) {
  return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/.test(password);
}

async function submit() {
  error.value = '';

  if (!form.value.name || !form.value.email || !form.value.username) {
    error.value = 'Name, username and email are required.';
    return;
  }

  // CREATE MODE
  if (!isEdit) {
    if (!form.value.password) {
      error.value = 'Password is required.';
      return;
    }

    if (!isStrongPassword(form.value.password)) {
      error.value = 'Password must be 8+ chars with uppercase, lowercase, number & symbol.';
      return;
    }

    if (form.value.password !== confirmPassword.value) {
      error.value = 'Passwords do not match.';
      return;
    }
  }

  // EDIT MODE
  if (isEdit && form.value.password) {
    if (!isStrongPassword(form.value.password)) {
      error.value = 'Password must be 8+ chars with uppercase, lowercase, number & symbol.';
      return;
    }

    if (form.value.password !== confirmPassword.value) {
      error.value = 'Passwords do not match.';
      return;
    }
  }

  loading.value = true;

  const payload = { ...form.value ,  confirm_password: confirmPassword.value
 };

  if (isEdit) payload.id = props.user.id;
  if (isEdit && !payload.password) delete payload.password;

  emit('saved', payload);

  loading.value = false;
}
</script>

<style scoped>
.input {
  @apply w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500;
}

.btn-primary {
  @apply flex-1 px-4 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-semibold hover:bg-indigo-700 flex items-center justify-center gap-2;
}

.btn-secondary {
  @apply flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50;
}
</style>