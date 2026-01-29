<template>
  <div class="min-h-screen">
    <!-- Dynamic Slideshow -->
    <Slideshow :categories="categories" />

    <!-- Categories Grid -->
    <section class="py-12 md:py-16 bg-neutral-50/50">
      <div class="container mx-auto px-4">
        <div class="text-center mb-10 md:mb-14">
           <h2 class="text-3xl md:text-4xl font-black text-neutral-900 tracking-tight mb-4">{{ translations.shop_by_category }}</h2>
           <div class="w-20 h-1.5 bg-primary rounded-full mx-auto opacity-80"></div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 md:gap-6">
          <div
            v-for="category in categories"
            :key="category.id"
            @click="filterCategory(category.id)"
            class="bg-white hover:shadow-xl hover:-translate-y-1.5 p-6 rounded-2xl text-center cursor-pointer transition-all duration-300 group border border-neutral-100 flex flex-col items-center justify-center gap-4 relative overflow-hidden"
          >
            <!-- Hover Gradient Background -->
            <div class="absolute inset-0 bg-gradient-to-br from-primary/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

            <div class="w-16 h-16 rounded-2xl bg-neutral-100/80 group-hover:bg-white group-hover:shadow-sm flex items-center justify-center text-3xl transition-all duration-300 relative z-10">
                {{ getCategoryIcon(category.slug) }}
            </div>
            <p class="font-bold text-neutral-800 group-hover:text-primary transition-colors relative z-10">{{ getCategoryName(category.name) }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Filters Section -->
    <section class="sticky top-[73px] z-40 backdrop-blur-xl bg-white/80 border-b border-white/20 shadow-sm py-4 transition-all duration-300">
      <div class="container mx-auto px-4">
        <div class="flex flex-wrap gap-3 items-center justify-between">

          <div class="flex flex-wrap gap-3 items-center flex-grow">
              <!-- Category Filter -->
              <div class="relative group">
                <select
                  v-model="filters.category_id"
                  @change="applyFilters"
                  class="appearance-none pl-4 pr-10 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 text-sm font-medium text-neutral-700 hover:bg-white transition-all cursor-pointer min-w-[140px]"
                >
                  <option value="">{{ translations.all_categories }}</option>
                  <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ getCategoryName(category.name) }}
                  </option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
              </div>

              <!-- City Filter -->
              <div class="relative group">
                <select
                  v-model="filters.city"
                  @change="applyFilters"
                  class="appearance-none pl-4 pr-10 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 text-sm font-medium text-neutral-700 hover:bg-white transition-all cursor-pointer min-w-[120px]"
                >
                  <option value="">{{ translations.all_cities || 'All Cities' }}</option>
                  <option v-for="city in cities" :key="city.value" :value="city.value">
                    {{ isRTL ? city.labelAr : city.label }}
                  </option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
              </div>

              <!-- Condition Filter -->
              <div class="relative group">
                <select
                  v-model="filters.condition"
                  @change="applyFilters"
                  class="appearance-none pl-4 pr-10 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 text-sm font-medium text-neutral-700 hover:bg-white transition-all cursor-pointer"
                >
                  <option value="">{{ translations.all_conditions }}</option>
                  <option value="new">{{ translations.new }}</option>
                  <option value="used">{{ translations.used }}</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
              </div>

              <!-- Price Range -->
              <div class="flex items-center gap-2 bg-gray-50/50 border border-gray-200 rounded-xl p-1 pl-3 transition-colors hover:bg-white">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">$</span>
                <input
                  v-model.number="filters.min_price"
                  type="number"
                  :placeholder="translations.min_price_placeholder || translations.min"
                  class="w-36 py-1.5 bg-transparent border-none focus:ring-0 text-sm p-0 placeholder-gray-400 font-medium"
                />
                <span class="text-gray-300">-</span>
                <input
                  v-model.number="filters.max_price"
                  type="number"
                  :placeholder="translations.max_price_placeholder || translations.max"
                  class="w-36 py-1.5 bg-transparent border-none focus:ring-0 text-sm p-0 placeholder-gray-400 font-medium"
                />
                <button @click="applyFilters" class="ml-1 p-1.5 bg-primary text-white rounded-lg hover:bg-primary-dark transition-colors shadow-sm">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
              </div>

              <!-- Clear Preferences Button -->
              <button 
                v-if="hasActiveFilters"
                @click="resetFilters"
                class="px-4 py-2 bg-red-50 text-red-600 hover:bg-red-100 rounded-xl font-medium text-sm transition-colors flex items-center gap-2"
              >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                  {{ translations.clear_preferences }}
              </button>
          </div>

          <!-- Sort -->
          <div class="relative ml-auto">
             <select
                v-model="filters.sort_by"
                @change="applyFilters"
                class="appearance-none pl-4 pr-10 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 text-sm font-bold text-neutral-800 hover:border-primary/50 transition-all cursor-pointer shadow-sm"
              >
                <option value="created_at">{{ translations.newest_first }}</option>
                <option value="price">{{ translations.price_low_high }}</option>
                <option value="price_desc">{{ translations.price_high_low }}</option>
                <option value="name">{{ translations.name_az }}</option>
              </select>
               <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path></svg>
               </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Products (Horizontal Scroll) -->
    <section id="products" class="container mx-auto px-4 py-16">
      <div class="flex items-end justify-between mb-8">
        <div>
           <div class="inline-flex items-center gap-2 bg-primary/5 text-primary px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-2">
              <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
              {{ translations.trendings || 'Most Popular' }}
           </div>
           <h2 class="text-3xl font-black text-neutral-900">{{ translations.featured_products }}</h2>
        </div>

        <!-- Navigation Arrows (Visual only for now, can be implemented) -->
        <div class="flex gap-2">
           <button class="w-10 h-10 rounded-full border border-neutral-200 flex items-center justify-center text-neutral-400 hover:text-primary hover:border-primary transition-all">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
           </button>
           <button class="w-10 h-10 rounded-full border border-neutral-200 flex items-center justify-center text-neutral-400 hover:text-primary hover:border-primary transition-all">
               <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
           </button>
        </div>
      </div>

      <div v-if="loading" class="flex gap-4 overflow-x-auto py-6">
        <div v-for="i in 4" :key="i" class="w-72 bg-white rounded-xl shadow-sm overflow-hidden animate-pulse">
          <div class="h-44 bg-neutral-light"></div>
          <div class="p-4 space-y-2">
            <div class="h-4 bg-neutral-light rounded w-3/4"></div>
            <div class="h-4 bg-neutral-light rounded w-1/2"></div>
          </div>
        </div>
      </div>

      <div v-else-if="featuredProducts.length > 0" class="flex gap-4 overflow-x-auto py-6">
        <div v-for="product in featuredProducts" :key="'feat-'+product.id" class="w-72 flex-shrink-0">
          <ProductCard :product="product" @view="viewProduct" />
        </div>
      </div>

      <div v-else class="text-center py-12">
        <p class="text-xl text-neutral-gray">{{ translations.no_products_found }}</p>
      </div>
    </section>

    <!-- CTA Banner for Sellers (new) -->
    <section class="container mx-auto px-4 py-12">
      <div class="rounded-2xl bg-gradient-to-r from-primary to-accent text-white p-10 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
          <h3 class="text-2xl font-bold">{{ translations.seller_cta_title }}</h3>
          <p class="mt-2 text-sm opacity-90">{{ translations.seller_cta_subtitle }}</p>
        </div>
        <div>
          <button @click="goToSellerRegister" class="bg-white text-primary px-6 py-3 rounded-lg font-semibold hover:opacity-95">{{ translations.seller_cta_button }}</button>
        </div>
      </div>
    </section>

    <!-- Latest Products Grid -->
    <section class="container mx-auto px-4 py-16">
      <div class="flex items-center mb-8">
         <div class="w-1.5 h-8 bg-accent rounded-full mr-4"></div>
         <h2 class="text-3xl font-black text-neutral-900">{{ translations.latest_products }}</h2>
      </div>

      <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div v-for="i in 4" :key="i" class="bg-white rounded-xl shadow-sm overflow-hidden animate-pulse">
          <div class="h-64 bg-neutral-light"></div>
          <div class="p-5 space-y-3">
            <div class="h-4 bg-neutral-light rounded w-3/4"></div>
            <div class="h-4 bg-neutral-light rounded w-1/2"></div>
          </div>
        </div>
      </div>

      <div v-else-if="latestProducts.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <ProductCard
          v-for="product in latestProducts"
          :key="'latest-' + product.id"
          :product="product"
          @view="viewProduct"
        />
      </div>
    </section>

    <!-- Why Choose Us -->
    <section class="bg-white py-20 relative overflow-hidden">
      <!-- Decorative Background Elements -->
      <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
      <div class="absolute bottom-0 left-0 w-64 h-64 bg-accent/5 rounded-full blur-3xl translate-y-1/3 -translate-x-1/4"></div>

      <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-black text-neutral-900 mb-4">{{ translations.why_choose_us }}</h2>
            <p class="text-neutral-500 max-w-2xl mx-auto">{{ translations.why_choose_us_subtitle }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Card 1 -->
          <div class="p-8 rounded-2xl bg-white border border-neutral-100 shadow-xl shadow-neutral-200/40 text-center hover:-translate-y-2 transition-transform duration-300">
            <div class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center text-3xl">
                ✅
            </div>
            <h3 class="font-bold text-xl text-neutral-900 mb-3">{{ translations.why_choose_us_reason_1_title }}</h3>
            <p class="text-neutral-500 leading-relaxed">{{ translations.why_choose_us_reason_1 }}</p>
          </div>

          <!-- Card 2 -->
          <div class="p-8 rounded-2xl bg-white border border-neutral-100 shadow-xl shadow-neutral-200/40 text-center hover:-translate-y-2 transition-transform duration-300 relative">
             <div class="absolute inset-x-0 -top-px h-1 bg-gradient-to-r from-transparent via-primary to-transparent opacity-50"></div>
            <div class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-3xl">
                🔒
            </div>
            <h3 class="font-bold text-xl text-neutral-900 mb-3">{{ translations.why_choose_us_reason_2_title }}</h3>
            <p class="text-neutral-500 leading-relaxed">{{ translations.why_choose_us_reason_2 }}</p>
          </div>

          <!-- Card 3 -->
          <div class="p-8 rounded-2xl bg-white border border-neutral-100 shadow-xl shadow-neutral-200/40 text-center hover:-translate-y-2 transition-transform duration-300">
            <div class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-3xl">
                💬
            </div>
            <h3 class="font-bold text-xl text-neutral-900 mb-3">{{ translations.why_choose_us_reason_3_title }}</h3>
            <p class="text-neutral-500 leading-relaxed">{{ translations.why_choose_us_reason_3 }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Newsletter Section (New Enhancement) -->
    <section class="py-20 bg-neutral-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1557683316-973673baf926?q=80&w=2029&auto=format&fit=crop')] bg-cover bg-center opacity-10"></div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <h2 class="text-3xl md:text-4xl font-black mb-4">{{ translations.newsletter_title }}</h2>
            <p class="text-neutral-400 mb-8 max-w-xl mx-auto">{{ translations.newsletter_subtitle }}</p>

            <div class="max-w-md mx-auto flex gap-2">
                <input type="email" :placeholder="translations.email_placeholder" class="flex-1 px-5 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white/20 transition-all backdrop-blur-sm">
                <button class="px-6 py-3 bg-primary hover:bg-primary-light text-white font-bold rounded-xl transition-all shadow-lg shadow-primary/30 hover:shadow-primary/50 hover:-translate-y-0.5">
                    {{ translations.subscribe }}
                </button>
            </div>
        </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Slideshow from '../components/Slideshow.vue';
import ProductCard from '../components/ProductCard.vue';
import { useAuthStore } from '../stores/auth';
import { useBookmarkStore } from '../stores/bookmarks';

import { SYRIAN_CITIES } from '../constants/cities';

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const bookmarkStore = useBookmarkStore();
const translations = window.translations;

const products = ref([]);
const latestProducts = ref([]);
const categories = ref([]);
const loading = ref(true);
const cities = SYRIAN_CITIES;
const isRTL = document.documentElement.dir === 'rtl';

const filters = ref({
  category_id: '',
  city: '',
  condition: '',
  min_price: null,
  max_price: null,
  search: '',
  sort_by: 'created_at',
  sort_order: 'desc',
});

const featuredProducts = computed(() => {
  if (!Array.isArray(products.value) || products.value.length === 0) return [];
  const featured = products.value.filter(p => p.is_featured || p.featured);
  if (featured.length) return featured.slice(0, 12);
  return products.value.slice(0, 12);
});

const goToSellerRegister = () => {
  if (authStore.isLoggedIn) {
    router.push('/my-products');
  } else {
    router.push('/register'); // Redirect to general register or seller register if specific page exists
  }
};

const fetchCategories = async () => {
  try {
    const response = await window.axios.get('/api/categories');
    categories.value = Array.isArray(response.data) ? response.data : [];
  } catch (error) {
    console.error('Error fetching categories:', error);
    categories.value = [];
  }
};

const fetchProducts = async () => {
  loading.value = true;
  try {
    const response = await window.axios.get('/api/products', { params: filters.value });
    // Laravel pagination returns data in .data.data
    products.value = response.data.data || (Array.isArray(response.data) ? response.data : []);

    // For "latest", ensure products.value is an array before spreading
    latestProducts.value = Array.isArray(products.value) ? [...products.value].reverse() : [];
  } catch (error) {
    console.error('Error fetching products:', error);
    products.value = [];
    latestProducts.value = [];
  } finally {
    loading.value = false;
  }
};


const hasActiveFilters = computed(() => {
    return filters.value.category_id || 
           filters.value.city || 
           filters.value.condition || 
           filters.value.min_price || 
           filters.value.max_price || 
           filters.value.search;
});

const applyFilters = () => {
  const query = {};
  if (filters.value.category_id) query.category_id = filters.value.category_id;
  if (filters.value.city) query.city = filters.value.city;
  if (filters.value.condition) query.condition = filters.value.condition;
  if (filters.value.min_price) query.min_price = filters.value.min_price;
  if (filters.value.max_price) query.max_price = filters.value.max_price;
  if (filters.value.search) query.search = filters.value.search;
  if (filters.value.sort_by) query.sort_by = filters.value.sort_by;

  router.push({ query });
  fetchProducts();
  scrollToProducts();
};

const resetFilters = () => {
    filters.value = {
        category_id: '',
        city: '',
        condition: '',
        min_price: null,
        max_price: null,
        search: '',
        sort_by: 'created_at',
        sort_order: 'desc',
    };
    applyFilters();
};

const filterCategory = (categoryId) => {
  filters.value.category_id = categoryId;
  applyFilters();
  scrollToProducts();
};

const scrollToProducts = () => {
  setTimeout(() => {
    document.getElementById('products')?.scrollIntoView({ behavior: 'smooth' });
  }, 100);
};

const viewProduct = (id) => {
  router.push(`/products/${id}`);
};

watch(() => route.query, (newQuery) => {
  filters.value.search = newQuery.search || '';
  filters.value.category_id = newQuery.category_id || '';
  filters.value.city = newQuery.city || '';
  filters.value.condition = newQuery.condition || '';
  filters.value.min_price = newQuery.min_price || null;
  filters.value.max_price = newQuery.max_price || null;
  filters.value.sort_by = newQuery.sort_by || 'created_at';
  fetchProducts();
}, { immediate: true });

const getCategoryName = (name) => {
  if (!name) return '';
  const key = 'category_' + name.toLowerCase().replace(/ & /g, '_').replace(/ /g, '_');
  return translations[key] || name;
};

const getCategoryIcon = (slug) => {
  const icons = {
    'electronics': '📱',
    'fashion': '👗',
    'home-garden': '🏡',
    'sports': '⚽',
    'books': '📚',
    'toys': '🧸',
    'jobs': '💼',
    'real-estate': '🏠',
    'cars': '🚗',
  };
  return icons[slug] || '📦';
};

onMounted(async () => {
  fetchCategories();
  await authStore.fetchUser();
  if (authStore.isLoggedIn) {
      bookmarkStore.fetchBookmarks();
  }
});
</script>
