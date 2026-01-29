<template>
  <div class="space-y-6">
    <!-- En-tête administration -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg shadow p-6 text-white">
      <h1 class="text-3xl font-bold">Panneau d'Administration</h1>
      <p class="text-purple-100 mt-2">Gestion complète de la salle de sport</p>
    </div>

    <!-- Statistiques globales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
          <div class="p-3 rounded-full bg-blue-100 text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Total Utilisateurs</p>
            <p class="text-2xl font-semibold text-gray-900">{{ stats.totalUsers }}</p>
          </div>
        </div>
      </div>
      
      <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
          <div class="p-3 rounded-full bg-green-100 text-green-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Utilisateurs Actifs</p>
            <p class="text-2xl font-semibold text-gray-900">{{ stats.activeUsers }}</p>
          </div>
        </div>
      </div>
      
      <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
          <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">En Attente</p>
            <p class="text-2xl font-semibold text-gray-900">{{ stats.pendingUsers }}</p>
          </div>
        </div>
      </div>
      
      <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
          <div class="p-3 rounded-full bg-red-100 text-red-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Utilisateurs Bannis</p>
            <p class="text-2xl font-semibold text-gray-900">{{ stats.bannedUsers }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Actions rapides -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Utilisateurs en attente de validation -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
          <h2 class="text-lg font-medium text-gray-900">⏰ Utilisateurs en Attente de Validation</h2>
          <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">
            {{ pendingUsers.length }} en attente
          </span>
        </div>
        <div class="p-6">
          <div v-if="pendingUsers.length === 0" class="text-center py-8 text-gray-500">
            Aucun utilisateur en attente de validation
          </div>
          <div v-else class="space-y-4">
            <div v-for="user in pendingUsers.slice(0, 5)" :key="user.id" 
                 class="flex items-center justify-between p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
              <div class="flex items-center space-x-4">
                <img :src="`https://picsum.photos/seed/${user.email}/40/40.jpg`" 
                     :alt="user.name" class="w-10 h-10 rounded-full object-cover">
                <div>
                  <p class="font-medium text-gray-900">{{ user.name }}</p>
                  <p class="text-sm text-gray-500">{{ user.email }}</p>
                  <p class="text-xs text-gray-400">Inscrit le {{ formatDate(user.created_at) }}</p>
                </div>
              </div>
              <div class="flex space-x-2">
                <button @click="validateUser(user)" 
                        class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 text-sm">
                  ✅ Valider
                </button>
                <button @click="rejectUser(user)" 
                        class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm">
                  ❌ Refuser
                </button>
              </div>
            </div>
          </div>
          <div v-if="pendingUsers.length > 5" class="mt-4 text-center">
            <router-link to="/users?filter=pending" class="text-blue-600 hover:text-blue-800 text-sm">
              Voir tout ({{ pendingUsers.length }}) →
            </router-link>
          </div>
        </div>
      </div>

      <!-- Notifications récentes -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
          <h2 class="text-lg font-medium text-gray-900">🔔 Notifications Récentes</h2>
          <router-link to="/notifications" class="text-blue-600 hover:text-blue-800 text-sm">
            Voir tout →
          </router-link>
        </div>
        <div class="p-6">
          <div v-if="recentNotifications.length === 0" class="text-center py-8 text-gray-500">
            Aucune notification récente
          </div>
          <div v-else class="space-y-4">
            <div v-for="notification in recentNotifications.slice(0, 5)" :key="notification.id" 
                 class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
              <div class="flex-shrink-0">
                <span class="text-2xl">{{ getNotificationIcon(notification.type) }}</span>
              </div>
              <div class="flex-1">
                <p class="text-sm font-medium text-gray-900">{{ notification.title }}</p>
                <p class="text-sm text-gray-600">{{ notification.message }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ formatDateTime(notification.created_at) }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Actions administratives -->
    <div class="bg-white shadow rounded-lg">
      <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">🛠️ Actions Administratives</h2>
      </div>
      <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <router-link to="/users" 
                      class="flex items-center justify-center p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
            <div class="text-center">
              <span class="text-2xl mb-2 block">👥</span>
              <span class="text-sm font-medium text-blue-900">Gestion des Utilisateurs</span>
            </div>
          </router-link>
          
          <router-link to="/memberships" 
                      class="flex items-center justify-center p-4 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
            <div class="text-center">
              <span class="text-2xl mb-2 block">💳</span>
              <span class="text-sm font-medium text-green-900">Gestion des Abonnements</span>
            </div>
          </router-link>
          
          <router-link to="/calendar" 
                      class="flex items-center justify-center p-4 bg-purple-50 border border-purple-200 rounded-lg hover:bg-purple-100 transition-colors">
            <div class="text-center">
              <span class="text-2xl mb-2 block">📅</span>
              <span class="text-sm font-medium text-purple-900">Vue Calendrier Complète</span>
            </div>
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { useAuthStore } from '../../stores/auth.js';
import { useNotificationStore } from '../../stores/notifications.js';
import { useAdminStore } from '../../stores/admin.js';

export default {
  name: 'AdminDashboard',
  setup() {
    const authStore = useAuthStore();
    const notificationStore = useNotificationStore();
    const adminStore = useAdminStore();
    
    const stats = ref({
      totalUsers: 0,
      activeUsers: 0,
      pendingUsers: 0,
      bannedUsers: 0
    });
    
    const pendingUsers = computed(() => {
      return adminStore.users.filter(user => user.status === 'pending');
    });
    
    const recentNotifications = ref([]);
    
    // Fonctions utilitaires
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('fr-FR');
    };
    
    const formatDateTime = (date) => {
      return new Date(date).toLocaleString('fr-FR');
    };
    
    const getNotificationIcon = (type) => {
      const icons = {
        'warning': '⚠️',
        'success': '✅',
        'error': '❌',
        'info': 'ℹ️',
        'reminder': '⏰',
        'booking': '📅'
      };
      return icons[type] || '📢';
    };
    
    // Actions administratives
    const validateUser = async (user) => {
      try {
        await adminStore.validateUser(user.id);
        
        notificationStore.addNotification({
          title: 'Utilisateur validé',
          message: `${user.name} a été validé avec succès`,
          type: 'success'
        });
        
        // Mettre à jour les stats
        await loadStats();
      } catch (error) {
        console.error('Error validating user:', error);
        notificationStore.addNotification({
          title: 'Erreur',
          message: 'Impossible de valider cet utilisateur',
          type: 'error'
        });
      }
    };
    
    const rejectUser = async (user) => {
      if (!confirm(`Êtes-vous sûr de refuser l'inscription de ${user.name} ?`)) {
        return;
      }
      
      try {
        await adminStore.banUser(user.id, 'Inscription refusée par l\'administrateur');
        
        notificationStore.addNotification({
          title: 'Utilisateur refusé',
          message: `${user.name} a été refusé`,
          type: 'warning'
        });
        
        // Mettre à jour les stats
        await loadStats();
      } catch (error) {
        console.error('Error rejecting user:', error);
        notificationStore.addNotification({
          title: 'Erreur',
          message: 'Impossible de refuser cet utilisateur',
          type: 'error'
        });
      }
    };
    
    // Chargement des données
    const loadStats = async () => {
      try {
        const statsData = await adminStore.fetchStats();
        stats.value = statsData;
      } catch (error) {
        console.error('Error loading stats:', error);
        // Valeurs par défaut en cas d'erreur
        stats.value = {
          totalUsers: 0,
          activeUsers: 0,
          pendingUsers: 0,
          bannedUsers: 0
        };
      }
    };
    
    const loadUsers = async () => {
      try {
        await adminStore.fetchUsers();
      } catch (error) {
        console.error('Error loading users:', error);
      }
    };
    
    const loadNotifications = async () => {
      try {
        // Pour l'instant, on garde les notifications simulées
        recentNotifications.value = [
          {
            id: 1,
            title: 'Nouvelle inscription',
            message: 'Un utilisateur attend la validation',
            type: 'warning',
            created_at: new Date().toISOString()
          }
        ];
      } catch (error) {
        console.error('Error loading notifications:', error);
      }
    };
    
    onMounted(async () => {
      await Promise.all([
        loadStats(),
        loadUsers(),
        loadNotifications()
      ]);
    });
    
    return {
      stats,
      pendingUsers,
      recentNotifications,
      formatDate,
      formatDateTime,
      getNotificationIcon,
      validateUser,
      rejectUser
    };
  }
}
</script>
