<template>
  <div class="min-h-screen pt-24 pb-20 bg-neutral-light">
    <div class="container mx-auto px-4 max-w-6xl">
      <h1 class="text-4xl font-black text-neutral-dark mb-8">{{ translations.bookmarks }}</h1>

      <div v-if="loading" class="flex justify-center p-12">
        <div class="w-10 h-10 border-4 border-primary/20 border-t-primary rounded-full animate-spin"></div>
      </div>

      <div v-else-if="bookmarks.length === 0" class="bg-white rounded-[2.5rem] p-12 text-center shadow-xl border border-neutral-brown/10">
        <div class="w-24 h-24 bg-neutral-light rounded-full flex items-center justify-center mx-auto mb-6 text-neutral-gray">
          <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" /></svg>
        </div>
        <p class="text-neutral-gray mb-8">No saved items yet.</p>
        <router-link to="/" class="inline-block px-10 py-4 bg-primary text-white font-black rounded-2xl shadow-xl shadow-primary/20 hover:scale-105 transition-all">
          {{ translations.back_to_shop }}
        </router-link>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div 
          v-for="bookmark in bookmarks" 
          :key="bookmark.id"
          class="bg-white rounded-[2rem] overflow-hidden shadow-lg border border-neutral-light hover:shadow-xl transition-all group"
        >
          <div class="relative h-64 overflow-hidden">
             <img 
               v-if="bookmark.product.images && bookmark.product.images.length > 0"
               :src="bookmark.product.images[0].url" 
               class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
             />
             <div v-else class="w-full h-full bg-neutral-light flex items-center justify-center text-neutral-gray/30">
               <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
             </div>
             
             <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4">
                <router-link :to="'/products/' + bookmark.product.id" class="p-3 bg-white rounded-full text-neutral-dark hover:text-primary transition-colors">
                   <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                </router-link>
                <button @click="removeBookmark(bookmark.product)" class="p-3 bg-white rounded-full text-red-500 hover:bg-red-50 transition-colors">
                   <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" /></svg>
                </button>
             </div>
          </div>
          
          <div class="p-6">
             <h3 class="font-black text-xl text-neutral-dark mb-2 truncate">{{ bookmark.product.name }}</h3>
             <p class="text-primary font-bold text-lg">${{ bookmark.product.price }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, computed } from 'vue';
import { useBookmarkStore } from '../stores/bookmarks';

const bookmarkStore = useBookmarkStore();
const translations = window.translations || { bookmarks: 'Saved Items', back_to_shop: 'Back to Shop' };

const bookmarks = computed(() => bookmarkStore.bookmarks);
const loading = computed(() => bookmarkStore.loading);

const removeBookmark = (product) => {
    bookmarkStore.toggleBookmark(product);
};

onMounted(() => {
    bookmarkStore.fetchBookmarks();
});
</script>
