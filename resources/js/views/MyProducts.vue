<template>
  <div class="min-h-screen bg-neutral-light py-8">
    <div class="container mx-auto px-4">
      <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-neutral-dark">{{ translations.my_products || 'My Products' }}</h1>
        <router-link 
          to="/add-product" 
          class="px-6 py-3 bg-accent text-white rounded-lg hover:bg-accent-dark transition shadow-lg flex items-center gap-2"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
          </svg>
          {{ translations.add_product }}
        </router-link>
      </div>

      <!-- Status Filter -->
      <div class="mb-6">
        <select 
          v-model="statusFilter" 
          @change="fetchProducts"
          class="px-4 py-2 border border-neutral-brown/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
        >
          <option value="">{{ translations.all_statuses || 'All Statuses' }}</option>
          <option value="published">{{ translations.published || 'Published' }}</option>
          <option value="draft">{{ translations.draft || 'Draft' }}</option>
          <option value="archived">{{ translations.archived || 'Archived' }}</option>
        </select>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div v-for="i in 4" :key="i" class="bg-white rounded-xl shadow-sm overflow-hidden animate-pulse">
          <div class="h-64 bg-neutral-light"></div>
          <div class="p-5 space-y-3">
            <div class="h-4 bg-neutral-light rounded w-3/4"></div>
            <div class="h-4 bg-neutral-light rounded w-1/2"></div>
          </div>
        </div>
      </div>

      <!-- Products Grid -->
      <div v-else-if="products.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <ProductCard
          v-for="product in products"
          :key="product.id"
          :product="product"
          @view="viewProduct"
        />
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-16">
        <div class="text-6xl mb-4">📦</div>
        <h3 class="text-2xl font-semibold text-neutral-dark mb-2">
          {{ translations.no_products_yet || "You haven't added any products yet" }}
        </h3>
        <p class="text-neutral-gray mb-6">
          {{ translations.start_selling || 'Start selling by adding your first product' }}
        </p>
        <router-link 
          to="/add-product" 
          class="inline-block px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary-dark transition shadow-lg"
        >
          {{ translations.add_product }}
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import ProductCard from '../components/ProductCard.vue';

const router = useRouter();
const translations = window.translations;

const products = ref([]);
const loading = ref(true);
const statusFilter = ref('');

const fetchProducts = async () => {
  loading.value = true;
  try {
    const params = {};
    if (statusFilter.value) {
      params.status = statusFilter.value;
    }

    const response = await window.axios.get('/api/products/my-products', { params });
    products.value = response.data.data || (Array.isArray(response.data) ? response.data : []);
  } catch (error) {
    console.error('Error fetching my products:', error);
    products.value = [];
  } finally {
    loading.value = false;
  }
};

const viewProduct = (id) => {
  router.push(`/products/${id}`);
};

onMounted(() => {
  fetchProducts();
});
</script>
