<template>
  <div class="min-h-screen pt-24 pb-20 bg-gradient-to-br from-neutral-light via-white to-primary/5">
    <div class="container mx-auto px-4 max-w-6xl">
      <input type="file" ref="fileInput" @change="handleImageSelect" accept="image/*" class="hidden" />
      
      <div v-if="loading" class="flex flex-col items-center justify-center h-[60vh] space-y-4">
        <div class="w-16 h-16 border-4 border-primary/20 border-t-primary rounded-full animate-spin"></div>
        <p class="text-neutral-gray font-bold animate-pulse">{{ translations.loading }}...</p>
      </div>

      <div v-else-if="user" class="space-y-8 animate-fade-in">
        <!-- Profile Header -->
        <div class="bg-white/60 backdrop-blur-3xl border border-white p-8 md:p-12 rounded-[3.5rem] shadow-2xl shadow-black/5 flex flex-col md:flex-row items-center gap-8">
          <div class="relative group">
            <div class="w-32 h-32 md:w-40 md:h-40 bg-gradient-to-br from-primary to-accent rounded-[2.5rem] flex items-center justify-center text-white text-5xl md:text-6xl font-black shadow-2xl transform transition-transform group-hover:scale-105 duration-500 cursor-pointer overflow-hidden" @click="$refs.fileInput.click()">
               <img v-if="user.avatar" :src="user.avatar.url" class="w-full h-full object-cover" />
               <span v-else>{{ user.name.charAt(0).toUpperCase() }}</span>
            </div>
            <div class="absolute -bottom-2 -right-2 bg-white p-3 rounded-2xl shadow-xl border border-neutral-light cursor-pointer hover:bg-neutral-light transition-colors" @click="$refs.fileInput.click()">
               <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            </div>
          </div>
          
          <div class="flex-1 text-center md:text-left space-y-2">
            <h1 class="text-4xl md:text-5xl font-black text-neutral-dark tracking-tight">{{ user.name }}</h1>
            <p class="text-xl text-neutral-gray font-medium">{{ user.email }}</p>
            <div class="pt-4 flex flex-wrap justify-center md:justify-start gap-3">
               <span class="px-4 py-1.5 bg-green-100 text-green-700 text-[10px] font-black uppercase tracking-widest rounded-full">{{ translations.verified_account }}</span>
               <span class="px-4 py-1.5 bg-primary/10 text-primary text-[10px] font-black uppercase tracking-widest rounded-full">{{ translations.member_since.replace(':year', '2026') }}</span>
            </div>
          </div>

          <div class="flex flex-col gap-3 w-full md:w-auto">
             <button @click="toggleEdit" class="px-8 py-4 bg-primary text-white font-black rounded-2xl hover:bg-neutral-dark transition-all shadow-xl shadow-primary/20 transform hover:-translate-y-1 active:scale-95">
                {{ isEditing ? translations.back_to_shop : translations.edit_profile }}
             </button>
             <button @click="handleLogout" class="px-8 py-4 bg-white text-red-500 border-2 border-red-50 font-black rounded-2xl hover:bg-red-50 transition-all transform hover:-translate-y-1 active:scale-95">
                {{ translations.logout }}
             </button>
          </div>
        </div>

        <!-- Content Grid -->
        <div class="grid lg:grid-cols-3 gap-8">
           <!-- Side Navigation -->
           <div class="lg:col-span-1 space-y-4">
              <div class="bg-white/40 backdrop-blur-xl border border-white rounded-[2.5rem] p-6 shadow-xl shadow-black/5 overflow-hidden">
                 <h2 class="text-xs font-black text-neutral-gray uppercase tracking-[0.2em] mb-6 px-4">{{ translations.my_account }}</h2>
                 <nav class="space-y-2">
                    <button class="w-full text-left px-4 py-4 bg-primary text-white font-black rounded-2xl shadow-xl shadow-primary/20 flex items-center justify-between group">
                       <span class="flex items-center gap-3">
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                          {{ translations.personal_info }}
                       </span>
                       <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" /></svg>
                    </button>
                    <button class="w-full text-left px-4 py-4 text-neutral-gray font-black rounded-2xl hover:bg-white hover:text-primary transition-all flex items-center justify-between group">
                       <span class="flex items-center gap-3">
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                          {{ translations.order_history }}
                       </span>
                       <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" /></svg>
                    </button>
                    <button class="w-full text-left px-4 py-4 text-neutral-gray font-black rounded-2xl hover:bg-white hover:text-primary transition-all flex items-center justify-between group">
                       <span class="flex items-center gap-3">
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                          {{ translations.profile_settings }}
                       </span>
                       <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" /></svg>
                    </button>
                 </nav>
              </div>
           </div>

           <!-- Main Info Area -->
           <div class="lg:col-span-2 space-y-8">
              <!-- Notifications -->
              <div v-if="message.text" :class="[
                'p-6 rounded-[2rem] font-bold text-sm flex items-center gap-3 animate-fade-in',
                message.type === 'success' ? 'bg-green-100 text-green-700 border-2 border-green-200' : 'bg-red-100 text-red-700 border-2 border-red-200'
              ]">
                <svg v-if="message.type === 'success'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                {{ message.text }}
              </div>

              <div v-if="!isEditing" class="bg-white/60 backdrop-blur-3xl border border-white rounded-[2.5rem] p-8 md:p-12 shadow-2xl shadow-black/5">
                 <h3 class="text-2xl font-black text-neutral-dark mb-8">{{ translations.account_summary }}</h3>
                 
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="p-6 bg-white/40 rounded-3xl border border-white">
                       <p class="text-[10px] font-black text-neutral-gray uppercase tracking-widest mb-1">{{ translations.full_name }}</p>
                       <p class="text-xl font-bold text-neutral-dark">{{ user.name }}</p>
                    </div>
                    <div class="p-6 bg-white/40 rounded-3xl border border-white">
                       <p class="text-[10px] font-black text-neutral-gray uppercase tracking-widest mb-1">{{ translations.email_address }}</p>
                       <p class="text-xl font-bold text-neutral-dark">{{ user.email }}</p>
                    </div>
                    <div class="p-6 bg-white/40 rounded-3xl border border-white">
                       <p class="text-[10px] font-black text-neutral-gray uppercase tracking-widest mb-1">{{ translations.phone }}</p>
                       <p class="text-xl font-bold text-neutral-dark">{{ user.phone || '---' }}</p>
                    </div>
                    <div class="p-6 bg-white/40 rounded-3xl border border-white">
                       <p class="text-[10px] font-black text-neutral-gray uppercase tracking-widest mb-1">{{ translations.city || 'City' }}</p>
                       <p class="text-xl font-bold text-neutral-dark">{{ user.city || '---' }}</p>
                    </div>
                 </div>

                 <div class="mt-12 p-8 bg-neutral-dark rounded-[2.5rem] text-white relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-primary/20 rounded-full blur-3xl -translate-y-32 translate-x-32 group-hover:scale-150 transition-transform duration-1000"></div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                       <div class="space-y-2 text-center md:text-left">
                          <h4 class="text-3xl font-black">{{ translations.hero_title }}</h4>
                          <p class="text-white/60 font-medium">{{ translations.complete_profile_text }}</p>
                       </div>
                       <button class="px-8 py-4 bg-white text-neutral-dark font-black rounded-2xl hover:bg-primary hover:text-white transition-all transform hover:scale-105">
                          {{ translations.list_quick }}
                       </button>
                    </div>
                 </div>
              </div>

              <!-- Edit Form -->
              <div v-else class="bg-white/60 backdrop-blur-3xl border border-white rounded-[2.5rem] p-8 md:p-12 shadow-2xl shadow-black/5">
                <h3 class="text-2xl font-black text-neutral-dark mb-8">{{ translations.profile_settings }}</h3>
                 <form @submit.prevent="handleUpdateProfile" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                       <label class="text-[10px] font-black text-neutral-gray uppercase tracking-widest">{{ translations.full_name }}</label>
                       <input v-model="editForm.name" type="text" class="w-full p-6 bg-white/50 border-2 border-white rounded-3xl focus:border-primary/20 focus:outline-none transition-all font-bold" />
                       <p v-if="errors.name" class="text-xs text-red-500 font-bold px-2">{{ errors.name[0] }}</p>
                    </div>
                    <div class="space-y-2">
                       <label class="text-[10px] font-black text-neutral-gray uppercase tracking-widest">{{ translations.email_address }}</label>
                       <input v-model="editForm.email" type="email" class="w-full p-6 bg-white/50 border-2 border-white rounded-3xl focus:border-primary/20 focus:outline-none transition-all font-bold" />
                       <p v-if="errors.email" class="text-xs text-red-500 font-bold px-2">{{ errors.email[0] }}</p>
                    </div>
                    <div class="space-y-2">
                       <label class="text-[10px] font-black text-neutral-gray uppercase tracking-widest">{{ translations.phone }}</label>
                       <input v-model="editForm.phone" type="text" class="w-full p-6 bg-white/50 border-2 border-white rounded-3xl focus:border-primary/20 focus:outline-none transition-all font-bold" />
                    </div>
                    <div class="space-y-2">
                       <label class="text-[10px] font-black text-neutral-gray uppercase tracking-widest">{{ translations.city || 'City' }}</label>
                       <!-- City Dropdown -->
                       <div class="relative">
                          <select v-model="editForm.city" class="w-full p-6 bg-white/50 border-2 border-white rounded-3xl focus:border-primary/20 focus:outline-none transition-all font-bold appearance-none">
                             <option value="">{{ translations.select_city || 'Select City' }}</option>
                             <option v-for="city in cities" :key="city.value" :value="city.value">
                                {{ isRTL ? city.labelAr : city.label }}
                             </option>
                          </select>
                          <div class="absolute inset-y-0 right-0 flex items-center px-6 pointer-events-none" :class="{ 'left-0 right-auto': isRTL }">
                             <svg class="w-5 h-5 text-neutral-gray" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                          </div>
                       </div>
                    </div>
                    <div class="space-y-2">
                       <label class="text-[10px] font-black text-neutral-gray uppercase tracking-widest">{{ translations.avatar_url }}</label>
                       <div class="flex items-center gap-4">
                          <div class="w-16 h-16 bg-neutral-light rounded-2xl overflow-hidden shadow-inner flex items-center justify-center relative">
                             <img v-if="avatarPreview" :src="avatarPreview" class="w-full h-full object-cover" :class="{ 'opacity-50': isUploadingAvatar }" />
                             <svg v-else class="w-8 h-8 text-neutral-brown/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                             <div v-if="isUploadingAvatar" class="absolute inset-0 flex items-center justify-center bg-white/20">
                                <div class="w-5 h-5 border-2 border-primary border-t-transparent rounded-full animate-spin"></div>
                             </div>
                          </div>
                          <button type="button" :disabled="isUploadingAvatar" @click="$refs.fileInput.click()" class="px-6 py-3 bg-white border-2 border-primary/20 text-primary font-black rounded-xl hover:bg-primary hover:text-white transition-all text-xs disabled:opacity-50">
                             {{ isUploadingAvatar ? translations.uploading : translations.change_photo }}
                          </button>
                       </div>
                    </div>
                    <div class="space-y-2">
                       <label class="text-[10px] font-black text-neutral-gray uppercase tracking-widest">{{ translations.new_password }}</label>
                       <input v-model="editForm.password" type="password" class="w-full p-6 bg-white/50 border-2 border-white rounded-3xl focus:border-primary/20 focus:outline-none transition-all font-bold" placeholder="••••••••" />
                    </div>
                    <div class="space-y-2">
                       <label class="text-[10px] font-black text-neutral-gray uppercase tracking-widest">{{ translations.confirm_password }}</label>
                       <input v-model="editForm.password_confirmation" type="password" class="w-full p-6 bg-white/50 border-2 border-white rounded-3xl focus:border-primary/20 focus:outline-none transition-all font-bold" placeholder="••••••••" />
                       <p v-if="errors.password" class="text-xs text-red-500 font-bold px-2">{{ errors.password[0] }}</p>
                    </div>
                    <div class="md:col-span-2 pt-4">
                       <button :disabled="updateLoading" type="submit" class="w-full md:w-auto px-12 py-5 bg-primary text-white font-black rounded-[2rem] hover:bg-neutral-dark transition-all shadow-2xl shadow-primary/20 disabled:opacity-50">
                          <span v-if="updateLoading">{{ translations.saving }}</span>
                          <span v-else>{{ translations.save_changes }}</span>
                       </button>
                    </div>
                 </form>
              </div>

              <!-- Activity / Orders Placeholder -->
              <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                 <div class="bg-white/40 backdrop-blur-xl border border-white p-6 rounded-3xl text-center shadow-lg shadow-black/5">
                    <p class="text-3xl font-black text-primary">0</p>
                    <p class="text-xs font-bold text-neutral-gray uppercase tracking-widest">{{ translations.products }}</p>
                 </div>
                 <div class="bg-white/40 backdrop-blur-xl border border-white p-6 rounded-3xl text-center shadow-lg shadow-black/5">
                    <p class="text-3xl font-black text-accent">0</p>
                    <p class="text-xs font-bold text-neutral-gray uppercase tracking-widest">{{ translations.active_orders }}</p>
                 </div>
                 <div class="bg-white/40 backdrop-blur-xl border border-white p-6 rounded-3xl text-center shadow-lg shadow-black/5">
                    <p class="text-3xl font-black text-neutral-dark">0</p>
                    <p class="text-xs font-bold text-neutral-gray uppercase tracking-widest">{{ translations.wishlist }}</p>
                 </div>
              </div>
           </div>
        </div>
      </div>

      <div v-else class="text-center py-20 bg-white/60 rounded-[3.5rem] border border-white">
         <div class="mb-6 inline-block p-6 bg-red-50 rounded-full">
            <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
         </div>
         <h2 class="text-4xl font-black text-neutral-dark mb-4">{{ translations.access_denied }}</h2>
         <p class="text-neutral-gray mb-8">{{ translations.please_sign_in_profile }}</p>
         <button @click="$router.push('/login')" class="px-10 py-5 bg-primary text-white font-black rounded-3xl shadow-2xl shadow-primary/20 hover:scale-105 transition-all">
            {{ translations.sign_in }}
         </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, reactive, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { SYRIAN_CITIES } from '../constants/cities';

const router = useRouter();
const authStore = useAuthStore();
const translations = window.translations;
const cities = SYRIAN_CITIES;
const isRTL = document.documentElement.dir === 'rtl';

const user = computed(() => authStore.user);
const loading = ref(false);
const message = ref({ text: '', type: '' });
const avatarPreview = ref('');
const isEditing = ref(false);
const errors = ref({});
const updateLoading = ref(false);
const isUploadingAvatar = ref(false);

// ... existing code ...

const editForm = reactive({
  name: '',
  email: '',
  phone: '',
  city: '', // Add city
  password: '',
  password_confirmation: '',
});

onMounted(() => {
  if (user.value) {
    editForm.name = user.value.name;
    editForm.email = user.value.email;
    editForm.phone = user.value.phone || '';
    editForm.city = user.value.city || ''; // Sync city
    if (user.value.avatar) avatarPreview.value = user.value.avatar.url;
  }
});

const handleLogout = async () => {
  await authStore.logout();
  router.push('/login');
};

const toggleEdit = () => {
  isEditing.value = !isEditing.value;
  if (!isEditing.value && user.value) {
    editForm.name = user.value.name;
    editForm.email = user.value.email;
    editForm.phone = user.value.phone || '';
    editForm.avatar_url = '';
    editForm.password = '';
    editForm.password_confirmation = '';
    errors.value = {};
  }
};

const handleImageSelect = async (event) => {
  const file = event.target.files[0];
  if (file) {
    avatarPreview.value = URL.createObjectURL(file);
    await uploadAvatar(file);
  }
};

const uploadAvatar = async (file) => {
  isUploadingAvatar.value = true;
  const formData = new FormData();
  formData.append('avatar', file);
  formData.append('_method', 'PUT');

  try {
    const response = await window.axios.post('/api/user', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
    });
    authStore.setUser(response.data.user);
    avatarPreview.value = response.data.user.avatar.url;
  } catch (error) {
    console.error('Avatar upload failed', error);
    message.value = { text: 'Failed to upload avatar', type: 'error' };
  } finally {
    isUploadingAvatar.value = false;
  }
};

const handleUpdateProfile = async () => {
  updateLoading.value = true;
  message.value = { text: '', type: '' };
  errors.value = {};

  try {
    const response = await window.axios.put('/api/user', {
        name: editForm.name,
        email: editForm.email,
        phone: editForm.phone,
        city: editForm.city,
        password: editForm.password,
        password_confirmation: editForm.password_confirmation
    });
    authStore.setUser(response.data.user);
    message.value = { text: translations.profile_updated, type: 'success' };
    isEditing.value = false;
    editForm.password = '';
    editForm.password_confirmation = '';
  } catch (error) {
    if (error.response && error.response.status === 422) {
      errors.value = error.response.data.errors;
      message.value = { text: translations.update_error, type: 'error' };
    } else {
      message.value = { text: 'An unexpected error occurred.', type: 'error' };
    }
  } finally {
    updateLoading.value = false;
  }
};
</script>

<style scoped>
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
  animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>
