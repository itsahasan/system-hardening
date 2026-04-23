<template>
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow overflow-hidden flex flex-col">

    <!-- Cover placeholder or image -->
    <div class="h-40 bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center text-6xl select-none">
      {{ coverEmoji }}
    </div>

    <!-- Content -->
    <div class="p-4 flex-1 flex flex-col">
      <div class="flex items-start justify-between gap-2 mb-1">
        <h3 class="font-bold text-gray-900 text-sm leading-snug">{{ comic.serie }}</h3>
        <span class="shrink-0 text-xs bg-indigo-100 text-indigo-700 font-mono px-2 py-0.5 rounded-full">
          #{{ comic.number || '—' }}
        </span>
      </div>

      <p v-if="comic.title && comic.title !== comic.serie" class="text-xs text-gray-500 mb-2 italic">
        {{ comic.title }}
      </p>

      <p v-if="comic.description" class="text-xs text-gray-600 line-clamp-2 mb-3">
        {{ comic.description }}
      </p>

      <div class="mt-auto pt-2 border-t border-gray-50 flex items-center justify-between">
        <span class="text-xs text-gray-400">
          {{ formatDate(comic.created_at) }}
        </span>

        <!-- Admin actions -->
        <div v-if="canEdit" class="flex gap-2">
          <button
            @click="$emit('edit', comic)"
            class="text-xs text-indigo-600 hover:text-indigo-800 font-medium transition"
          >
            Edit
          </button>
          <button
            @click="$emit('delete', comic)"
            class="text-xs text-red-500 hover:text-red-700 font-medium transition"
          >
            Delete
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useAuth } from '../store/auth.js';

const props = defineProps({ comic: Object });
defineEmits(['edit', 'delete']);

const auth    = useAuth();
const canEdit = computed(() => auth.isAdmin());

const emojis = ['📖', '🦸', '🦄', '🌟', '🎭', '🚀', '🦊', '🐭', '🦆', '🎪'];
const coverEmoji = computed(() => {
  const idx = (props.comic.id || 0) % emojis.length;
  return emojis[idx];
});

function formatDate(dateStr) {
  if (!dateStr) return '';
  return new Date(dateStr).toLocaleDateString('nl-NL', { day: '2-digit', month: 'short', year: 'numeric' });
}
</script>
