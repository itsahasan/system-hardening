<template>
  <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center">
      <div class="text-4xl mb-3">⚠️</div>
      <h3 class="text-lg font-bold text-gray-900 mb-2">{{ title }}</h3>
      <p class="text-sm text-gray-500 mb-6">{{ message }}</p>
      <div class="flex gap-3">
        <button @click="$emit('cancel')"
          class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
          Cancel
        </button>
        <button @click="$emit('confirm')"
          class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition">
          Delete
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({ title: String, message: String });
defineEmits(['confirm', 'cancel']);
</script>
