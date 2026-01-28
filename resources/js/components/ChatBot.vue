<template>
  <div :dir="direction" class="fixed bottom-6 z-50 transition-all duration-300" :class="direction === 'rtl' ? 'left-6' : 'right-6'">
    <!-- Chat Button -->
    <button
      @click="toggleChat"
      class="bg-primary hover:bg-primary-dark text-white p-4 rounded-full shadow-2xl transition-all duration-500 hover:scale-110 active:scale-95 group focus:outline-none focus:ring-4 focus:ring-primary/20"
      :aria-label="translations.chat_title"
    >
      <div v-if="!isOpen" class="relative">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>
        <span class="absolute -top-1 -right-1 flex h-3 w-3">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
          <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
        </span>
      </div>
      <svg v-else class="w-8 h-8 rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>

    <!-- Chat Window -->
    <transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="transform scale-95 opacity-0 translate-y-10"
      enter-to-class="transform scale-100 opacity-100 translate-y-0"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="transform scale-100 opacity-100 translate-y-0"
      leave-to-class="transform scale-95 opacity-0 translate-y-10"
    >
      <div v-if="isOpen" class="absolute bottom-20 w-[350px] sm:w-[400px] h-[500px] max-h-[70vh] bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden border border-neutral-brown/10" :class="direction === 'rtl' ? 'left-0 origin-bottom-left' : 'right-0 origin-bottom-right'">
        <!-- Header -->
        <div class="bg-primary text-white p-5 flex justify-between items-center shadow-md">
          <div class="flex items-center space-x-3 rtl:space-x-reverse">
            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-lg leading-tight">{{ translations.chat_title }}</h3>
              <p class="text-xs text-white/80">{{ direction === 'rtl' ? 'متصل الآن' : 'Always Online' }}</p>
            </div>
          </div>
          <button @click="toggleChat" class="p-2 hover:bg-white/10 rounded-full transition-colors focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Messages -->
        <div class="flex-1 p-6 overflow-y-auto bg-neutral-light/30 space-y-4" ref="messagesContainer">
          <div v-for="message in messages" :key="message.id" class="flex" :class="message.sender === 'user' ? 'justify-end' : 'justify-start'">
            <div 
              class="max-w-[85%] px-4 py-3 shadow-sm transition-all"
              :class="[
                message.sender === 'user' 
                  ? 'bg-primary text-white rounded-2xl rounded-tr-none rtl:rounded-tr-2xl rtl:rounded-tl-none font-medium' 
                  : 'bg-white text-neutral-dark border border-neutral-brown/10 rounded-2xl rounded-tl-none rtl:rounded-tl-2xl rtl:rounded-tr-none'
              ]"
            >
              <p class="text-sm leading-relaxed">{{ message.text }}</p>
              <span class="text-[10px] mt-1 block opacity-60" :class="message.sender === 'user' ? 'text-right' : 'text-left'">
                {{ formatTime(message.timestamp) }}
              </span>
            </div>
          </div>

          <!-- Typing Indicator -->
          <div v-if="isTyping" class="flex justify-start">
            <div class="bg-white border border-neutral-brown/10 px-4 py-3 rounded-2xl rounded-tl-none rtl:rounded-tl-2xl rtl:rounded-tr-none shadow-sm">
              <div class="flex space-x-1 rtl:space-x-reverse">
                <div class="w-1.5 h-1.5 bg-neutral-gray rounded-full animate-bounce"></div>
                <div class="w-1.5 h-1.5 bg-neutral-gray rounded-full animate-bounce [animation-delay:-0.15s]"></div>
                <div class="w-1.5 h-1.5 bg-neutral-gray rounded-full animate-bounce [animation-delay:-0.3s]"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Suggestions Area -->
        <div v-if="!isTyping" class="px-4 py-3 bg-neutral-light/20 border-t border-neutral-brown/5">
             <p class="text-[10px] font-black uppercase tracking-widest text-neutral-gray mb-2 px-2">{{ direction === 'rtl' ? 'أسئلة مقترحة' : 'Suggested Questions' }}</p>
             <div class="flex flex-wrap gap-2">
                 <button 
                  v-for="suggest in suggestions" 
                  :key="suggest.id"
                  @click="askQuestion(suggest)"
                  class="px-3 py-1.5 bg-white border border-neutral-brown/10 rounded-lg text-[11px] font-bold text-primary hover:bg-primary hover:text-white transition-all shadow-sm"
                 >
                    {{ suggest.question }}
                 </button>
             </div>
        </div>

        <!-- Input Area (Keep for Custom Messaging) -->
        <div class="p-4 bg-white border-t border-neutral-brown/10">
          <div class="relative flex items-center">
            <input
              v-model="newMessage"
              @keyup.enter="handleCustomSend"
              type="text"
              :placeholder="translations.type_message"
              class="w-full pl-4 pr-12 py-3 bg-neutral-light/50 border border-neutral-brown/20 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all rtl:pl-12 rtl:pr-4"
            />
            <button 
              @click="handleCustomSend" 
              class="absolute right-2 p-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition-colors disabled:opacity-50 disabled:cursor-not-allowed rtl:right-auto rtl:left-2"
              :disabled="!newMessage.trim() || isTyping"
            >
              <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, nextTick, onMounted, computed } from 'vue';

const isOpen = ref(false);
const isTyping = ref(false);
const messages = ref([]);
const newMessage = ref('');
const translations = window.translations;
const messagesContainer = ref(null);
const direction = ref('ltr');

const suggestions = computed(() => [
    { id: 1, question: translations.bot_ques_1, answer: translations.bot_ans_1 },
    { id: 2, question: translations.bot_ques_2, answer: translations.bot_ans_2 },
    { id: 3, question: translations.bot_ques_3, answer: translations.bot_ans_3 },
    { id: 4, question: translations.bot_ques_4, answer: translations.bot_ans_4 },
    { id: 5, question: translations.bot_ques_5, answer: translations.bot_ans_5 },
]);

onMounted(() => {
  direction.value = document.documentElement.dir || 'ltr';
});

const toggleChat = () => {
  isOpen.value = !isOpen.value;
  if (isOpen.value && messages.value.length === 0) {
    addMessage('bot', translations.welcome_message);
  }
};

const askQuestion = (suggest) => {
    addMessage('user', suggest.question);
    isTyping.value = true;
    
    setTimeout(() => {
        isTyping.value = false;
        addMessage('bot', suggest.answer);
    }, 800);
};

const handleCustomSend = () => {
    if (!newMessage.value.trim()) return;
    const text = newMessage.value;
    addMessage('user', text);
    newMessage.value = '';
    
    isTyping.value = true;
    setTimeout(() => {
        isTyping.value = false;
        addMessage('bot', translations.default_response);
    }, 800);
};

const addMessage = (sender, text) => {
  messages.value.push({
    id: Date.now(),
    sender,
    text,
    timestamp: new Date()
  });
  scrollToBottom();
};

const scrollToBottom = () => {
  nextTick(() => {
    if (messagesContainer.value) {
      messagesContainer.value.scrollTo({
        top: messagesContainer.value.scrollHeight,
        behavior: 'smooth'
      });
    }
  });
};

const formatTime = (date) => {
  return new Intl.DateTimeFormat('en-US', {
    hour: 'numeric',
    minute: 'numeric',
    hour12: true
  }).format(date);
};
</script>

<style scoped>
.animate-bounce {
  animation: bounce 1s infinite;
}

@keyframes bounce {
  0%, 100% {
    transform: translateY(-25%);
    animation-timing-function: cubic-bezier(0.8, 0, 1, 1);
  }
  50% {
    transform: translateY(0);
    animation-timing-function: cubic-bezier(0, 0, 0.2, 1);
  }
}
</style>
