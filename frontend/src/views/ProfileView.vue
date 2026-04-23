<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6">

      <!-- Header -->
      <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Profile</h1>
        <p class="text-sm text-gray-500">Update your account information</p>
      </div>

      <!-- NAME -->
      <div class="mb-4">
        <label class="text-sm font-medium text-gray-700">Name</label>
        <input v-model="form.name" class="input" />
        <p v-if="errors?.name" class="text-red-500 text-xs mt-1">{{ errors.name }}</p>
      </div>

      <!-- USERNAME ✅ FIX ADDED -->
      <div class="mb-4">
        <label class="text-sm font-medium text-gray-700">Username</label>
        <input v-model="form.username" class="input" />
        <p v-if="errors?.username" class="text-red-500 text-xs mt-1">{{ errors.username }}</p>
      </div>

      <!-- EMAIL -->
      <div class="mb-4">
        <label class="text-sm font-medium text-gray-700">Email</label>
        <input v-model="form.email" class="input" />
        <p v-if="errors?.email" class="text-red-500 text-xs mt-1">{{ errors.email }}</p>
      </div>

      <!-- PASSWORD -->
      <div class="mb-4">
        <label class="text-sm font-medium text-gray-700">New Password</label>

        <div class="relative">
          <input
            :type="showPass ? 'text' : 'password'"
            v-model="form.password"
            class="input pr-10"
            placeholder="Leave blank if not changing"
          />

          <button type="button"
            class="absolute right-3 top-2.5 text-gray-500"
            @click="showPass = !showPass">
            {{ showPass ? '🙈' : '👁️' }}
          </button>
        </div>

        <p v-if="errors?.password" class="text-red-500 text-xs mt-1">{{ errors.password }}</p>
      </div>

      <!-- CONFIRM PASSWORD -->
      <div class="mb-4">
        <label class="text-sm font-medium text-gray-700">Confirm Password</label>

        <div class="relative">
          <input
            :type="showConfirm ? 'text' : 'password'"
            v-model="confirmPassword"
            class="input pr-10"
          />

          <button type="button"
            class="absolute right-3 top-2.5 text-gray-500"
            @click="showConfirm = !showConfirm">
            {{ showConfirm ? '🙈' : '👁️' }}
          </button>
        </div>

        <p v-if="errors?.confirm_password" class="text-red-500 text-xs mt-1">
          {{ errors.confirm_password }}
        </p>
      </div>

      <!-- ERROR -->
      <p v-if="error" class="bg-red-50 text-red-600 p-2 rounded text-sm mb-3">
        {{ error }}
      </p>

      <!-- BUTTON -->
      <button
        @click="updateProfile"
        :disabled="loading"
        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl font-semibold flex items-center justify-center">

        {{ loading ? 'Saving...' : 'Update Profile' }}

      </button>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '../assets/js/main.js';
import { useAuth } from '../store/auth.js';
import { useToast } from 'vue-toastification';

const auth = useAuth();
const toast = useToast();

const form = ref({
  name: '',
  username: '',
  email: '',
  password: ''
});

const confirmPassword = ref('');
const loading = ref(false);
const error = ref('');
const errors = ref({});

const showPass = ref(false);
const showConfirm = ref(false);

/* LOAD PROFILE */
async function fetchProfile() {
  try {
    const res = await api.get('/profile');

    form.value = {
      name: res.data.user.name,
      username: res.data.user.username,
      email: res.data.user.email,
      password: ''
    };

  } catch (e) {
    console.log(e);
  }
}

/* UPDATE PROFILE */
async function updateProfile() {
  error.value = '';
  errors.value = {};

  if (!form.value.name || !form.value.email || !form.value.username) {
    error.value = 'Name, username and email required';
    return;
  }

  if (form.value.password) {
    if (form.value.password !== confirmPassword.value) {
      error.value = 'Passwords do not match';
      return;
    }
  }

  loading.value = true;

  try {
    const res = await api.put('/profile', {
      ...form.value,
      confirm_password: confirmPassword.value
    });

    // update global auth (IMPORTANT)
    auth.login(auth.state.token, res.data.user);

    toast.success('Profile updated successfully');

  } catch (e) {
    const res = e.response?.data;

    if (res?.errors) {
      errors.value = res.errors;
    } else {
      error.value = res?.message || 'Update failed';
    }
  }

  loading.value = false;
}

onMounted(fetchProfile);
</script>

<style scoped>
.input {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 10px;
  font-size: 14px;
}
</style>