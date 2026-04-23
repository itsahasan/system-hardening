<template>
  <div
    class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 flex items-center justify-center p-4"
  >
    <div class="w-full max-w-md">
      <!-- Header -->
      <div class="text-center mb-8">
        <div
          class="w-20 h-20 bg-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-indigo-200 text-4xl"
        >
          📚
        </div>
        <h1 class="text-3xl font-extrabold text-gray-900">Comic Library</h1>
        <p class="text-gray-500 mt-1 text-sm">
          Sign in to browse the collection
        </p>
      </div>

      <!-- Card -->
      <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Welcome back</h2>

        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5"
              >Email or Username</label
            >
            <input
              v-model="form.email"
              @keyup.enter="login"
              type="text"
              placeholder="you@example.com"
              class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5"
              >Password</label
            >
            <input
              v-model="form.password"
              @keyup.enter="login"
              type="password"
              placeholder="••••••••"
              class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
            />
          </div>

          <!-- Error -->
          <div
            v-if="error"
            class="p-3 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm"
          >
            {{ error }}
          </div>

          <button
            @click="login"
            :disabled="loading"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition flex items-center justify-center gap-2 disabled:opacity-60"
          >
            <svg
              v-if="loading"
              class="w-4 h-4 animate-spin"
              fill="none"
              viewBox="0 0 24 24"
            >
              <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
              />
              <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
              />
            </svg>
            {{ loading ? "Signing in…" : "Sign In" }}
          </button>
        </div>

        <!-- Role hints -->
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue"
import { useRouter, useRoute } from "vue-router"
import { useToast } from "vue-toastification"
import { useAuth } from "../store/auth.js"
import api from "../assets/js/main.js"

const router = useRouter()
const route = useRoute()
const toast = useToast()
const auth = useAuth()

const form = ref({ email: "", password: "" })
const loading = ref(false)
const error = ref("")

async function login() {
  error.value = ""
  if (!form.value.email || !form.value.password) {
    error.value = "Please enter your email and password."
    return
  }
  loading.value = true
  try {
    const res = await api.post("/login", form.value)

    console.log(res?.data)

    auth.login(res.data.token, res.data.user)
    localStorage.setItem("refresh_token", res.data.refresh_token)

    toast.success(`Welcome, ${res.data.user.name}!`)
    router.push(route.query.redirect || "/comics")
  } catch (e) {
    console.log(e)
    error.value =
      e.response?.data?.message ||
      e.response?.data?.error ||
      "Invalid credentials"
  } finally {
    loading.value = false
  }
}
</script>
