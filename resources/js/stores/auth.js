import { defineStore } from 'pinia';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        loading: false,
    }),

    getters: {
        isLoggedIn: (state) => !!state.user,
    },

    actions: {
        async fetchUser() {
            this.loading = true;
            try {
                const response = await window.axios.get('/api/user');
                this.user = response.data.user;
            } catch (error) {
                this.user = null;
            } finally {
                this.loading = false;
            }
        },

        setUser(userData) {
            this.user = userData;
        },

        async logout() {
            try {
                await window.axios.post('/api/logout');
                this.user = null;
            } catch (error) {
                console.error('Logout failed:', error);
            }
        }
    }
});
