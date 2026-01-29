import { defineStore } from 'pinia';
import axios from 'axios';

const API_BASE_URL = 'http://localhost:8000/api';

export const useAdminStore = defineStore('admin', {
    state: () => ({
        users: [],
        stats: null,
        loading: false,
        error: null
    }),

    actions: {
        async fetchUsers() {
            this.loading = true;
            this.error = null;
            
            try {
                // Utiliser la route directe sans middleware complexe
                const response = await axios.get(`${API_BASE_URL}/users`);
                this.users = response.data;
                return this.users;
            } catch (err) {
                this.error = err.response?.data?.message || 'Erreur lors de la récupération des utilisateurs';
                throw err;
            } finally {
                this.loading = false;
            }
        },

        async fetchStats() {
            this.loading = true;
            this.error = null;
            
            try {
                // Récupérer les utilisateurs et calculer les stats localement
                await this.fetchUsers();
                
                const totalUsers = this.users.length;
                const activeUsers = this.users.filter(user => user.status === 'active').length;
                const pendingUsers = this.users.filter(user => user.status === 'pending').length;
                const bannedUsers = this.users.filter(user => user.status === 'banned').length;
                
                const stats = {
                    totalUsers,
                    activeUsers,
                    pendingUsers,
                    bannedUsers
                };
                
                this.stats = stats;
                return stats;
            } catch (err) {
                this.error = err.response?.data?.message || 'Erreur lors de la récupération des statistiques';
                throw err;
            } finally {
                this.loading = false;
            }
        },

        async validateUser(userId) {
            this.loading = true;
            this.error = null;
            
            try {
                // Validation directe via la base de données
                const response = await axios.put(`${API_BASE_URL}/users/${userId}`, {
                    status: 'active'
                });
                
                // Mettre à jour l'utilisateur dans la liste
                const userIndex = this.users.findIndex(u => u.id === userId);
                if (userIndex !== -1) {
                    this.users[userIndex] = response.data;
                }
                
                // Recalculer les stats après validation
                const totalUsers = this.users.length;
                const activeUsers = this.users.filter(user => user.status === 'active').length;
                const pendingUsers = this.users.filter(user => user.status === 'pending').length;
                const bannedUsers = this.users.filter(user => user.status === 'banned').length;
                
                this.stats = {
                    totalUsers,
                    activeUsers,
                    pendingUsers,
                    bannedUsers
                };
                
                return response.data;
            } catch (err) {
                this.error = err.response?.data?.message || 'Erreur lors de la validation de l\'utilisateur';
                throw err;
            } finally {
                this.loading = false;
            }
        },

        async banUser(userId, reason) {
            this.loading = true;
            this.error = null;
            
            try {
                // Bannissement direct via la base de données
                const response = await axios.put(`${API_BASE_URL}/users/${userId}`, {
                    status: 'banned',
                    ban_reason: reason
                });
                
                // Mettre à jour l'utilisateur dans la liste
                const userIndex = this.users.findIndex(u => u.id === userId);
                if (userIndex !== -1) {
                    this.users[userIndex] = response.data;
                }
                
                // Recalculer les stats après bannissement
                const totalUsers = this.users.length;
                const activeUsers = this.users.filter(user => user.status === 'active').length;
                const pendingUsers = this.users.filter(user => user.status === 'pending').length;
                const bannedUsers = this.users.filter(user => user.status === 'banned').length;
                
                this.stats = {
                    totalUsers,
                    activeUsers,
                    pendingUsers,
                    bannedUsers
                };
                
                return response.data;
            } catch (err) {
                this.error = err.response?.data?.message || 'Erreur lors du bannissement de l\'utilisateur';
                throw err;
            } finally {
                this.loading = false;
            }
        },

        async unbanUser(userId) {
            this.loading = true;
            this.error = null;
            
            try {
                const response = await axios.post(`${API_BASE_URL}/admin/users/${userId}/unban`);
                
                // Mettre à jour l'utilisateur dans la liste
                const userIndex = this.users.findIndex(u => u.id === userId);
                if (userIndex !== -1) {
                    this.users[userIndex] = response.data.user;
                }
                
                return response.data;
            } catch (err) {
                this.error = err.response?.data?.message || 'Erreur lors du débannissement de l\'utilisateur';
                throw err;
            } finally {
                this.loading = false;
            }
        }
    }
});
