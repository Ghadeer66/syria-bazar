<template>
  <div class="min-h-screen bg-neutral-light flex items-center justify-center py-12 px-4">
    <div class="bg-white rounded-lg shadow-2xl overflow-hidden max-w-4xl w-full grid md:grid-cols-2">
      <!-- Left Side - Branding -->
      <div class="bg-gradient-to-br from-accent to-accent-dark text-white p-12 flex flex-col justify-center">
        <h1 class="text-4xl font-bold mb-4">{{ translations.join_bazar }}</h1>
        <p class="text-xl mb-8 text-white/90">{{ translations.create_account_start }}</p>
        <ul class="space-y-4">
          <li class="flex items-center">
            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span>{{ translations.free_account }}</span>
          </li>
          <li class="flex items-center">
            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span>{{ translations.list_products }}</span>
          </li>
          <li class="flex items-center">
            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span>{{ translations.track_orders }}</span>
          </li>
        </ul>
      </div>

      <!-- Right Side - Register Form -->
      <div class="p-12">
        <div class="mb-8">
          <h2 class="text-3xl font-bold text-neutral-dark mb-2">{{ translations.create_account }}</h2>
          <p class="text-neutral-gray">{{ translations.fill_details }}</p>
        </div>

        <!-- General Error Alert -->
        <div v-if="generalError" class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg">
           {{ generalError }}
        </div>

        <form @submit.prevent="register" class="space-y-5">
          <div>
            <label for="name" class="block text-sm font-medium text-neutral-dark mb-2">{{ translations.full_name }}</label>
            <input
              type="text"
              id="name"
              v-model="form.name"
              required
              class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent transition"
              :class="errors.name ? 'border-red-500' : 'border-neutral-brown/30'"
              placeholder="John Doe"
            />
            <p v-if="errors?.name" class="mt-1 text-sm text-red-500">{{ errors.name[0] }}</p>
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-neutral-dark mb-2">{{ translations.email_address }}</label>
            <input
              type="email"
              id="email"
              v-model="form.email"
              required
              class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent transition"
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
              class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent transition"
              :class="errors.password ? 'border-red-500' : 'border-neutral-brown/30'"
              placeholder="••••••••"
            />
            <p v-if="errors?.password" class="mt-1 text-sm text-red-500">{{ errors.password[0] }}</p>
          </div>

          <div>
            <label for="password_confirmation" class="block text-sm font-medium text-neutral-dark mb-2">{{ translations.confirm_password }}</label>
            <input
              type="password"
              id="password_confirmation"
              v-model="form.password_confirmation"
              required
              class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent transition"
              :class="errors.password_confirmation ? 'border-red-500' : 'border-neutral-brown/30'"
              placeholder="••••••••"
            />
            <p v-if="errors?.password_confirmation" class="mt-1 text-sm text-red-500">{{ errors.password_confirmation[0] }}</p>
          </div>

          <div class="flex items-start">
            <input
              type="checkbox"
              required
              class="w-4 h-4 text-accent border-neutral-brown/30 rounded focus:ring-accent mt-1"
            />
            <label class="ml-2 text-sm text-neutral-gray">
              {{ translations.agree_terms }}
            </label>
          </div>

          <button
            type="submit"
            class="w-full bg-accent text-white py-3 rounded-lg font-semibold hover:bg-accent-dark focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 transition"
          >
            {{ translations.create_account }}
          </button>
        </form>

        <div class="mt-6 text-center">
          <p class="text-neutral-gray">
            {{ translations.already_have_account }}
            <router-link to="/login" class="text-accent font-semibold hover:text-accent-dark transition">
              {{ translations.sign_in_link }}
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
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
});

const loading = ref(false);
const errors = ref({});
const generalError = ref('');

const register = async () => {
  loading.value = true;
  errors.value = {};
  
  try {
    // CSRF cookie initialization (required for Sanctum session auth)
    await window.axios.get('/sanctum/csrf-cookie');
    
    const response = await window.axios.post('/api/register', form);
    console.log('Registration successful:', response.data);
    
    const authStore = useAuthStore();
    authStore.setUser(response.data.user);
    
    // Redirect to home or login
    router.push('/');
  } catch (error) {
    console.error('Registration failed:', error);
    if (error.response) {
      if (error.response.status === 422) {
        errors.value = error.response.data.errors || {};
        generalError.value = error.response.data.message || 'Validation failed';
      } else {
        generalError.value = error.response.data.message || 'An unexpected error occurred.';
      }
    } else {
      generalError.value = 'Network error. Please check your connection.';
    }
  } finally {
    loading.value = false;
  }
};
</script>
