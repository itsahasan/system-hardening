<template>
  <nav class="bg-indigo-700 text-white shadow-lg relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="flex items-center justify-between h-16">

        <!-- Brand -->
        <div class="flex items-center gap-3">
          <span class="text-2xl">📚</span>
          <router-link to="/comics" class="font-extrabold text-xl tracking-tight">
            Comic Library
          </router-link>
        </div>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center gap-6 text-sm font-medium">

          <router-link to="/comics" class="hover:text-indigo-200">
            📖 Comics
          </router-link>

          <router-link
            v-if="auth.isAdmin()"
            to="/admin/users"
            class="hover:text-indigo-200"
          >
            👥 Users
          </router-link>

          <!-- USER DROPDOWN -->
          <div class="relative ml-4 pl-4 border-l border-indigo-500" ref="dropdownRef">

            <button
              @click="userMenuOpen = !userMenuOpen"
              class="font-semibold text-sm hover:text-indigo-200"
            >
              {{ auth.state.user?.name }} ⌄
            </button>

            <div
              v-if="userMenuOpen"
              class="absolute right-0 mt-2 w-52 bg-white text-gray-800 rounded-xl shadow-lg overflow-hidden z-50"
            >

              <!-- Role -->
              <div class="px-4 py-3 border-b text-xs text-gray-500">
                Role:
                <span class="font-semibold text-gray-700 capitalize">
                  {{ roleLabel }}
                </span>
              </div>

              <!-- Profile -->
              <button
                @click="goProfile"
                class="w-full text-left px-4 py-2 hover:bg-gray-100 text-sm"
              >
                ⚙️ Edit Profile
              </button>

              <!-- Logout -->
              <button
                @click="handleLogout"
                class="w-full text-left px-4 py-2 hover:bg-red-50 text-red-600 text-sm"
              >
                🚪 Sign Out
              </button>

            </div>
          </div>

        </div>

        <!-- Mobile Button -->
        <button class="md:hidden text-2xl" @click="mobileOpen = !mobileOpen">
          ☰
        </button>

      </div>

      <!-- MOBILE MENU -->
      <div v-if="mobileOpen" class="md:hidden pb-4 space-y-3">

        <router-link
          to="/comics"
          class="block px-2 py-2 hover:bg-indigo-600 rounded"
          @click="mobileOpen = false"
        >
          📖 Comics
        </router-link>

        <router-link
          v-if="auth.isAdmin()"
          to="/admin/users"
          class="block px-2 py-2 hover:bg-indigo-600 rounded"
          @click="mobileOpen = false"
        >
          👥 Users
        </router-link>

        <!-- Mobile user -->
        <div class="border-t border-indigo-500 pt-3 px-2">

          <p class="font-semibold">
            {{ auth.state.user?.name }}
          </p>

          <p class="text-xs text-indigo-300 capitalize">
            {{ roleLabel }}
          </p>

          <button
            @click="goProfile"
            class="mt-2 w-full bg-indigo-600 px-3 py-2 rounded text-sm"
          >
            ⚙️ Edit Profile
          </button>

          <button
            @click="handleLogout"
            class="mt-2 w-full bg-red-500 px-3 py-2 rounded text-sm"
          >
            🚪 Sign Out
          </button>

        </div>

      </div>

    </div>
  </nav>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { useRouter } from 'vue-router';
import { useToast } from 'vue-toastification';
import { useAuth } from '../store/auth.js';
import api from '../assets/js/main.js';

const auth   = useAuth();
const router = useRouter();
const toast  = useToast();

const mobileOpen = ref(false);
const userMenuOpen = ref(false);
const dropdownRef = ref(null);

const roleLabel = computed(() => {
  const r = auth.state.user?.role;
  if (r === 'super_admin') return 'Super Admin';
  if (r === 'admin') return 'Admin';
  return 'Friend';
});

function goProfile() {
  userMenuOpen.value = false;
  mobileOpen.value = false;
  router.push('/profile');
}

async function handleLogout() {
  try {
    await api.post('/logout');
  } catch {}

  auth.logout();
  toast.info('Signed out');
  router.push('/login');
}

/* CLOSE DROPDOWN ON OUTSIDE CLICK */
function handleClickOutside(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
    userMenuOpen.value = false;
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>