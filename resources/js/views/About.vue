<template>
  <div class="min-h-screen pt-20">
    <!-- Hero Section -->
    <section class="bg-primary text-white py-20">
      <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in">
          {{ translations.about_us }}
        </h1>
        <p class="text-xl max-w-2xl mx-auto text-white/90">
          {{ translations.trusted_marketplace }}
        </p>
      </div>
    </section>

    <!-- Main Content -->
    <section class="py-20 bg-white">
      <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-16 items-center">
          <div class="space-y-6">
            <h2 class="text-3xl font-bold text-neutral-dark">{{ translations.about_title }}</h2>
            <p class="text-lg text-neutral-gray leading-relaxed">
              {{ translations.about_description }}
            </p>
            <div class="flex items-center space-x-4 pt-4">
              <div class="p-3 bg-accent/10 rounded-full text-accent">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
              <div>
                <h4 class="font-bold text-neutral-dark">{{ translations.thousands_products }}</h4>
                <p class="text-sm text-neutral-gray">Carefully curated for our community.</p>
              </div>
            </div>
          </div>
          <div class="relative">
            <img
              src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2070&auto=format&fit=crop"
              alt="Our Team"
              class="rounded-2xl shadow-2xl relative z-10"
            />
            <div class="absolute -bottom-6 -right-6 w-64 h-64 bg-accent/10 rounded-2xl -z-0"></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Mission Section -->
    <section class="py-20 bg-neutral-light">
      <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-neutral-dark mb-12">{{ translations.our_mission }}</h2>
        <div class="max-w-3xl mx-auto">
          <p class="text-2xl text-primary font-medium italic leading-relaxed">
            "{{ translations.mission_description }}"
          </p>
        </div>
        <div class="grid md:grid-cols-3 gap-8 mt-16">
          <div class="p-8 bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow cursor-pointer">
            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.040L3 20l9 5 9-5-1.382-14.016z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-4">{{ translations.secure_transactions }}</h3>
            <p class="text-neutral-gray">Your safety and security are our top priorities in every deal.</p>
          </div>
          <div class="p-8 bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow cursor-pointer">
            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-4">{{ translations.customer_support }}</h3>
            <p class="text-neutral-gray">We're here for you anytime you need assistance or have questions.</p>
          </div>
          <div class="p-8 bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow cursor-pointer">
            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-4">Happy Community</h3>
            <p class="text-neutral-gray">Join thousands of satisfied users worldwide in our growing marketplace.</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
const translations = window.translations;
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
