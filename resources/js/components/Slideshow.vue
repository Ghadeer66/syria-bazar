<template>
  <div class="relative overflow-hidden group h-[400px] md:h-[500px] lg:h-[600px]">
    <!-- Slides -->
    <div
      class="flex transition-transform duration-700 ease-in-out h-full"
      :style="{ transform: `translateX(${isRTL ? '' : '-'}${currentSlide * 100}%)` }"
    >
      <div
        v-for="(slide, index) in slides"
        :key="index"
        class="min-w-full h-full relative"
      >
        <img
          :src="slide.image"
          :alt="slide.title"
          class="w-full h-full object-cover"
        />
        <!-- Overlay -->
        <div :class="isRTL ? 'bg-gradient-to-l' : 'bg-gradient-to-r'" class="absolute inset-0 from-black/60 to-transparent flex items-center">
          <div class="container mx-auto px-4">
            <div class="max-w-xl text-white">
              <h2 class="text-4xl md:text-6xl font-bold mb-4 animate-fade-in-up">
                {{ slide.title }}
              </h2>
              <p class="text-xl md:text-2xl mb-8 text-white/90 animate-fade-in-up delay-100">
                {{ slide.subtitle }}
              </p>
              <button
                @click="slide.action"
                class="px-8 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-dark transition-all duration-300 transform hover:scale-105 animate-fade-in-up delay-200"
              >
                {{ translations.shop_now }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Navigation Arrows -->
    <button
      @click="prevSlide"
      class="absolute left-4 top-1/2 -translate-y-1/2 p-3 rounded-full bg-white/20 text-white backdrop-blur-md opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-white/40"
    >
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
    </button>
    <button
      @click="nextSlide"
      class="absolute right-4 top-1/2 -translate-y-1/2 p-3 rounded-full bg-white/20 text-white backdrop-blur-md opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-white/40"
    >
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
      </svg>
    </button>

    <!-- Pagination Dots -->
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-3">
      <button
        v-for="(_, index) in slides"
        :key="index"
        @click="goToSlide(index)"
        :class="[
          'w-3 h-3 rounded-full transition-all duration-300',
          currentSlide === index ? 'bg-primary w-8' : 'bg-white/50 hover:bg-white'
        ]"
      ></button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';

const props = defineProps({
  categories: {
    type: Array,
    default: () => []
  }
});

const router = useRouter();
const translations = window.translations;

const slides = [
  {
    image: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=1999&auto=format&fit=crop',
    title: translations.slideshow_1_title,
    subtitle: translations.slideshow_1_subtitle,
    categoryKeyword: 'electronics', // Match slug logic
    action: () => filterByCategory('electronics'),
  },
  {
    image: 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?q=80&w=2070&auto=format&fit=crop',
    title: translations.slideshow_2_title,
    subtitle: translations.slideshow_2_subtitle,
    categoryKeyword: 'fashion',
    action: () => filterByCategory('fashion'),
  },
  {
    image: 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=2013&auto=format&fit=crop',
    title: translations.slideshow_3_title,
    subtitle: translations.slideshow_3_subtitle,
    categoryKeyword: 'home',
    action: () => filterByCategory('home-garden'),
  },
];

const currentSlide = ref(0);
const isRTL = ref(false);
let slideInterval;

const nextSlide = () => {
  currentSlide.value = (currentSlide.value + 1) % slides.length;
};

const prevSlide = () => {
  currentSlide.value = (currentSlide.value - 1 + slides.length) % slides.length;
};

const goToSlide = (index) => {
  currentSlide.value = index;
};

const startAutoPlay = () => {
  slideInterval = setInterval(nextSlide, 5000);
};

const stopAutoPlay = () => {
  clearInterval(slideInterval);
};

const filterByCategory = (slugKeyword) => {
  // Find category based on slug similarity
  const category = props.categories.find(c => c.slug.includes(slugKeyword));
  
  if (category) {
      router.push({ path: '/', query: { category_id: category.id } });
  } else {
      // Fallback: just scroll if no category matches
      console.warn('Category not found for slide action:', slugKeyword);
  }
  
  scrollToProducts();
};

const scrollToProducts = () => {
  document.getElementById('products')?.scrollIntoView({ behavior: 'smooth' });
};

onMounted(() => {
  isRTL.value = document.documentElement.dir === 'rtl';
  startAutoPlay();
});

onUnmounted(() => {
  stopAutoPlay();
});
</script>

<style scoped>
.animate-fade-in-up {
  animation: fadeInUp 0.8s ease-out forwards;
}

.delay-100 {
  animation-delay: 0.2s;
}

.delay-200 {
  animation-delay: 0.4s;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
