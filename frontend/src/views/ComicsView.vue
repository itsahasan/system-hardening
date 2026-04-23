<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Page header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
      <div>
        <h1 class="text-3xl font-extrabold text-gray-900">Comic Collection</h1>
        <p class="text-gray-500 text-sm mt-1">{{ comics.length }} comics in the library</p>
      </div>

      <div class="flex items-center gap-3">
        <!-- Search -->
        <div class="relative">
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">🔍</span>
          <input
            v-model="search"
            @input="debouncedSearch"
            type="text"
            placeholder="Search series or title…"
            class="pl-8 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 w-56"
          />
        </div>

        <!-- Add comic — admin only -->
        <button
          v-if="auth.isAdmin()"
          @click="openAdd"
          class="flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition shadow-sm"
        >
          <span class="text-base leading-none">＋</span> Add Comic
        </button>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center py-24 text-gray-400">
      <svg class="w-8 h-8 animate-spin mr-3" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
      </svg>
      Loading comics…
    </div>

    <!-- Empty state -->
    <div v-else-if="!comics.length" class="text-center py-24">
      <div class="text-5xl mb-4">📭</div>
      <p class="text-gray-500">No comics found{{ search ? ' for "' + search + '"' : '' }}.</p>
      <button v-if="auth.isAdmin()" @click="openAdd" class="mt-4 text-indigo-600 font-semibold hover:underline text-sm">
        Add your first comic →
      </button>
    </div>

    <!-- Grid -->
    <div v-else class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5">
      <ComicCard
        v-for="comic in comics"
        :key="comic.id"
        :comic="comic"
        @edit="openEdit"
        @delete="promptDelete"
      />
    </div>

    <!-- Add / Edit modal -->
    <ComicModal
      v-if="showModal"
      :comic="editingComic"
      @close="showModal = false"
      @saved="handleSave"
      ref="modalRef"
    />

    <!-- Delete confirm -->
    <ConfirmModal
      v-if="deletingComic"
      title="Delete Comic?"
      :message="`Remove &quot;${deletingComic.serie}&quot; from the library? This cannot be undone.`"
      @confirm="handleDelete"
      @cancel="deletingComic = null"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import { useAuth } from '../store/auth.js';
import api from '../assets/js/main.js';
import ComicCard    from '../components/ComicCard.vue';
import ComicModal   from '../components/ComicModal.vue';
import ConfirmModal from '../components/ConfirmModal.vue';

const auth  = useAuth();
const toast = useToast();

const comics        = ref([]);
const loading       = ref(false);
const search        = ref('');
const showModal     = ref(false);
const editingComic  = ref(null);
const deletingComic = ref(null);
const modalRef      = ref(null);

// Debounce search
let searchTimer = null;
function debouncedSearch() {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(fetchComics, 300);
}

async function fetchComics() {
  loading.value = true;
  try {
    const params = search.value ? { search: search.value } : {};
    const res    = await api.get('/comics', { params });
    comics.value = res.data.comics;
  } catch (e) {
    toast.error('Failed to load comics.');
  } finally {
    loading.value = false;
  }
}

function openAdd() {
  editingComic.value = null;
  showModal.value    = true;
}

function openEdit(comic) {
  editingComic.value = comic;
  showModal.value    = true;
}

function promptDelete(comic) {
  deletingComic.value = comic;
}

async function handleSave(data) {
  modalRef.value?.setLoading(true);
  try {
    if (data.id) {
      await api.put(`/comics/${data.id}`, data);
      toast.success('Comic updated!');
    } else {
      await api.post('/comics', data);
      toast.success('Comic added!');
    }
    showModal.value = false;
    await fetchComics();
  } catch (e) {



    console.log(e.response)

    if(e.response?.data?.errors){

      const errors = e.response.data.errors;

      console.log(errors)

     const formatted = Object.entries(errors)
    .map(([field, msgs]) => {
      // ensure msgs is always array
      const messageArray = Array.isArray(msgs) ? msgs : [msgs];
      return `${field}: ${messageArray.join(', ')}`;
    })
    .join('\n');

  modalRef.value?.setError(formatted);

        modalRef.value?.setError(formatted);
    }else{

          const msg = e.response?.data?.error || e.response?.data?.message || 'Save failed.';
          modalRef.value?.setError(msg);

    }


    modalRef.value?.setLoading(false);
  }
}

async function handleDelete() {
  const comic = deletingComic.value;
  deletingComic.value = null;
  try {
    await api.delete(`/comics/${comic.id}`);
    toast.success('Comic deleted.');
    await fetchComics();
  } catch {
    toast.error('Delete failed.');
  }
}

onMounted(fetchComics);
</script>
