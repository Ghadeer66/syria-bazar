<template>
  <div class="min-h-screen pt-24 pb-20 bg-gradient-to-br from-neutral-light via-white to-primary/5">
    <div class="container mx-auto px-4 max-w-4xl">
      <h1 class="text-4xl font-black text-neutral-dark mb-8 tracking-tight">{{ translations.cart }}</h1>

      <div v-if="items.length === 0" class="bg-white/60 backdrop-blur-3xl border border-white rounded-[2.5rem] p-12 text-center shadow-xl">
        <div class="w-24 h-24 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
          <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
        </div>
        <p class="text-xl text-neutral-gray font-bold mb-8">Your cart is currently empty.</p>
        <router-link to="/" class="inline-block px-10 py-4 bg-primary text-white font-black rounded-2xl shadow-xl shadow-primary/20 hover:scale-105 transition-all">
          {{ translations.back_to_shop }}
        </router-link>
      </div>

      <div v-else class="space-y-6">
        <div 
          v-for="item in items" 
          :key="item.id"
          class="bg-white/60 backdrop-blur-3xl border border-white rounded-[2rem] p-6 shadow-lg flex flex-col md:flex-row items-center gap-6 group hover:shadow-2xl transition-all"
        >
          <div class="w-24 h-24 bg-neutral-light rounded-2xl overflow-hidden flex-shrink-0 shadow-inner">
            <img v-if="item.image" :src="item.image" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full flex items-center justify-center text-neutral-gray/30">
              <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            </div>
          </div>

          <div class="flex-1 text-center md:text-left">
            <h3 class="text-xl font-black text-neutral-dark">{{ item.name }}</h3>
            <p class="text-lg font-bold text-primary mt-1">${{ item.price }}</p>
          </div>

          <div class="flex items-center gap-3">
            <button @click="updateQuantity(item.id, item.quantity - 1)" class="w-10 h-10 bg-neutral-light rounded-xl font-black hover:bg-primary hover:text-white transition-all">-</button>
            <span class="text-xl font-black w-10 text-center">{{ item.quantity }}</span>
            <button @click="updateQuantity(item.id, item.quantity + 1)" class="w-10 h-10 bg-neutral-light rounded-xl font-black hover:bg-primary hover:text-white transition-all">+</button>
          </div>

          <p class="text-2xl font-black text-neutral-dark w-28 text-right">${{ (item.price * item.quantity).toFixed(2) }}</p>

          <button @click="removeItem(item.id)" class="p-3 text-neutral-gray hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
          </button>
        </div>

        <div class="bg-neutral-dark text-white rounded-[2.5rem] p-8 mt-8 flex flex-col md:flex-row items-center justify-between gap-6">
          <div>
            <p class="text-sm font-bold text-white/60 uppercase tracking-widest mb-1">Total Amount</p>
            <p class="text-4xl font-black">${{ totalAmount.toFixed(2) }}</p>
          </div>
          <button class="px-12 py-5 bg-white text-neutral-dark font-black rounded-2xl hover:bg-primary hover:text-white transition-all shadow-2xl shadow-black/20 hover:scale-105">
            Proceed to Checkout
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useCartStore } from '../stores/cart';

const cartStore = useCartStore();
const translations = window.translations;

const items = computed(() => cartStore.items);
const totalAmount = computed(() => cartStore.totalAmount);

const updateQuantity = (productId, quantity) => {
  cartStore.updateQuantity(productId, quantity);
};

const removeItem = (productId) => {
  cartStore.removeItem(productId);
};
</script>
