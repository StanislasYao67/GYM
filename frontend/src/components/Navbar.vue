<template>
  <nav class="bg-white shadow-lg border-b border-gray-200 relative z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">
        <div class="flex items-center">
          <router-link to="/" class="flex-shrink-0 flex items-center">
            <span class="text-xl font-bold text-blue-600">💪 GymManager</span>
          </router-link>
        </div>
        
        <!-- Navigation centrale - seulement si connecté -->
        <div v-if="authStore.isAuthenticated" class="hidden md:flex items-center space-x-6">
          <router-link to="/dashboard" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
            📊 Tableau de bord
          </router-link>
          <router-link to="/memberships" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
            💳 Abonnements
          </router-link>
          <router-link to="/calendar" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
            📅 Calendrier
          </router-link>
          <router-link to="/trainers" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
            👨‍🏫 Coachs
          </router-link>
          <router-link v-if="authStore.isAdmin" to="/admin" class="text-purple-700 hover:text-purple-600 px-3 py-2 rounded-md text-sm font-medium transition-colors font-bold">
            🎛️ Administration
          </router-link>
          <router-link v-if="authStore.isAdmin" to="/users" class="text-purple-600 hover:text-purple-500 px-3 py-2 rounded-md text-sm font-medium transition-colors">
            👥 Utilisateurs
          </router-link>
        </div>
        
        <!-- Actions utilisateur -->
        <div class="flex items-center space-x-3">
          <template v-if="!authStore.isAuthenticated">
            <router-link to="/auth" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
              Connexion
            </router-link>
          </template>
          <template v-else>
            <!-- Cloche de notifications -->
            <div class="relative notification-dropdown">
              <button @click="toggleNotifications" 
                      class="relative p-2 text-gray-600 hover:text-blue-600 transition-colors rounded-full hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>
                <!-- Badge de notifications -->
                <span v-if="unreadCount > 0" 
                      class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold animate-pulse">
                  {{ unreadCount > 9 ? '9+' : unreadCount }}
                </span>
              </button>
            </div>
            
            <router-link to="/profile" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
              👤 Profil
            </router-link>
            <div class="flex items-center space-x-2 bg-gray-50 px-3 py-2 rounded-md">
              <span class="text-sm text-gray-700 font-medium">{{ authStore.user?.name }}</span>
              <button @click="handleLogout" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm font-medium transition-colors">
                Déconnexion
              </button>
            </div>
          </template>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted, onUnmounted, inject } from 'vue';
import { useAuthStore } from '../stores/auth.js';

const authStore = useAuthStore();
const notificationsRef = inject('notificationsRef');
const unreadCount = ref(0);

const handleLogout = async () => {
  await authStore.logout();
};

const toggleNotifications = () => {
  if (notificationsRef && notificationsRef.value) {
    notificationsRef.value.toggleDropdown();
  }
};

const updateUnreadCount = () => {
  if (notificationsRef && notificationsRef.value) {
    unreadCount.value = notificationsRef.value.unreadCount;
  }
};

// Mettre à jour le compteur toutes les 5 secondes
let interval = null;

onMounted(() => {
  updateUnreadCount();
  interval = setInterval(updateUnreadCount, 5000);
});

onUnmounted(() => {
  if (interval) {
    clearInterval(interval);
  }
});
</script>
