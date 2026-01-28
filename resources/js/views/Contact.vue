<template>
  <div class="min-h-screen pt-20">
    <!-- Hero Section -->
    <section class="bg-accent text-white py-20">
      <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in">
          {{ translations.contact_us }}
        </h1>
        <p class="text-xl max-w-2xl mx-auto text-white/90">
          {{ translations.contact_subtitle }}
        </p>
      </div>
    </section>

    <!-- Main Content -->
    <section class="py-20 bg-white">
      <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-3 gap-12">
          <!-- Contact Info -->
          <div class="lg:col-span-1 space-y-8">
            <h2 class="text-3xl font-bold text-neutral-dark mb-8">{{ translations.contact_info }}</h2>
            
            <div class="flex items-start space-x-4">
              <div class="p-3 bg-primary/10 rounded-xl text-primary mt-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </div>
              <div>
                <h4 class="font-bold text-neutral-dark">{{ translations.address }}</h4>
                <p class="text-neutral-gray">123 Bazar Street, Trade City, 2026</p>
              </div>
            </div>

            <div class="flex items-start space-x-4">
              <div class="p-3 bg-primary/10 rounded-xl text-primary mt-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
              </div>
              <div>
                <h4 class="font-bold text-neutral-dark">{{ translations.phone }}</h4>
                <p class="text-neutral-gray">+1 (234) 567-890</p>
              </div>
            </div>

            <div class="flex items-start space-x-4">
              <div class="p-3 bg-primary/10 rounded-xl text-primary mt-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>
              <div>
                <h4 class="font-bold text-neutral-dark">{{ translations.email_label }}</h4>
                <p class="text-neutral-gray">support@bazar.com</p>
              </div>
            </div>

            <!-- Social Links -->
            <div class="pt-8">
              <h4 class="font-bold text-neutral-dark mb-4">{{ translations.follow_us }}</h4>
              <div class="flex space-x-4">
                <a href="#" class="p-3 bg-neutral-light rounded-lg hover:bg-primary hover:text-white transition-colors duration-300">
                   <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="#" class="p-3 bg-neutral-light rounded-lg hover:bg-primary hover:text-white transition-colors duration-300">
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                </a>
              </div>
            </div>
          </div>

          <!-- Contact Form -->
          <div class="lg:col-span-2">
            <div class="bg-neutral-light p-8 md:p-12 rounded-2xl shadow-sm">
              <form @submit.prevent="submitForm" class="space-y-6">
                <div class="grid md:grid-cols-2 gap-6">
                  <div class="space-y-2">
                    <label class="font-semibold text-neutral-dark">{{ translations.name }}</label>
                    <input
                      v-model="form.name"
                      type="text"
                      required
                      class="w-full px-4 py-3 bg-white border border-neutral-brown/20 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary transition-all"
                      :placeholder="translations.name"
                    />
                  </div>
                  <div class="space-y-2">
                    <label class="font-semibold text-neutral-dark">{{ translations.email }}</label>
                    <input
                      v-model="form.email"
                      type="email"
                      required
                      class="w-full px-4 py-3 bg-white border border-neutral-brown/20 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary transition-all"
                      :placeholder="translations.email"
                    />
                  </div>
                </div>
                <div class="space-y-2">
                  <label class="font-semibold text-neutral-dark">{{ translations.subject }}</label>
                  <input
                    v-model="form.subject"
                    type="text"
                    required
                    class="w-full px-4 py-3 bg-white border border-neutral-brown/20 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary transition-all"
                    :placeholder="translations.subject"
                  />
                </div>
                <div class="space-y-2">
                  <label class="font-semibold text-neutral-dark">{{ translations.message }}</label>
                  <textarea
                    v-model="form.message"
                    rows="5"
                    required
                    class="w-full px-4 py-3 bg-white border border-neutral-brown/20 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary transition-all"
                    :placeholder="translations.message"
                  ></textarea>
                </div>
                <div class="space-y-2">
                  <label class="font-semibold text-neutral-dark">{{ translations.attachment || 'Attachment' }}</label>
                  <input
                    ref="attachmentInput"
                    type="file"
                    class="w-full px-4 py-3 bg-white border border-neutral-brown/20 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary transition-all"
                  />
                </div>
                <button
                  type="submit"
                  :disabled="loading"
                  class="w-full md:w-auto px-12 py-4 bg-primary text-white font-bold rounded-xl hover:bg-primary-dark transition-all duration-300 transform hover:scale-105 disabled:opacity-50"
                >
                  {{ loading ? '...' : translations.send_message }}
                </button>
              </form>

              <!-- Success Message -->
              <div v-if="submitted" class="mt-6 p-4 bg-green-100 text-green-700 rounded-xl flex items-center space-x-2 animate-fade-in">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span>Message sent successfully!</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const translations = window.translations;
const loading = ref(false);
const submitted = ref(false);
const attachmentInput = ref(null);

const form = ref({
  name: '',
  email: '',
  subject: '',
  message: '',
});

const submitForm = async () => {
  loading.value = true;
  // TODO: Implement actual API call
  const formData = new FormData();
  formData.append('name', form.value.name);
  formData.append('email', form.value.email);
  formData.append('subject', form.value.subject);
  formData.append('message', form.value.message);
  if (attachmentInput.value && attachmentInput.value.files[0]) {
    formData.append('attachment', attachmentInput.value.files[0]);
  }
  // await window.axios.post('/api/contact', formData);
  await new Promise(resolve => setTimeout(resolve, 1500));
  loading.value = false;
  submitted.value = true;
  form.value = { name: '', email: '', subject: '', message: '' };
  if (attachmentInput.value) attachmentInput.value.value = '';
};
</script>

<style scoped>
.animate-fade-in {
  animation: fadeIn 1s ease-out forwards;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}
</style>
