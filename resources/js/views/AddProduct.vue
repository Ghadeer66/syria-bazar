<template>
  <div class="min-h-screen pt-32 pb-20 bg-gradient-to-br from-neutral-light via-white to-primary/5">
    <div class="container mx-auto px-4 max-w-3xl">
      <!-- Header -->
      <div class="mb-12 text-center">
        <h1 class="text-4xl font-black text-neutral-dark mb-4 tracking-tight">{{ isJob ? translations.post_job : translations.add_product }}</h1>
        <p class="text-neutral-gray font-medium">{{ translations.fill_details }}</p>
      </div>

      <!-- Form Card -->
      <div class="bg-white/70 backdrop-blur-2xl border border-white/80 rounded-[2.5rem] shadow-[0_40px_100px_-20px_rgba(0,0,0,0.1)] p-8 md:p-12 overflow-hidden relative">
        <!-- Decor -->
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-primary/5 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-accent/5 rounded-full blur-3xl animate-pulse delay-700"></div>

        <form @submit.prevent="submitProduct" class="space-y-8 relative z-10">
          
          <!-- Categories First (to determine Job mode) -->
          <div class="space-y-6">
            <h2 class="text-xl font-black text-primary flex items-center gap-3">
              <span class="w-8 h-8 rounded-xl bg-primary/10 flex items-center justify-center text-sm">01</span>
              {{ translations.select_categories }}
            </h2>
            
            <div class="flex flex-wrap gap-3">
              <button 
                v-for="cat in categories" 
                :key="cat.id"
                type="button"
                @click="toggleCategory(cat)"
                class="px-6 py-3 rounded-xl border-2 font-bold transition-all"
                :class="form.category_ids.includes(cat.id) ? 'bg-primary border-primary text-white shadow-lg' : 'bg-white/50 border-neutral-brown/10 text-neutral-gray hover:border-primary/30'"
              >
                {{ getCategoryName(cat.name) }}
              </button>
            </div>
          </div>

          <!-- Basic Info -->
          <div class="space-y-6">
            <h2 class="text-xl font-black text-primary flex items-center gap-3">
              <span class="w-8 h-8 rounded-xl bg-primary/10 flex items-center justify-center text-sm">02</span>
              {{ isJob ? translations.post_job : translations.product_info }}
            </h2>
            
            <div class="grid md:grid-cols-2 gap-6">
              <div class="space-y-2">
                <label class="text-xs font-black text-neutral-gray uppercase tracking-widest px-1">{{ isJob ? translations.product_name.replace('Product', 'Job') : translations.product_name }}</label>
                <input 
                  v-model="form.name" 
                  type="text" 
                  required
                  class="w-full px-6 py-4 bg-white/50 border border-neutral-brown/10 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all outline-none"
                >
              </div>

              <div class="space-y-2">
                <label class="text-xs font-black text-neutral-gray uppercase tracking-widest px-1">
                    {{ isJob ? translations.salary : (isRealEstate && form.condition === 'for_rent' ? translations.rent_price : (isRealEstate ? translations.sale_price : translations.product_price)) }} (USD)
                </label>
                <input 
                  v-model.number="form.price" 
                  type="number" 
                  step="0.01"
                  required
                  class="w-full px-6 py-4 bg-white/50 border border-neutral-brown/10 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all outline-none"
                >
              </div>
            </div>

            <div class="space-y-2">
              <label class="text-xs font-black text-neutral-gray uppercase tracking-widest px-1">{{ translations.product_description }}</label>
              <textarea 
                v-model="form.description" 
                rows="4"
                required
                class="w-full px-6 py-4 bg-white/50 border border-neutral-brown/10 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all outline-none resize-none"
              ></textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
              <div class="space-y-2" v-if="!isJob">
                <label class="text-xs font-black text-neutral-gray uppercase tracking-widest px-1">{{ translations.product_stock }}</label>
                <input 
                  v-model.number="form.stock" 
                  type="number" 
                  required
                  class="w-full px-6 py-4 bg-white/50 border border-neutral-brown/10 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all outline-none"
                >
              </div>

              <div class="space-y-2">
                <label class="text-xs font-black text-neutral-gray uppercase tracking-widest px-1">{{ isJob ? translations.job_type : translations.product_condition }}</label>
                <select 
                  v-model="form.condition" 
                  required
                  class="w-full px-6 py-4 bg-white/50 border border-neutral-brown/10 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all outline-none appearance-none"
                >
                  <template v-if="isJob">
                      <option value="full_time">{{ translations.full_time }}</option>
                      <option value="part_time">{{ translations.part_time }}</option>
                      <option value="contract">{{ translations.contract }}</option>
                      <option value="freelance">{{ translations.freelance }}</option>
                      <option value="remote">{{ translations.remote }}</option>
                  </template>
                  <template v-else-if="isRealEstate">
                      <option value="for_sale">{{ translations.condition_for_sale }}</option>
                      <option value="for_rent">{{ translations.condition_for_rent }}</option>
                  </template>
                  <template v-else-if="isCar">
                      <option value="new">{{ translations.condition_new }}</option>
                      <option value="used">{{ translations.condition_used }}</option>
                      <option value="damaged">{{ translations.condition_damaged_car }}</option>
                  </template>
                  <template v-else>
                      <option value="new">{{ translations.condition_new }}</option>
                      <option value="used">{{ translations.condition_used }}</option>
                      <option value="refurbished">{{ translations.condition_refurbished }}</option>
                      <option value="open_box">{{ translations.condition_open_box }}</option>
                      <option value="damaged">{{ translations.condition_damaged }}</option>
                  </template>
                </select>
              </div>

              <div class="space-y-2">
                <label class="text-xs font-black text-neutral-gray uppercase tracking-widest px-1">{{ translations.city || 'City' }}</label>
                <select 
                  v-model="form.city" 
                  required
                  class="w-full px-6 py-4 bg-white/50 border border-neutral-brown/10 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all outline-none appearance-none"
                >
                  <option value="" disabled>{{ translations.select_city || 'Select City' }}</option>
                  <option v-for="city in cities" :key="city.value" :value="city.value">
                    {{ isRTL ? city.labelAr : city.label }}
                  </option>
                </select>
              </div>
            </div>
          </div>

          <!-- Images -->
          <div class="space-y-6">
            <h2 class="text-xl font-black text-primary flex items-center gap-3">
              <span class="w-8 h-8 rounded-xl bg-primary/10 flex items-center justify-center text-sm">03</span>
              {{ translations.product_images }}
            </h2>
            
            <div class="space-y-4">
              <!-- Image Previews -->
              <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 animate-fade-in" v-if="previewImages.length > 0">
                <div v-for="(img, idx) in previewImages" :key="idx" class="relative group aspect-square rounded-2xl overflow-hidden border border-neutral-brown/10">
                  <img :src="img.url" class="w-full h-full object-cover" />
                  <button 
                    @click="removeImage(idx)" 
                    type="button"
                    class="absolute top-2 right-2 p-2 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                  </button>
                  <div v-if="img.isFile" class="absolute bottom-2 left-2 px-2 py-1 bg-black/50 text-white text-[10px] rounded backdrop-blur-sm">
                    {{ translations.uploading || 'Upload' }}
                  </div>
                </div>
              </div>

              <!-- Upload Area -->
              <div 
                @click="triggerFileInput"
                @dragover.prevent
                @drop.prevent="handleDrop"
                class="w-full py-12 border-2 border-dashed border-neutral-brown/20 rounded-2xl text-neutral-gray font-bold hover:border-primary hover:text-primary transition-all flex flex-col items-center justify-center gap-2 group cursor-pointer bg-white/30 hover:bg-white/60"
              >
                <input 
                  type="file" 
                  ref="fileInput" 
                  multiple 
                  accept="image/*" 
                  class="hidden" 
                  @change="handleFileSelect"
                >
                <div class="p-4 bg-primary/5 rounded-full group-hover:bg-primary/10 transition-colors mb-2">
                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </div>
                <p>{{ translations.add_image_url }}</p>
                <p class="text-xs font-normal opacity-60">PNG, JPG, WEBP up to 2MB</p>
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="pt-8 border-t border-neutral-brown/5">
            <button 
              type="submit" 
              :disabled="loading"
              class="w-full py-5 bg-primary text-white font-black rounded-2xl hover:bg-neutral-dark transition-all transform hover:scale-[1.02] active:scale-95 shadow-xl shadow-primary/20 flex items-center justify-center gap-3 disabled:opacity-50"
            >
              <div v-if="loading" class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
              <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
              <span>{{ translations.submit_product }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import { SYRIAN_CITIES } from '../constants/cities';

const router = useRouter();
const translations = window.translations;
const loading = ref(false);
const categories = ref([]);
const cities = SYRIAN_CITIES;
const isRTL = document.documentElement.dir === 'rtl';

const fileInput = ref(null);
const imageFiles = ref([]);
const previewImages = ref([]); // { url: string, isFile: boolean }

const form = ref({
  name: '',
  description: '',
  price: null,
  stock: 1,
  condition: 'new',
  city: '',
  category_ids: [],
});

const isJob = computed(() => {
    const jobsCat = categories.value.find(c => c.slug === 'jobs' || c.name === 'Jobs');
    return jobsCat && form.value.category_ids.includes(jobsCat.id);
});

const isRealEstate = computed(() => {
    const reCat = categories.value.find(c => c.slug === 'real-estate' || c.name === 'Real Estate');
    return reCat && form.value.category_ids.includes(reCat.id);
});

const isCar = computed(() => {
    const carCat = categories.value.find(c => c.slug === 'cars' || c.name === 'Cars');
    return carCat && form.value.category_ids.includes(carCat.id);
});

const fetchCategories = async () => {
  try {
    const response = await window.axios.get('/api/categories');
    categories.value = response.data;
  } catch (error) {
    console.error('Error fetching categories:', error);
  }
};

const toggleCategory = (cat) => { /* ... existing logic ... */
  const id = cat.id;
  form.value.category_ids = [id];
  
  if (cat.slug === 'jobs') {
      form.value.condition = 'full_time';
      form.value.stock = 1;
  } else if (cat.slug === 'real-estate') {
      form.value.condition = 'for_sale';
      form.value.stock = 1; 
  } else if (cat.slug === 'cars') {
      form.value.condition = 'used';
      form.value.stock = 1;
  } else if (!isJob.value && !isRealEstate.value && !isCar.value) { 
      const jobTypes = ['full_time', 'part_time', 'contract', 'freelance', 'remote'];
      const reTypes = ['for_sale', 'for_rent'];
      if (jobTypes.includes(form.value.condition) || reTypes.includes(form.value.condition)) {
          form.value.condition = 'new';
      }
  }
};

const triggerFileInput = () => {
  fileInput.value.click();
};

const handleFileSelect = (event) => {
  const files = Array.from(event.target.files);
  processFiles(files);
};

const handleDrop = (event) => {
  const files = Array.from(event.dataTransfer.files).filter(f => f.type.startsWith('image/'));
  processFiles(files);
};

const processFiles = (files) => {
  files.forEach(file => {
    imageFiles.value.push(file);
    const reader = new FileReader();
    reader.onload = (e) => {
      previewImages.value.push({ url: e.target.result, isFile: true });
    };
    reader.readAsDataURL(file);
  });
};

const removeImage = (idx) => {
  // Logic complicated because imageFiles & previews need to sync?
  // Assuming append-only simplicity for now, removing by index in preview is tricky if mixing types.
  // Ideally, previewImages maps 1:1 to a unified list.
  // Let's simplify: previewImages IS the source of truth for display.
  // We need to know which are files to splice from imageFiles.
  // Or, easier: Rebuild.
  
  const target = previewImages.value[idx];
  previewImages.value.splice(idx, 1);
  
  if (target.isFile) {
      // This is imperfect if multiple identical files, but good enough for MVP
      // Better: keep track of index mapping or object reference.
      // Let's rely on parallel arrays? Risky.
      // Simplest: Filter imageFiles.
      // Wait, we can't easily match dataURL back to File object reliably without extra bookkeeping.
      // Let's stick to valid index removal if we push in sync.
      // If we ONLY support files now (removed "add url" button), imageFiles and previewImages align strictly.
      imageFiles.value.splice(idx, 1);
  }
};

const submitProduct = async () => {
  if (form.value.category_ids.length !== 1) {
    alert(translations.select_categories);
    return;
  }

  if (imageFiles.value.length === 0) {
      // Optional: Allow product without image? Or check legacy URLs?
      // Since we removed standard URL input, let's enforce or warn.
      // alert(translations.product_images); 
  }

  loading.value = true;
  try {
    const formData = new FormData();
    formData.append('name', form.value.name);
    formData.append('description', form.value.description);
    if(form.value.price) formData.append('price', form.value.price);
    formData.append('stock', (isJob.value || isRealEstate.value) ? 1 : form.value.stock);
    formData.append('condition', form.value.condition);
    if(form.value.city) formData.append('city', form.value.city);
    
    form.value.category_ids.forEach(id => formData.append('category_ids[]', id));
    
    // Append Files
    imageFiles.value.forEach(file => {
        formData.append('image_files[]', file);
    });

    const response = await window.axios.post('/api/products', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
    });
    
    alert(translations.success_product_add);
    router.push(`/products/${response.data.id}`);
  } catch (error) {
    console.error('Failed to add product:', error);
    alert('Error adding product. Please check all fields.');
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
  fetchCategories();
});
</script>

<style scoped>
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
  animation: fadeIn 0.4s ease-out forwards;
}
</style>
