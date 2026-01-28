<template>
  <div class="min-h-screen pt-24 pb-20 bg-gradient-to-br from-neutral-light via-white to-primary/5">
    <div class="container mx-auto px-4 max-w-7xl h-[calc(100vh-12rem)]">
      <div class="bg-white/60 backdrop-blur-3xl border border-white rounded-[3.5rem] shadow-2xl shadow-black/5 flex overflow-hidden h-full">
        <!-- Sidebar: Conversation List -->
        <div class="w-full md:w-96 border-r border-neutral-light flex flex-col bg-white/40">
          <div class="p-8 border-b border-neutral-light bg-white/20">
            <h1 class="text-3xl font-black text-neutral-dark tracking-tight">{{ translations.chats }}</h1>
          </div>
          
          <div v-if="loading" class="flex-1 flex flex-col items-center justify-center space-y-4">
            <div class="w-10 h-10 border-4 border-primary/20 border-t-primary rounded-full animate-spin"></div>
          </div>

          <div v-else-if="conversations.length === 0" class="flex-1 flex flex-col items-center justify-center p-8 text-center space-y-4">
             <div class="w-16 h-16 bg-neutral-light rounded-2xl flex items-center justify-center text-neutral-gray/40">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
             </div>
             <p class="text-neutral-gray font-bold">No active chats yet</p>
          </div>

          <div v-else class="flex-1 overflow-y-auto custom-scrollbar">
            <div 
              v-for="conv in conversations" 
              :key="conv.id"
              @click="selectConversation(conv)"
              :class="[
                'p-6 cursor-pointer border-b border-neutral-light/50 transition-all hover:bg-white',
                selectedConversation?.id === conv.id ? 'bg-white shadow-lg border-l-4 border-l-primary' : 'bg-transparent'
              ]"
            >
               <div class="flex items-center gap-4">
                  <div class="w-14 h-14 bg-gradient-to-br from-primary to-accent rounded-2xl flex-shrink-0 flex items-center justify-center text-white font-black text-xl shadow-lg overflow-hidden">
                     <img v-if="getParticipant(conv).avatar" :src="getParticipant(conv).avatar.url" class="w-full h-full object-cover" />
                     <span v-else>{{ getParticipant(conv).name.charAt(0).toUpperCase() }}</span>
                  </div>
                  <div class="flex-1 min-w-0">
                     <div class="flex justify-between items-baseline mb-1">
                        <h3 class="font-black text-neutral-dark truncate">{{ getParticipant(conv).name }}</h3>
                        <span class="text-[10px] font-bold text-neutral-gray uppercase tracking-widest">{{ formatTime(conv.updated_at) }}</span>
                     </div>
                     <p :class="['text-sm truncate font-medium', conv.unread_count > 0 ? 'text-neutral-dark font-black' : 'text-neutral-gray']">{{ conv.last_message?.message || 'Started a conversation' }}</p>
                  </div>
                  <div v-if="conv.unread_count > 0" class="w-3 h-3 bg-red-500 rounded-full flex-shrink-0 animate-pulse"></div>
               </div>
            </div>
          </div>
        </div>

        <!-- Main Area: Chat Thread -->
        <div class="flex-1 flex flex-col bg-white/20">
          <template v-if="selectedConversation">
             <!-- Chat Header -->
             <div class="p-6 md:p-8 bg-white/40 border-b border-neutral-light flex items-center justify-between">
                <div class="flex items-center gap-4">
                   <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center text-primary font-black text-lg">
                      {{ getParticipant(selectedConversation).name.charAt(0).toUpperCase() }}
                   </div>
                   <div>
                      <h2 class="text-xl font-black text-neutral-dark">{{ getParticipant(selectedConversation).name }}</h2>
                      <p class="text-xs font-bold text-green-500 uppercase tracking-widest">{{ translations.active_now }}</p>
                   </div>
                </div>
                <div class="flex gap-2">
                   <button class="p-3 text-neutral-gray hover:text-primary hover:bg-white rounded-xl transition-all"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg></button>
                   <button class="p-3 text-neutral-gray hover:text-primary hover:bg-white rounded-xl transition-all"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" /></svg></button>
                </div>
             </div>

             <!-- Messages Area -->
             <div class="flex-1 overflow-y-auto p-8 space-y-6 custom-scrollbar" ref="messageContainer">
                <div 
                  v-for="msg in messages" 
                  :key="msg.id"
                  :class="['max-w-[70%] p-5 rounded-3xl animate-fade-in shadow-sm', 
                    msg.sender_id === user.id ? 'bg-primary text-white ml-auto rounded-tr-none' : 'bg-white text-neutral-dark rounded-tl-none border border-neutral-light'
                  ]"
                >
                   <p class="font-bold leading-relaxed">{{ msg.message }}</p>
                   <span :class="['text-[9px] font-black uppercase mt-2 block tracking-widest', msg.sender_id === user.id ? 'text-white/60' : 'text-neutral-gray']">
                      {{ formatTime(msg.created_at) }}
                   </span>
                </div>
             </div>

             <!-- Input Area -->
             <div class="p-8 bg-white/40 border-t border-neutral-light">
                <form @submit.prevent="sendMessage" class="flex gap-4">
                   <input 
                     v-model="newMessage" 
                     type="text" 
                     :placeholder="translations.type_message"
                     class="flex-1 p-5 bg-white border-2 border-white rounded-[2rem] focus:border-primary/20 focus:outline-none transition-all font-bold shadow-xl shadow-black/5"
                   />
                   <button 
                     type="submit" 
                     :disabled="!newMessage.trim() || sending"
                     class="px-10 bg-primary text-white font-black rounded-full hover:bg-neutral-dark transition-all shadow-2xl shadow-primary/20 disabled:opacity-50 flex items-center justify-center gap-2"
                   >
                     <span>{{ translations.send }}</span>
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                   </button>
                </form>
             </div>
          </template>

          <div v-else class="flex-1 flex flex-col items-center justify-center p-12 text-center">
             <div class="w-64 h-64 bg-neutral-light rounded-[3rem] flex items-center justify-center text-primary/10 mb-8 transform -rotate-6 hover:rotate-0 transition-transform duration-700">
                <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
             </div>
             <h2 class="text-4xl font-black text-neutral-dark mb-4 tracking-tight">{{ translations.your_messages }}</h2>
             <p class="text-xl text-neutral-gray max-w-sm font-medium">{{ translations.select_conversation_text }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch, nextTick } from 'vue';
import { useAuthStore } from '../stores/auth';
import { useMessagesStore } from '../stores/messages';

const authStore = useAuthStore();
const user = computed(() => authStore.user);
const translations = window.translations;

const conversations = ref([]);
const selectedConversation = ref(null);
const messages = ref([]);
const newMessage = ref('');
const loading = ref(true);
const sending = ref(false);
const messageContainer = ref(null);

const messagesStore = useMessagesStore();

const fetchConversations = async () => {
    try {
        const response = await window.axios.get('/api/conversations');
        conversations.value = response.data;
        messagesStore.fetchUnreadCount(); // Sync global count
    } catch (error) {
        console.error('Failed to fetch conversations', error);
    } finally {
        loading.value = false;
    }
};

const selectConversation = async (conv) => {
    selectedConversation.value = conv;
    // Optimistically clear unread count in UI
    conv.unread_count = 0;
    messagesStore.markConversationRead(conv.id);
    
    await fetchMessages(conv.id);
    scrollToBottom();
};

const fetchMessages = async (conversationId) => {
    try {
        const response = await window.axios.get(`/api/conversations/${conversationId}/messages`);
        messages.value = response.data;
    } catch (error) {
        console.error('Failed to fetch messages', error);
    }
};

const sendMessage = async () => {
    if (!newMessage.value.trim() || !selectedConversation.value) return;

    sending.value = true;
    const content = newMessage.value;
    newMessage.value = '';

    try {
        const participantId = getParticipant(selectedConversation.value).id;
        const response = await window.axios.post('/api/messages', {
            receiver_id: participantId,
            message: content
        });
        
        messages.value.push(response.data);
        // Refresh conversations list to update last message
        fetchConversations();
        scrollToBottom();
    } catch (error) {
        console.error('Failed to send message', error);
    } finally {
        sending.value = false;
    }
};

const getParticipant = (conv) => {
    // API returns userOne and userTwo, pick the one that is NOT the current user
    if (conv.user_one?.id !== user.value?.id) {
        return conv.user_one || { name: 'Unknown', id: null };
    }
    return conv.user_two || { name: 'Unknown', id: null };
};

const formatTime = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

const scrollToBottom = () => {
    nextTick(() => {
        if (messageContainer.value) {
            messageContainer.value.scrollTop = messageContainer.value.scrollHeight;
        }
    });
};

onMounted(() => {
    fetchConversations();
});

watch(selectedConversation, () => {
    // If selected via polling or other means
    scrollToBottom();
});
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: rgba(var(--color-primary-rgb), 0.1);
  border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: rgba(var(--color-primary-rgb), 0.2);
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
  animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>
