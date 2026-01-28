import { defineStore } from 'pinia';

export const useBookmarkStore = defineStore('bookmarks', {
    state: () => ({
        bookmarks: [],
        loading: false,
    }),

    getters: {
        isBookmarked: (state) => (productId) => state.bookmarks.some(b => b.product_id === productId),
        count: (state) => state.bookmarks.length,
    },

    actions: {
        async fetchBookmarks() {
            this.loading = true;
            try {
                const response = await window.axios.get('/api/bookmarks');
                this.bookmarks = response.data;
            } catch (error) {
                console.error('Failed to fetch bookmarks', error);
            } finally {
                this.loading = false;
            }
        },

        async toggleBookmark(product) {
            try {
                if (this.isBookmarked(product.id)) {
                    await window.axios.delete(`/api/bookmarks/${product.id}`);
                    this.bookmarks = this.bookmarks.filter(b => b.product_id !== product.id);
                } else {
                    const response = await window.axios.post('/api/bookmarks', { product_id: product.id });
                    // Add to local state (optimistic) or use response
                    // The response returns the bookmark dealing loaded with product, but for quick toggle we might just push a minimal object or re-fetch.
                    // Let's just re-fetch or construct manually if we want speed.
                    // For now, let's re-fetch to be safe or push a dummy if we had full product data.
                    await this.fetchBookmarks();
                }
            } catch (error) {
                console.error('Failed to toggle bookmark', error);
                throw error;
            }
        }
    }
});
