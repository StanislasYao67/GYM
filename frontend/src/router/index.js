import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth.js';

const routes = [
    {
        path: '/',
        redirect: '/dashboard'
    },
    {
        path: '/dashboard',
        name: 'dashboard',
        component: () => import('../views/Dashboard/Index.vue'),
        meta: { requiresAuth: true }
    },
    {
        path: '/auth',
        name: 'auth',
        component: () => import('../views/Auth.vue'),
        meta: { requiresGuest: true }
    },
    {
        path: '/memberships',
        name: 'memberships',
        component: () => import('../views/Memberships.vue'),
        meta: { requiresAuth: true }
    },
    {
        path: '/calendar',
        name: 'calendar',
        component: () => import('../views/Calendar.vue'),
        meta: { requiresAuth: true }
    },
    {
        path: '/trainers',
        name: 'trainers',
        component: () => import('../views/Trainers.vue'),
        meta: { requiresAuth: true }
    },
    {
        path: '/users',
        name: 'users',
        component: () => import('../views/Users/Index.vue'),
        meta: { requiresAuth: true, requiresAdmin: true }
    },
    {
        path: '/admin',
        name: 'admin-dashboard',
        component: () => import('../views/Admin/Dashboard.vue'),
        meta: { requiresAuth: true, requiresAdmin: true }
    },
    {
        path: '/profile',
        name: 'profile',
        component: () => import('../views/Profile.vue'),
        meta: { requiresAuth: true }
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'not-found',
        component: () => import('../views/NotFound.vue')
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Navigation guards
router.beforeEach(async (to, from, next) => {
    console.log('Navigation to:', to.path, 'Meta:', to.meta);
    
    const authStore = useAuthStore();
    
    // S'assurer que l'utilisateur est initialisé
    if (!authStore.user && authStore.token) {
        console.log('Fetching user...');
        await authStore.fetchUser();
    }
    
    console.log('Auth state:', { isAuthenticated: authStore.isAuthenticated, isAdmin: authStore.isAdmin });
    
    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        console.log('Redirecting to auth - not authenticated');
        next('/auth');
    } else if (to.meta.requiresGuest && authStore.isAuthenticated) {
        console.log('Redirecting to dashboard - already authenticated');
        next('/dashboard');
    } else if (to.meta.requiresAdmin && !authStore.isAdmin) {
        console.log('Redirecting to dashboard - not admin');
        next('/dashboard');
    } else {
        console.log('Navigation allowed');
        next();
    }
});

export default router;
