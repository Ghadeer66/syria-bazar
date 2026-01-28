<template>
  <div class="min-h-screen bg-neutral-light flex items-center justify-center py-12 px-4">
    <div class="bg-white rounded-lg shadow-2xl overflow-hidden max-w-4xl w-full grid md:grid-cols-2">
      <!-- Left Side - Branding -->
      <div class="bg-gradient-to-br from-primary to-primary-dark text-white p-12 flex flex-col justify-center">
        <h1 class="text-4xl font-bold mb-4">{{ translations.welcome_to_bazar }}</h1>
        <p class="text-xl mb-8 text-white/90">{{ translations.trusted_marketplace }}</p>
        <ul class="space-y-4">
          <li class="flex items-center">
            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span>{{ translations.thousands_products }}</span>
          </li>
          <li class="flex items-center">
            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span>{{ translations.secure_transactions }}</span>
          </li>
          <li class="flex items-center">
            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span>{{ translations.customer_support }}</span>
          </li>
        </ul>
      </div>

      <!-- Right Side - Login Form -->
      <div class="p-12">
        <div class="mb-8">
          <h2 class="text-3xl font-bold text-neutral-dark mb-2">{{ translations.sign_in }}</h2>
          <p class="text-neutral-gray">{{ translations.enter_credentials }}</p>
        </div>

        <!-- General Error Alert -->
        <div v-if="generalError" class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg animate-pulse">
           {{ generalError }}
        </div>

        <form @submit.prevent="login" class="space-y-6">
          <div>
            <label for="email" class="block text-sm font-medium text-neutral-dark mb-2">{{ translations.email_address }}</label>
            <input
              type="email"
              id="email"
              v-model="form.email"
              required
              class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary transition"
              :class="errors.email ? 'border-red-500' : 'border-neutral-brown/30'"
              placeholder="you@example.com"
            />
            <p v-if="errors?.email" class="mt-1 text-sm text-red-500">{{ errors.email[0] }}</p>
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-neutral-dark mb-2">{{ translations.password }}</label>
            <input
              type="password"
              id="password"
              v-model="form.password"
              required
              class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary transition"
              :class="errors.password ? 'border-red-500' : 'border-neutral-brown/30'"
              placeholder="••••••••"
            />
            <p v-if="errors?.password" class="mt-1 text-sm text-red-500">{{ errors.password[0] }}</p>
          </div>

          <div class="flex items-center justify-between">
            <label class="flex items-center">
              <input type="checkbox" class="w-4 h-4 text-primary border-neutral-brown/30 rounded focus:ring-primary">
              <span class="ml-2 text-sm text-neutral-gray">{{ translations.remember_me }}</span>
            </label>
            <a href="#" class="text-sm text-primary hover:text-primary-dark transition">{{ translations.forgot_password }}</a>
          </div>

          <button
            type="submit"
            class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition"
          >
            {{ translations.sign_in }}
          </button>
        </form>

        <div class="mt-6 text-center">
          <p class="text-neutral-gray">
            {{ translations.dont_have_account }}
            <router-link to="/register" class="text-primary font-semibold hover:text-primary-dark transition">
              {{ translations.sign_up }}
            </router-link>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';

const router = useRouter();
const translations = window.translations;
const form = reactive({
  email: '',
  password: '',
  remember: false,
});

const loading = ref(false);
const errors = ref({}); // Keep as ref but ensure it's always an object
const generalError = ref('');

const login = async () => {
  loading.value = true;
  errors.value = {};
  generalError.value = '';
  
  try {
    // Attempt to get CSRF cookie - ignore failures if some environments don't support it
    try {
      await window.axios.get('/sanctum/csrf-cookie');
    } catch (e) {
      console.warn('CSRF cookie initialization failed, proceeding anyway...');
    }
    
    const response = await window.axios.post('/api/login', form);
    console.log('Login successful:', response.data);
    
    const authStore = useAuthStore();
    authStore.setUser(response.data.user);
    
    router.push('/');
  } catch (error) {
    console.error('Login failed:', error);
    if (error.response) {
      if (error.response.status === 422) {
        errors.value = error.response.data.errors || {};
        generalError.value = error.response.data.message || 'Validation failed';
      } else {
        generalError.value = error.response.data.message || 'An unexpected error occurred. Please try again.';
      }
    } else {
      generalError.value = 'Network error. Please check your connection.';
    }
  } finally {
    loading.value = false;
  }
};
</script>
