import { defineStore } from 'pinia';
import axios from 'axios';

const API_BASE_URL = 'http://localhost:8000/api';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        token: localStorage.getItem('token') || null,
        loading: false,
        error: null,
        isAuthenticated: false,
        requiresValidation: false
    }),

    getters: {
        isAdmin: (state) => state.user?.role === 'admin',
        isCoach: (state) => state.user?.is_coach || false,
        hasActiveSubscription: (state) => state.user?.has_subscription || false,
        isPending: (state) => state.user?.status === 'pending',
        isBanned: (state) => state.user?.status === 'banned',
        isActive: (state) => state.user?.status === 'active'
    },

    actions: {
        async login(credentials) {
            this.loading = true;
            this.error = null;
            
            try {
                const response = await axios.post(`${API_BASE_URL}/login`, credentials);
                
                const { user, token, message, requires_validation } = response.data;
                
                this.user = user;
                this.token = token;
                this.isAuthenticated = true;
                this.requiresValidation = requires_validation || false;
                
                localStorage.setItem('token', token);
                
                // Configurer axios pour les futures requêtes
                axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
                
                return { user, token, message, requires_validation };
            } catch (err) {
                this.error = err.response?.data?.message || 'Erreur de connexion';
                throw err;
            } finally {
                this.loading = false;
            }
        },

        async register(userData) {
            this.loading = true;
            this.error = null;
            
            try {
                const response = await axios.post(`${API_BASE_URL}/register`, userData);
                
                const { user, token, message } = response.data;
                
                this.user = user;
                this.token = token;
                this.isAuthenticated = true;
                this.requiresValidation = true; // Toujours en attente après inscription
                
                localStorage.setItem('token', token);
                
                // Configurer axios pour les futures requêtes
                axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
                
                return { user, token, message };
            } catch (err) {
                this.error = err.response?.data?.message || 'Erreur d\'inscription';
                throw err;
            } finally {
                this.loading = false;
            }
        },

        async logout() {
            this.loading = true;
            
            try {
                if (this.token) {
                    await axios.post(`${API_BASE_URL}/logout`);
                }
            } catch (err) {
                console.error('Erreur lors de la déconnexion:', err);
            } finally {
                this.user = null;
                this.token = null;
                this.isAuthenticated = false;
                this.requiresValidation = false;
                this.error = null;
                
                localStorage.removeItem('token');
                
                // Supprimer le header d'authorization
                delete axios.defaults.headers.common['Authorization'];
                
                this.loading = false;
            }
        },

        async fetchUser() {
            if (!this.token) return;
            
            try {
                const response = await axios.get(`${API_BASE_URL}/me`);
                this.user = response.data;
                this.isAuthenticated = true;
                this.requiresValidation = this.user.status === 'pending';
            } catch (err) {
                console.error('Erreur lors de la récupération de l\'utilisateur:', err);
                this.logout();
            }
        },

        async refreshToken() {
            if (!this.token) return;
            
            try {
                const response = await axios.post(`${API_BASE_URL}/refresh`);
                const { user, token } = response.data;
                
                this.user = user;
                this.token = token;
                
                localStorage.setItem('token', token);
                axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
            } catch (err) {
                console.error('Erreur lors du rafraîchissement du token:', err);
                this.logout();
            }
        },

        // Initialiser le store au démarrage
        async initialize() {
            if (this.token) {
                axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;
                await this.fetchUser();
            }
        }
    }
});
