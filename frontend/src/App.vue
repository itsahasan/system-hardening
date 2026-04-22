<template>
  <div class="min-h-screen bg-gray-50">
    <Navbar v-if="auth.isLoggedIn()" />
    <router-view />
  </div>
</template>

<script setup>
import Navbar from './components/Navbar.vue';
import { useAuth } from './store/auth.js';
const auth = useAuth();
</script>
