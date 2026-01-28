<template>
  <div class="min-h-screen pt-24 bg-gradient-to-br from-neutral-light via-white to-primary/5 pb-20 overflow-x-hidden">
    <div class="container mx-auto px-4 relative">
      <!-- Decor Backdrop -->
      <div class="absolute top-0 -left-64 w-[600px] h-[600px] bg-primary/5 rounded-full blur-[120px] -z-10 animate-pulse"></div>
      <div class="absolute bottom-0 -right-64 w-[600px] h-[600px] bg-accent/5 rounded-full blur-[120px] -z-10 animate-pulse delay-700"></div>

      <!-- Back button -->
      <button 
        @click="$router.push('/')" 
        class="inline-flex items-center px-6 py-3 bg-white/40 backdrop-blur-xl rounded-full text-primary font-black mb-12 shadow-sm border border-white/50 hover:shadow-2xl hover:-translate-y-1 transition-all group z-10 relative"
      >
        <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        {{ translations.back_to_shop }}
      </button>

      <div v-if="loading" class="flex justify-center items-center h-[60vh]">
        <div class="relative w-20 h-20">
          <div class="absolute inset-0 border-4 border-primary/20 rounded-full"></div>
          <div class="absolute inset-0 border-4 border-primary border-t-transparent rounded-full animate-spin"></div>
        </div>
      </div>

      <div v-else-if="product" class="animate-fade-in-up max-w-4xl mx-auto">
        <!-- Compact Consolidated Frame -->
        <div class="bg-white/50 backdrop-blur-3xl border border-white/80 rounded-[2.5rem] shadow-[0_40px_100px_-20px_rgba(0,0,0,0.1)] overflow-hidden">
          <div class="grid lg:grid-cols-10">
            
            <!-- Left Side: Image Section (Compact) -->
            <div class="lg:col-span-5 p-2 bg-white/20">
              <div class="relative group h-full overflow-hidden rounded-[2rem]">
                <img 
                  :src="activeImage" 
                  :alt="product.name" 
                  class="w-full h-full object-cover transition-all duration-1000 group-hover:scale-105"
                />
                
                <!-- Floating Thumbnails on Image (Creative) -->
                <div v-if="product.images && product.images.length > 1" class="absolute bottom-6 left-6 flex gap-3 p-2 bg-white/40 backdrop-blur-md rounded-2xl border border-white/40">
                  <button 
                    v-for="(img, idx) in product.images" 
                    :key="idx"
                    @click="activeImage = img.url"
                    class="w-12 h-12 rounded-xl overflow-hidden border-2 transition-all"
                    :class="activeImage === img.url ? 'border-primary' : 'border-transparent opacity-60'"
                  >
                    <img :src="img.url" class="w-full h-full object-cover" />
                  </button>
                </div>

                <!-- Floating Price Tag -->
                <div class="absolute top-6 right-6 px-4 py-2 bg-primary/95 backdrop-blur-md rounded-xl shadow-xl">
                   <p class="text-[8px] font-black text-white/70 uppercase tracking-widest">{{ translations.price_usd }}</p>
                   <p class="text-2xl font-black text-white">${{ product.price }}</p>
                </div>
              </div>
            </div>

            <!-- Right Side: Details Section -->
            <div class="lg:col-span-5 p-8 md:p-12 flex flex-col justify-center">
              <div class="space-y-8">
                <div>
                  <div class="inline-flex items-center gap-2 mb-4">
                    <span class="w-2 h-2 bg-primary rounded-full animate-ping"></span>
                    <span v-if="product.categories && product.categories.length > 0" class="text-[9px] font-black text-primary uppercase tracking-[0.2em]">
                      {{ getCategoryName(product.categories[0].name) }}
                    </span>
                    <span v-else class="text-[9px] font-black text-primary uppercase tracking-[0.2em]">
                      Essential
                    </span>
                    <span v-if="product.city" class="ml-2 px-2 py-0.5 bg-neutral-light rounded text-[9px] font-bold text-neutral-gray lowercase tracking-widest relative -top-px">
                       📍 {{ product.city }}
                    </span>
                  </div>
                  <h1 class="text-4xl font-black text-neutral-dark leading-tight tracking-tight">
                    {{ product.name }}
                  </h1>
                </div>

                <p class="text-base text-neutral-gray leading-relaxed font-medium">
                  {{ product.description || 'Discover perfection in every detail. Designed for performance, styled for elegance.' }}
                </p>

                <!-- Pricing Micro-Panel -->
                <div class="p-4 bg-neutral-light/50 rounded-2xl border border-white space-y-3">
                  <div class="flex justify-between items-center text-sm font-bold">
                    <span class="text-neutral-gray text-[10px] uppercase tracking-widest">{{ isJob ? translations.salary : (isRealEstate && product.condition === 'for_rent' ? translations.rent_price : translations.price_syp) }}</span>
                    <span class="text-neutral-dark">{{ isJob ? '$' + product.price + (product.condition === 'full_time' ? '/mo' : '') : formatSYP(product.price * 15000) + ' SYP' }}</span>
                  </div>
                  <div class="h-px bg-white"></div>
                  <div class="flex justify-between items-center text-sm font-bold">
                    <span class="text-accent text-[10px] uppercase tracking-widest">{{ isJob ? translations.job_type : (isRealEstate ? translations.property_status : translations.price_new_currency) }}</span>
                    <div class="flex items-center gap-2">
                      <span class="text-accent">{{ isJob || isRealEstate ? translations[product.condition] || translations['condition_' + product.condition] || product.condition : formatSYP(product.price * 150) }}</span>
                      <span v-if="!isJob && !isRealEstate" class="text-[7px] bg-accent text-white px-1.5 py-0.5 rounded">NEW</span>
                    </div>
                  </div>
                </div>

                <div class="flex flex-col gap-3">
                  <button 
                    @click="toggleBookmark" 
                    class="w-full py-4 font-black rounded-2xl transition-all transform hover:scale-[1.02] active:scale-95 shadow-xl flex items-center justify-center gap-3 border-2"
                    :class="[
                      isBookmarked 
                        ? 'bg-neutral-light text-neutral-dark border-neutral-dark/10' 
                        : 'bg-primary text-white border-primary shadow-primary/20 hover:bg-neutral-dark hover:border-neutral-dark'
                    ]"
                  >
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                    </svg>
                    <span>{{ isBookmarked ? translations.saved : translations.save_for_later }}</span>
                  </button>
                  
                  <div class="flex gap-3">
                    <button 
                      v-if="isLoggedIn"
                      @click="startChat"
                      class="flex-1 py-4 bg-accent text-white font-black rounded-2xl hover:bg-accent-dark transition-all transform hover:scale-[1.02] active:scale-95 shadow-xl shadow-accent/20 flex items-center justify-center gap-3"
                    >
                      <svg v-if="isJob" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                      <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                      </svg>
                      <span>{{ isJob ? translations.apply_now : translations.chat_with_owner }}</span>
                    </button>
                  
                    <button class="w-14 h-14 rounded-2xl border-2 border-neutral-light flex-none flex items-center justify-center text-neutral-gray hover:text-red-500 hover:bg-white transition-all">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Footer Badges -->
        <div class="mt-8 flex justify-center gap-8 opacity-40">
           <div class="text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Verified
           </div>
           <div class="text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg> Secure
           </div>
        </div>
      </div>
    </div>

    <!-- Chat Interface Overlay -->
    <ChatInterface 
      v-if="product"
      :is-open="isChatOpen"
      :product-id="product.id"
      :product-name="product.name"
      :product-image="activeImage"
      :product-price="product.price"
      :owner-id="product.user?.id"
      :owner-name="product.user?.name"
      @close="isChatOpen = false"
    />
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { useBookmarkStore } from '../stores/bookmarks';
import ChatInterface from '../components/ChatInterface.vue';

const route = useRoute();
const authStore = useAuthStore();
const bookmarkStore = useBookmarkStore();
const translations = window.translations;
const loading = ref(true);
const product = ref(null);
const activeImage = ref('');
const isRTL = ref(false);
const isChatOpen = ref(false);

const isLoggedIn = computed(() => authStore.isLoggedIn);
const isBookmarked = computed(() => product.value ? bookmarkStore.isBookmarked(product.value.id) : false);
const isJob = computed(() => {
    if (!product.value || !product.value.categories) return false;
    return product.value.categories.some(c => c.slug === 'jobs' || c.name === 'Jobs');
});
const isRealEstate = computed(() => {
    if (!product.value || !product.value.categories) return false;
    return product.value.categories.some(c => c.slug === 'real-estate' || c.name === 'Real Estate');
});

const toggleBookmark = async () => {
  if (product.value) {
    await bookmarkStore.toggleBookmark(product.value);
  }
};

const formatSYP = (val) => {
  return new Intl.NumberFormat(isRTL.value ? 'ar-SA' : 'en-US').format(Math.round(val));
};

const startChat = () => {
  isChatOpen.value = true;
};

const fetchProduct = async (id) => {
  loading.value = true;
  try {
    const response = await window.axios.get(`/api/products/${id}`);
    product.value = response.data;
    if (product.value.images && product.value.images.length > 0) {
        activeImage.value = product.value.images[0].url;
    }
  } catch (error) {
    console.error('Error fetching product:', error);
  } finally {
    loading.value = false;
  }
};

const getCategoryName = (name) => {
  if (!name) return '';
  const key = 'category_' + name.toLowerCase().replace(/ & /g, '_').replace(/ /g, '_');
  return translations[key] || name;
};

onMounted(() => {
  isRTL.value = document.documentElement.dir === 'rtl';
  fetchProduct(route.params.id);
  if (isLoggedIn.value) {
      bookmarkStore.fetchBookmarks();
  }
});
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in-up {
  animation: fadeInUp 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>
