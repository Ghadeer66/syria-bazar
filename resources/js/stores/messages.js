import { defineStore } from 'pinia';

export const useMessagesStore = defineStore('messages', {
    state: () => ({
        unreadCount: 0,
        unreadConversations: [], // IDs of conversations with unread messages
    }),

    getters: {
        hasUnread: (state) => state.unreadCount > 0,
    },

    actions: {
        async fetchUnreadCount() {
            try {
                const response = await window.axios.get('/api/conversations');
                const conversations = response.data;

                // Count conversations that have unread messages for the current user
                let count = 0;
                const unreadIds = [];

                conversations.forEach(conv => {
                    if (conv.unread_count && conv.unread_count > 0) {
                        count += conv.unread_count;
                        unreadIds.push(conv.id);
                    }
                });

                this.unreadCount = count;
                this.unreadConversations = unreadIds;
            } catch (error) {
                console.error('Failed to fetch unread count', error);
            }
        },

        markConversationRead(conversationId) {
            this.unreadConversations = this.unreadConversations.filter(id => id !== conversationId);
            // Recalculate count (simplified - just decrement if was in list)
            if (this.unreadCount > 0) {
                this.unreadCount--;
            }
        },

        clearAll() {
            this.unreadCount = 0;
            this.unreadConversations = [];
        }
    }
});
