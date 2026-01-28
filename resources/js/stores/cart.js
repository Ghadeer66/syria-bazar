import { defineStore } from 'pinia';

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: JSON.parse(localStorage.getItem('cartItems')) || [],
    }),

    getters: {
        itemCount: (state) => state.items.reduce((total, item) => total + item.quantity, 0),
        totalAmount: (state) => state.items.reduce((total, item) => total + (item.price * item.quantity), 0),
    },

    actions: {
        addItem(product) {
            const existingItem = this.items.find(item => item.id === product.id);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                this.items.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    image: product.images && product.images.length > 0 ? product.images[0].url : null,
                    quantity: 1,
                });
            }
            this.saveToLocalStorage();
        },

        removeItem(productId) {
            this.items = this.items.filter(item => item.id !== productId);
            this.saveToLocalStorage();
        },

        updateQuantity(productId, quantity) {
            const item = this.items.find(item => item.id === productId);
            if (item) {
                item.quantity = Math.max(1, quantity);
                this.saveToLocalStorage();
            }
        },

        clearCart() {
            this.items = [];
            this.saveToLocalStorage();
        },

        saveToLocalStorage() {
            localStorage.setItem('cartItems', JSON.stringify(this.items));
        }
    }
});
