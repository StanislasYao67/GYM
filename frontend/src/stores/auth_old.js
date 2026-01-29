import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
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
    const logout = async () => {
        try {
            // Simulation de déconnexion
            await new Promise(resolve => setTimeout(resolve, 500));
        } catch (err) {
            console.error('Erreur lors de la déconnexion:', err);
        } finally {
            user.value = null;
            token.value = null;
            localStorage.removeItem('token');
        }
    };

    const fetchUser = async () => {
        console.log('fetchUser called, token exists:', !!token.value);
        
        if (!token.value) {
            console.log('No token, user needs to login');
            return;
        }
        
        try {
            console.log('Fetching user with token...');
            // Simulation de récupération utilisateur
            await new Promise(resolve => setTimeout(resolve, 500));
            
            // Utilisateur par défaut pour le développement
            const mockUser = {
                id: 1,
                name: 'Admin User',
                email: 'admin@gym.com',
                role: 'admin',
                status: 'active',
                created_at: new Date().toISOString()
            };
            user.value = mockUser;
            console.log('Mock admin user set:', mockUser);
        } catch (err) {
            console.error('Error in fetchUser:', err);
            await logout();
        }
    };

    // Getters
    const isAuthenticated = computed(() => !!token.value);
    const isAdmin = computed(() => user.value?.role === 'admin');
    const isUser = computed(() => user.value?.role === 'user');
    const isPending = computed(() => user.value?.status === 'pending');
    const isActive = computed(() => user.value?.status === 'active');
    const userRole = computed(() => user.value?.role || 'guest');
    const userStatus = computed(() => user.value?.status || 'pending');

    // Fonction pour notifier les administrateurs
    const notifyAdmins = (newUser) => {
        // Import dynamique pour éviter les dépendances circulaires
        import('./notifications.js').then(({ useNotificationStore }) => {
            const notificationStore = useNotificationStore();
            
            notificationStore.addNotification({
                title: 'Nouvelle inscription à valider',
                message: `${newUser.name} (${newUser.email}) a demandé à s'inscrire et attend la validation d'un administrateur`,
                type: 'warning',
                persistent: true,
                requiresAction: true,
                actionType: 'user_validation',
                userId: newUser.id
            });
        }).catch(error => {
            console.error('Erreur lors de la notification des administrateurs:', error);
        });
    };

    return {
        user,
        token,
        loading,
        error,
        isAuthenticated,
        isAdmin,
        login,
        register,
        logout,
        fetchUser
    };
});
