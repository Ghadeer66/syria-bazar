import { createRouter, createWebHistory } from 'vue-router';
import { nextTick } from 'vue';
import Home from '../views/Home.vue';
import Login from '../views/auth/Login.vue';
import Register from '../views/auth/Register.vue';
import About from '../views/About.vue';
import Contact from '../views/Contact.vue';
import ProductDetail from '../views/ProductDetail.vue';
import Profile from '../views/Profile.vue';
import AddProduct from '../views/AddProduct.vue';
import Cart from '../views/Cart.vue';
import Messages from '../views/Messages.vue';
import Bookmarks from '../views/Bookmarks.vue';
import MyProducts from '../views/MyProducts.vue';
import Wallet from '../views/Wallet.vue';

const routes = [
    {
        path: '/',
        name: 'Home',
        component: Home,
    },
    {
        path: '/my-products',
        name: 'MyProducts',
        component: MyProducts,
    },
    {
        path: '/wallet',
        name: 'Wallet',
        component: Wallet,
    },
    {
        path: '/bookmarks',
        name: 'Bookmarks',
        component: Bookmarks,
    },
    {
        path: '/cart',
        name: 'Cart',
        component: Cart,
    },
    {
        path: '/messages',
        name: 'Messages',
        component: Messages,
    },
    {
        path: '/login',
        name: 'Login',
        component: Login,
    },
    {
        path: '/register',
        name: 'Register',
        component: Register,
    },
    {
        path: '/about',
        name: 'About',
        component: About,
    },
    {
        path: '/contact',
        name: 'Contact',
        component: Contact,
    },
    {
        path: '/profile',
        name: 'Profile',
        component: Profile,
    },
    {
        path: '/add-product',
        name: 'AddProduct',
        component: AddProduct,
    },
    {
        path: '/products/:id',
        name: 'ProductDetail',
        component: ProductDetail,
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) return savedPosition;
        return { left: 0, top: 0 };
    },
});

// After each navigation, move focus to the page heading for accessibility
router.afterEach(() => {
    // Wait for DOM updates
    nextTick(() => {
        const selectorCandidates = [
            'main h1',
            'h1[role="heading"]',
            'h1',
        ];
        let el = null;
        for (const sel of selectorCandidates) {
            el = document.querySelector(sel);
            if (el) break;
        }

        if (el) {
            // Ensure element is focusable
            const prevTab = el.getAttribute('tabindex');
            el.setAttribute('tabindex', '-1');
            el.focus({ preventScroll: true });
            // Clean up tabindex if it wasn't present before
            if (prevTab === null) {
                el.removeAttribute('tabindex');
            } else {
                el.setAttribute('tabindex', prevTab);
            }
        } else {
            // fallback: scroll to top if no heading found
            window.scrollTo({ top: 0, left: 0 });
        }
    });
});

export default router;
