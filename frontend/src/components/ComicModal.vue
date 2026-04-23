<template>
  <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">

      <!-- Header -->
      <div class="flex items-center justify-between p-6 border-b border-gray-100">
        <h2 class="text-lg font-bold text-gray-900">
          {{ isEdit ? 'Edit Comic' : 'Add Comic' }}
        </h2>
        <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
      </div>

      <!-- Form -->
      <div class="p-6 space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Series <span class="text-red-500">*</span></label>
          <input v-model="form.serie" type="text" placeholder="e.g. Donald Duck"
            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Number</label>
            <input v-model="form.number" type="text" placeholder="e.g. 49"
              class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
            <input v-model="form.title" type="text" placeholder="Issue title"
              class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
          <textarea v-model="form.description" rows="3" placeholder="Optional description…"
            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none"></textarea>
        </div>

        <!-- Error -->
        <div v-if="error" class="p-3 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">{{ error }}</div>
      </div>

      <!-- Footer -->
      <div class="flex gap-3 p-6 pt-0">
        <button @click="$emit('close')"
          class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
          Cancel
        </button>
        <button @click="submit" :disabled="loading"
          class="flex-1 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition disabled:opacity-60 flex items-center justify-center gap-2">
          <svg v-if="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
          </svg>
          {{ loading ? 'Saving…' : (isEdit ? 'Save Changes' : 'Add Comic') }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({ comic: Object }); // null = add, object = edit
const emit  = defineEmits(['close', 'saved']);

const isEdit  = !!props.comic;
const loading = ref(false);
const error   = ref('');

const form = ref({
  serie:       props.comic?.serie       || '',
  number:      props.comic?.number      || '',
  title:       props.comic?.title       || '',
  description: props.comic?.description || '',
});

async function submit() {
  error.value = '';
  if (!form.value.serie.trim()) { error.value = 'Serie is required.'; return; }

  loading.value = true;
  emit('saved', { ...form.value, id: props.comic?.id });
}

// Parent controls loading/error via v-model:loading? — simpler: parent calls close
defineExpose({ setLoading: v => loading.value = v, setError: v => error.value = v });
</script>
