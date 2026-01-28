<template>
  <Transition name="slide-over">
    <div v-if="isOpen" class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl z-[100] flex flex-col border-l border-neutral-light/50" :dir="isRTL ? 'rtl' : 'ltr'">
      <!-- Header -->
      <div class="p-6 bg-gradient-to-r from-primary to-primary-dark text-white flex items-center justify-between shadow-lg">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center font-black text-xl backdrop-blur-md">
            {{ ownerName ? ownerName.charAt(0).toUpperCase() : '?' }}
          </div>
          <div>
            <h3 class="font-black text-lg">{{ ownerName }}</h3>
            <div class="flex items-center gap-1.5 opacity-80">
              <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
              <span class="text-[10px] font-bold uppercase tracking-widest">{{ translations.active_now }}</span>
            </div>
          </div>
        </div>
        <button @click="$emit('close')" class="p-2 hover:bg-white/10 rounded-xl transition-colors">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Message Area -->
      <div ref="messageContainer" class="flex-1 overflow-y-auto p-6 space-y-6 bg-neutral-light/30">
        <!-- Product Context Card -->
        <div class="bg-white p-4 rounded-3xl border border-neutral-light/50 shadow-sm flex gap-4 items-center mb-4">
           <img :src="productImage" class="w-16 h-16 rounded-2xl object-cover" />
           <div class="flex-1">
              <p class="text-xs font-black text-neutral-gray mb-1 uppercase tracking-widest">{{ translations.category_electronics }}</p>
              <h4 class="font-bold text-neutral-dark">{{ productName }}</h4>
              <p class="text-primary font-black">${{ productPrice }}</p>
           </div>
        </div>

        <div v-for="(msg, idx) in messages" :key="idx" 
             class="flex" :class="msg.sender_id === currentUserId ? 'justify-end' : 'justify-start'">
          <div :class="[
            'max-w-[80%] p-4 rounded-[1.5rem] text-sm font-medium shadow-sm transition-all animate-message-pop',
            msg.sender_id === currentUserId 
              ? 'bg-primary text-white rounded-br-none' 
              : 'bg-white text-neutral-dark rounded-bl-none border border-neutral-light/50'
          ]">
            {{ msg.message }}
          </div>
        </div>
        
        <div v-if="loadingMessages" class="flex justify-center py-4">
           <div class="w-6 h-6 border-2 border-primary border-t-transparent rounded-full animate-spin"></div>
        </div>
      </div>

      <!-- Suggested Questions -->
      <div v-if="messages.length < 1" class="px-6 py-4 bg-white border-t border-neutral-light/30 overflow-x-auto no-scrollbar">
        <div class="flex gap-2 whitespace-nowrap">
           <button 
             v-for="q in suggestedQuestions" 
             :key="q.key"
             @click="sendSuggested(q.text)"
             class="px-5 py-2.5 bg-neutral-light/50 hover:bg-primary/10 hover:text-primary rounded-full text-xs font-black text-neutral-dark transition-all border border-transparent hover:border-primary/20"
           >
             {{ q.text }}
           </button>
        </div>
      </div>

      <!-- Action Area -->
      <div class="p-6 bg-white border-t border-neutral-light/30">
        <div class="relative">
          <input 
            v-model="newMessage"
            @keyup.enter="sendMessage"
            type="text" 
            :placeholder="translations.type_your_message"
            class="w-full pl-6 pr-16 py-4 bg-neutral-light border-2 border-transparent focus:border-primary/20 focus:bg-white rounded-[2rem] text-sm font-medium focus:outline-none transition-all"
          />
          <button 
            @click="sendMessage"
            :disabled="sending"
            class="absolute right-2 top-1/2 -translate-y-1/2 w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center shadow-lg shadow-primary/20 hover:scale-105 active:scale-95 transition-all disabled:opacity-50"
          >
            <svg class="w-5 h-5 transform" :class="isRTL ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref, onMounted, onUnmounted, nextTick, watch } from 'vue';
import axios from 'axios';
import { useAuthStore } from '../stores/auth';

const props = defineProps({
  isOpen: Boolean,
  productId: [Number, String],
  productName: String,
  productImage: String,
  productPrice: [Number, String],
  ownerId: [Number, String],
  ownerName: String
});

const emit = defineEmits(['close']);

const authStore = useAuthStore();
const currentUserId = authStore.user?.id;
const translations = window.translations;
const isRTL = ref(false);
const newMessage = ref('');
const messageContainer = ref(null);
const messages = ref([]);
const loadingMessages = ref(false);
const sending = ref(false);
const conversationId = ref(null);
let pollingInterval = null;

const suggestedQuestions = [
  { key: 'is_available', text: translations.is_available },
  { key: 'final_price', text: translations.final_price },
  { key: 'more_photos', text: translations.more_photos },
  { key: 'condition_details', text: translations.condition_details },
  { key: 'delivery_options', text: translations.delivery_options },
];

const scrollToBottom = async () => {
   await nextTick();
   if (messageContainer.value) {
      messageContainer.value.scrollTop = messageContainer.value.scrollHeight;
   }
};

const fetchConversations = async () => {
    try {
        const response = await axios.get('/api/conversations');
        if (!Array.isArray(response.data)) return;

        // Find existing conversation for this product and owner
        const existing = response.data.find(c => 
            c.product_id == props.productId && 
            (c.user_one_id == props.ownerId || c.user_two_id == props.ownerId)
        );
        if (existing) {
            conversationId.value = existing.id;
            fetchMessages();
        }
    } catch (e) {
        console.error('Failed to fetch conversations', e);
    }
};

const fetchMessages = async () => {
    if (!conversationId.value) return;
    try {
        const response = await axios.get(`/api/conversations/${conversationId.value}/messages`);
        const newMessages = Array.isArray(response.data) ? response.data : [];
        if (JSON.stringify(messages.value) !== JSON.stringify(newMessages)) {
            messages.value = newMessages;
            scrollToBottom();
        }
    } catch (e) {
        console.error('Failed to fetch messages', e);
    }
};

const sendMessage = async () => {
  if (!newMessage.value.trim() || sending.value) return;
  
  sending.value = true;
  const text = newMessage.value;
  newMessage.value = '';

  try {
    const response = await axios.post('/api/messages', {
        receiver_id: props.ownerId,
        product_id: props.productId,
        message: text
    });
    
    // If it was the first message, we now have a conversation ID
    if (!conversationId.value) {
        await fetchConversations();
    } else {
        messages.value.push(response.data);
    }
    
    scrollToBottom();
  } catch (e) {
    console.error('Failed to send message', e);
    newMessage.value = text; // Restore message on failure
  } finally {
    sending.value = false;
  }
};

const sendSuggested = (text) => {
   newMessage.value = text;
   sendMessage();
};

watch(() => props.isOpen, (newVal) => {
   if (newVal) {
      fetchConversations();
      startPolling();
      scrollToBottom();
   } else {
      stopPolling();
   }
});

const startPolling = () => {
    stopPolling();
    pollingInterval = setInterval(fetchMessages, 3000);
};

const stopPolling = () => {
    if (pollingInterval) {
        clearInterval(pollingInterval);
        pollingInterval = null;
    }
};

onMounted(() => {
  isRTL.value = document.documentElement.dir === 'rtl';
  if (props.isOpen) {
    fetchConversations();
    startPolling();
  }
});

onUnmounted(() => {
    stopPolling();
});
</script>

<style scoped>
.slide-over-enter-active,
.slide-over-leave-active {
  transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s;
}

.slide-over-enter-from {
  transform: translateX(100%);
  opacity: 0;
}

.slide-over-leave-to {
  transform: translateX(100%);
  opacity: 0;
}

[dir="rtl"] .slide-over-enter-from,
[dir="rtl"] .slide-over-leave-to {
  transform: translateX(-100%);
}

@keyframes messagePop {
  from { opacity: 0; transform: scale(0.9) translateY(10px); }
  to { opacity: 1; transform: scale(1) translateY(0); }
}

.animate-message-pop {
  animation: messagePop 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
