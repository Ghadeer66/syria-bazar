<template>
  <div
    class="bg-white rounded-2xl shadow-sm hover:shadow-lg transition-all duration-500 cursor-pointer group border border-neutral-200/60 overflow-hidden relative"
    @click="$emit('view', product.id)"
  >
    <div class="relative aspect-square bg-neutral-light overflow-hidden">
      <img
        :src="productImage"
        :alt="product.name"
        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-in-out"
      />
      <!-- Badges Container -->
      <div class="absolute top-3 right-3 flex flex-col gap-2 items-end z-10">
        <span
          v-if="product.condition"
          :class="product.condition === 'new' ? 'bg-primary/90 text-white backdrop-blur-sm' : 'bg-accent/90 text-white backdrop-blur-sm'"
          class="px-3 py-1 rounded-full text-[10px] font-bold shadow-sm uppercase tracking-wider"
        >
          {{ isJob ? (translations[product.condition] || product.condition) : (translations['condition_' + product.condition] || translations[product.condition] || product.condition) }}
        </span>
      </div>
      
      <button 
        @click.stop="toggleBookmark"
        class="absolute top-3 left-3 w-9 h-9 flex items-center justify-center rounded-full transition-all duration-300 z-20 group/btn"
        :class="isBookmarked ? 'bg-white text-primary shadow-md scale-110' : 'bg-white/70 hover:bg-white backdrop-blur-md text-neutral-600 hover:text-primary shadow-sm'"
      >
        <svg class="w-5 h-5 transition-transform duration-300 group-hover/btn:scale-110" :fill="isBookmarked ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
           <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
        </svg>
      </button>

        <!-- Location Badge (moved to image corner) -->
         <div v-if="product.city" class="absolute bottom-2 left-2 max-w-[80%]">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-black/40 backdrop-blur-md text-white border border-white/10 text-[10px] font-medium truncate w-full">
               <span class="truncate">📍 {{ product.city }}</span>
            </span>
         </div>
    </div>

    <div class="p-4 flex flex-col h-[130px]">
      <div class="mb-1">
        <p v-if="product.categories && product.categories.length > 0" class="text-[10px] font-bold text-primary/80 uppercase tracking-widest mb-1.5">
          {{ getCategoryName(product.categories[0].name) }}
        </p>
        <h3 class="font-bold text-neutral-800 text-base leading-snug line-clamp-2 group-hover:text-primary transition-colors duration-300" :title="product.name">
          {{ product.name }}
        </h3>
      </div>
      
      <div class="mt-auto pt-3 border-t border-neutral-100 flex items-end justify-between">
        <span class="text-xl font-extrabold text-neutral-900 tracking-tight">${{ Number(product.price).toLocaleString() }}</span>
        
        <span
          v-if="product.stock > 0"
          class="text-[10px] font-bold text-green-600 bg-green-50 px-2 py-1 rounded-md border border-green-100 flex items-center gap-1.5"
        >
          <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
          {{ translations.in_stock }}
        </span>
        <span v-else class="text-[10px] font-bold text-red-600 bg-red-50 px-2 py-1 rounded-md border border-red-100">
          {{ translations.out_of_stock }}
        </span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useBookmarkStore } from '../stores/bookmarks';

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
});

defineEmits(['view']);

const translations = window.translations;
const bookmarkStore = useBookmarkStore();

const isBookmarked = computed(() => bookmarkStore.isBookmarked(props.product.id));
const isJob = computed(() => props.product.type === 'job');

const toggleBookmark = () => {
  bookmarkStore.toggleBookmark(props.product);
};

const productImage = computed(() => {
  if (props.product.images && props.product.images.length > 0) {
    return props.product.images[0].url;
  }
  // Default image
  return 'https://images.unsplash.com/photo-1560393464-5c69a73c5770?q=80&w=1965&auto=format&fit=crop';
});

const getCategoryName = (name) => {
  if (!name) return '';
  const key = 'category_' + name.toLowerCase().replace(/ & /g, '_').replace(/ /g, '_');
  return translations[key] || name;
};
</script>
