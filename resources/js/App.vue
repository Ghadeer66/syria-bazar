<template>
  <div class="min-h-screen bg-neutral-light">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
      <nav class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
          <!-- Logo -->
          <router-link to="/" class="flex items-center space-x-2">
            <img :src="'/images/logo.png'" alt="Bazar Logo" class="h-16 w-auto rounded-xl shadow-md object-contain border border-neutral-brown/10">
          </router-link>

          <!-- Desktop Site Navigation -->
          <div class="hidden md:flex items-center gap-6 mx-6 rtl:space-x-reverse">
             <router-link to="/about" class="text-neutral-gray hover:text-primary transition font-bold text-sm uppercase tracking-wide">
               {{ translations.about_us }}
             </router-link>
             <router-link to="/contact" class="text-neutral-gray hover:text-primary transition font-bold text-sm uppercase tracking-wide">
               {{ translations.contact_us }}
             </router-link>
          </div>

          <!-- Search Bar -->
          <div class="hidden md:flex flex-1 max-w-xl mx-8">
            <div class="relative w-full">
              <input
                v-model="searchQuery"
                @keyup.enter="handleSearch"
                type="text"
                :placeholder="translations.search_placeholder"
                class="w-full px-4 py-2 pr-10 border border-neutral-brown/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
              />
              <button @click="handleSearch" class="absolute right-2 top-1/2 -translate-y-1/2 text-neutral-gray hover:text-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Mobile Menu Button -->
          <button 
            @click="isMenuOpen = !isMenuOpen" 
            class="md:hidden p-2 text-neutral-gray hover:text-primary transition-all active:scale-95 z-50 relative"
          >
            <div class="w-8 h-8 flex flex-col justify-center items-center gap-1.5">
                <span :class="['w-7 h-1 bg-current rounded-full transition-all', isMenuOpen ? 'rotate-45 translate-y-2.5' : '']"></span>
                <span :class="['w-7 h-1 bg-current rounded-full transition-all', isMenuOpen ? 'opacity-0' : '']"></span>
                <span :class="['w-7 h-1 bg-current rounded-full transition-all', isMenuOpen ? '-rotate-45 -translate-y-2.5' : '']"></span>
            </div>
          </button>

          <!-- Mobile Overlay Backdrop -->
          <transition 
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
          >
            <div v-if="isMenuOpen" @click="isMenuOpen = false" class="fixed inset-0 bg-neutral-dark/40 backdrop-blur-sm z-40 md:hidden cursor-pointer"></div>
          </transition>

          <!-- Navigation Links Container -->
          <div 
            :class="[
                'fixed inset-y-0 right-0 w-72 bg-white z-40 transition-all duration-500 transform md:relative md:bg-transparent md:inset-auto md:w-auto md:translate-x-0 md:opacity-100 md:visible',
                isMenuOpen ? 'translate-x-0 shadow-[0_0_50px_rgba(0,0,0,0.2)]' : 'translate-x-full md:visible'
            ]"
          >
            <div class="flex flex-col h-full pt-28 px-8 md:p-0 md:flex-row md:items-center gap-6 rtl:space-x-reverse">
                <!-- Global Links (Mobile Only) -->
                 <router-link to="/about" @click="isMenuOpen = false" class="md:hidden text-neutral-gray hover:text-primary transition font-bold px-4 py-2 border-b border-neutral-light">
                   {{ translations.about_us }}
                 </router-link>
                 <router-link to="/contact" @click="isMenuOpen = false" class="md:hidden text-neutral-gray hover:text-primary transition font-bold px-4 py-2 border-b border-neutral-light">
                   {{ translations.contact_us }}
                 </router-link>

                <!-- Authenticated Links -->
                <template v-if="isLoggedIn">
                   <router-link to="/add-product" @click="isMenuOpen = false" class="px-6 py-3 bg-accent text-white rounded-2xl hover:bg-accent-dark transition shadow-xl shadow-accent/20 font-black flex items-center justify-center gap-2 text-sm">
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
                     {{ translations.add_product }}
                   </router-link>

                   <router-link to="/messages" @click="isMenuOpen = false" class="text-neutral-gray hover:text-primary transition flex items-center gap-2 font-bold px-4 py-2 border-b md:border-none border-neutral-light">
                    <div class="relative">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                      <span v-if="hasUnreadMessages" class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full shadow-lg animate-pulse"></span>
                    </div>
                    {{ translations.chats }}
                  </router-link>
                   
                  <!-- Profile Dropdown -->
                  <div class="relative group" ref="profileDropdownRef">
                    <button @click="isProfileOpen = !isProfileOpen" class="text-neutral-gray hover:text-primary transition flex items-center gap-2 font-bold px-4 py-2 border-b md:border-none border-neutral-light outline-none">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                      {{ translations.my_account }}
                      <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': isProfileOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <transition
                      enter-active-class="transition ease-out duration-200"
                      enter-from-class="transform opacity-0 scale-95"
                      enter-to-class="transform opacity-100 scale-100"
                      leave-active-class="transition ease-in duration-75"
                      leave-from-class="transform opacity-100 scale-100"
                      leave-to-class="transform opacity-0 scale-95"
                    >
                      <div v-if="isProfileOpen" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-neutral-light py-2 z-50 overflow-hidden">
                        <router-link to="/profile" @click="() => { isMenuOpen = false; isProfileOpen = false; }" class="block px-4 py-2 text-sm text-neutral-gray hover:bg-neutral-light hover:text-primary transition">
                          {{ translations.my_account }}
                        </router-link>
                        <router-link to="/my-products" @click="() => { isMenuOpen = false; isProfileOpen = false; }" class="block px-4 py-2 text-sm text-neutral-gray hover:bg-neutral-light hover:text-primary transition">
                          {{ translations.my_products || 'My Products' }}
                        </router-link>
                        <router-link to="/wallet" @click="() => { isMenuOpen = false; isProfileOpen = false; }" class="block px-4 py-2 text-sm text-neutral-gray hover:bg-neutral-light hover:text-primary transition">
                          {{ translations.wallet || 'Wallet' }}
                        </router-link>
                        <router-link to="/bookmarks" @click="() => { isMenuOpen = false; isProfileOpen = false; }" class="block px-4 py-2 text-sm text-neutral-gray hover:bg-neutral-light hover:text-primary transition">
                          {{ translations.bookmarks || 'Bookmarks' }}
                        </router-link>
                        <div class="border-t border-neutral-light my-1"></div>
                        <button @click="() => { isMenuOpen = false; isProfileOpen = false; handleLogout(); }" class="w-full text-left px-4 py-2 text-sm text-neutral-gray hover:bg-red-50 hover:text-red-500 transition">
                          {{ translations.logout }}
                        </button>
                      </div>
                    </transition>
                  </div>
                </template>
    
                <!-- Guest Links -->
                <template v-else>
                  <router-link to="/login" @click="isMenuOpen = false" class="px-6 py-3 text-neutral-gray hover:text-primary transition font-bold border-b md:border-none border-neutral-light">
                    {{ translations.login }}
                  </router-link>
                  <router-link to="/register" @click="isMenuOpen = false" class="px-6 py-3 bg-primary text-white rounded-2xl hover:bg-primary-dark transition shadow-xl shadow-primary/20 font-black text-center">
                    {{ translations.sign_up }}
                  </router-link>
                </template>
    
                <div class="mt-auto md:mt-0 pt-8 md:p-0 flex justify-center">
                    <button @click="() => { isMenuOpen = false; switchLang(); }" class="flex items-center space-x-2 px-6 py-3 bg-neutral-dark text-white rounded-2xl hover:bg-black transition text-sm font-bold w-full md:w-auto justify-center">
                      <span>{{ currentLocale === 'ar' ? translations.lang_en : translations.lang_ar }}</span>
                    </button>
                </div>
            </div>
          </div>
        </div>

        <!-- Mobile Search -->
        <div class="md:hidden mt-4 px-2 pb-2">
          <div class="relative group">
            <input
              v-model="searchQuery"
              @keyup.enter="handleSearch"
              type="text"
              :placeholder="translations.search_placeholder"
              class="w-full px-6 py-3 bg-neutral-light/50 border border-neutral-brown/20 rounded-2xl focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary focus:bg-white transition-all shadow-inner"
            />
            <button @click="handleSearch" class="absolute right-4 top-1/2 -translate-y-1/2 text-neutral-gray hover:text-primary transition-colors">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>
          </div>
        </div>
      </nav>
    </header>

    <!-- Main Content -->
    <router-view></router-view>

    <!-- Footer -->
    <footer class="bg-neutral-dark text-white mt-16">
      <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <div>
            <router-link to="/">
              <img :src="'/images/logo.png'" alt="Bazar Logo" class="h-20 w-auto rounded-xl shadow-md object-contain mb-6 border border-neutral-brown/20 bg-white/10 p-1">
            </router-link>
            <p class="text-neutral-light/70">{{ translations.footer_description }}</p>
          </div>
          <div>
            <h4 class="font-semibold mb-4">{{ translations.quick_links }}</h4>
            <ul class="space-y-2 text-neutral-light/70">
              <li><router-link to="/" class="hover:text-primary-light transition">{{ translations.home }}</router-link></li>
              <li><router-link to="/about" class="hover:text-primary-light transition">{{ translations.about_us }}</router-link></li>
              <li><router-link to="/contact" class="hover:text-primary-light transition">{{ translations.contact_us }}</router-link></li>
            </ul>
          </div>
          <div>
            <h4 class="font-semibold mb-4">{{ translations.support }}</h4>
            <ul class="space-y-2 text-neutral-light/70">
              <li><a href="#" class="hover:text-primary-light transition">{{ translations.help_center }}</a></li>
              <li><router-link to="/contact" class="hover:text-primary-light transition">{{ translations.contact_us }}</router-link></li>
              <li><a href="#" class="hover:text-primary-light transition">{{ translations.terms_of_service }}</a></li>
            </ul>
          </div>
          <div>
            <h4 class="font-semibold mb-4">{{ translations.follow_us }}</h4>
            <div class="flex space-x-4">
              <a href="#" class="text-neutral-light/70 hover:text-primary-light transition">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
              </a>
              <a href="#" class="text-neutral-light/70 hover:text-primary-light transition">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
              </a>
            </div>
          </div>
        </div>
        <div class="border-t border-white/10 mt-8 pt-8 text-center text-neutral-light/50">
          <p v-html="translations.copyright"></p>
        </div>
      </div>
    </footer>
  </div>
  <ChatBot />
  
  <!-- Scroll to Top Button -->
  <transition
    enter-active-class="transition duration-300 ease-out"
    enter-from-class="translate-y-10 opacity-0"
    enter-to-class="translate-y-0 opacity-100"
    leave-active-class="transition duration-300 ease-in"
    leave-from-class="translate-y-0 opacity-100"
    leave-to-class="translate-y-10 opacity-0"
  >
    <button
      v-if="showScrollTop"
      @click="scrollToTop"
      class="fixed bottom-6 md:bottom-8 z-40 p-3 rounded-full bg-primary text-white shadow-lg hover:shadow-primary/50 hover:-translate-y-1 transition-all duration-300 group border border-white/20 backdrop-blur-sm"
      :class="currentLocale === 'ar' ? 'right-6 md:right-8' : 'left-6 md:left-8'"
      aria-label="Scroll to top"
    >
      <svg class="w-6 h-6 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18" />
      </svg>
    </button>
  </transition>
</template>

<script setup>
import { ref, onMounted, computed, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from './stores/auth';
import { useCartStore } from './stores/cart';
import { useMessagesStore } from './stores/messages';
import ChatBot from './components/ChatBot.vue';

const router = useRouter();
const authStore = useAuthStore();
const cartStore = useCartStore();
const messagesStore = useMessagesStore();
const searchQuery = ref('');
const isMenuOpen = ref(false);
const isProfileOpen = ref(false);
const showScrollTop = ref(false);
const currentLocale = ref('en');
const translations = window.translations;
let messagePollingInterval = null;

const isLoggedIn = computed(() => authStore.isLoggedIn);
const cartItemCount = computed(() => cartStore.itemCount);
const hasUnreadMessages = computed(() => messagesStore.hasUnread);

onMounted(async () => {
  const meta = document.querySelector('meta[name="locale"]');
  if (meta) {
    currentLocale.value = meta.content || 'en';
  }
  await authStore.fetchUser();
  if (isLoggedIn.value) {
      messagesStore.fetchUnreadCount();
      // Poll for unread messages every 30 seconds
      messagePollingInterval = setInterval(() => {
          if (isLoggedIn.value) {
              messagesStore.fetchUnreadCount();
          }
      }, 30000);

  }
  document.addEventListener('click', handleClickOutside);
  window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    if (messagePollingInterval) clearInterval(messagePollingInterval);
    document.removeEventListener('click', handleClickOutside);
    window.removeEventListener('scroll', handleScroll);
});

const profileDropdownRef = ref(null);

const handleClickOutside = (event) => {
  if (profileDropdownRef.value && !profileDropdownRef.value.contains(event.target)) {
    isProfileOpen.value = false;
  }
};

const handleSearch = () => {
  if (searchQuery.value.trim()) {
    router.push({ path: '/', query: { search: searchQuery.value } });
  }
};

const handleLogout = async () => {
  await authStore.logout();
  router.push('/login');
};

const switchLang = () => {
  const newLang = currentLocale.value === 'ar' ? 'en' : 'ar';
  window.location.href = `/lang/${newLang}`;
};

const handleScroll = () => {
  showScrollTop.value = window.scrollY > 300;
};

const scrollToTop = () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
};
</script>
