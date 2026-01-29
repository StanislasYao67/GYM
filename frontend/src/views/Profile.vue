<template>
  <div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-3xl font-bold text-gray-900 mb-8">Mon Profil</h1>
      
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informations personnelles -->
        <div class="lg:col-span-2">
          <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-medium text-gray-900">Informations personnelles</h2>
            </div>
            <div class="p-6">
              <form @submit.prevent="updateProfile" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Nom complet</label>
                    <input v-model="profile.name" 
                           type="text" 
                           required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input v-model="profile.email" 
                           type="email" 
                           required
                           disabled
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 text-gray-500">
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                    <input v-model="profile.phone" 
                           type="tel"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Rôle</label>
                    <input :value="getRoleLabel(profile.role)" 
                           type="text" 
                           disabled
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 text-gray-500">
                  </div>
                </div>
                
                <div class="flex justify-end space-x-3">
                  <button type="button" 
                          @click="resetProfile"
                          class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Annuler
                  </button>
                  <button type="submit" 
                          :disabled="loading"
                          class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50">
                    {{ loading ? 'Mise à jour...' : 'Mettre à jour' }}
                  </button>
                </div>
              </form>
            </div>
          </div>
          
          <!-- Changement de mot de passe -->
          <div class="bg-white shadow rounded-lg mt-6">
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-medium text-gray-900">Changement de mot de passe</h2>
            </div>
            <div class="p-6">
              <form @submit.prevent="changePassword" class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Mot de passe actuel</label>
                  <input v-model="passwordForm.current_password" 
                         type="password" 
                         required
                         class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700">Nouveau mot de passe</label>
                  <input v-model="passwordForm.password" 
                         type="password" 
                         required
                         minlength="8"
                         class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700">Confirmer le nouveau mot de passe</label>
                  <input v-model="passwordForm.password_confirmation" 
                         type="password" 
                         required
                         class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="flex justify-end">
                  <button type="submit" 
                          :disabled="passwordLoading"
                          class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50">
                    {{ passwordLoading ? 'Changement...' : 'Changer le mot de passe' }}
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Statut du compte -->
          <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-medium text-gray-900">Statut du compte</h2>
            </div>
            <div class="p-6">
              <div class="space-y-4">
                <div class="flex items-center justify-between">
                  <span class="text-sm text-gray-600">Statut</span>
                  <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                        :class="getStatusClass(profile.status)">
                    {{ getStatusLabel(profile.status) }}
                  </span>
                </div>
                
                <div class="flex items-center justify-between">
                  <span class="text-sm text-gray-600">Membre depuis</span>
                  <span class="text-sm text-gray-900">{{ formatDate(profile.created_at) }}</span>
                </div>
                
                <div class="flex items-center justify-between">
                  <span class="text-sm text-gray-600">Type d'abonnement</span>
                  <span class="text-sm text-gray-900">{{ profile.membership_type || 'Aucun' }}</span>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Statistiques -->
          <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-medium text-gray-900">Mes statistiques</h2>
            </div>
            <div class="p-6">
              <div class="space-y-4">
                <div class="flex items-center justify-between">
                  <span class="text-sm text-gray-600">Total des réservations</span>
                  <span class="text-sm font-medium text-gray-900">{{ stats.totalBookings }}</span>
                </div>
                
                <div class="flex items-center justify-between">
                  <span class="text-sm text-gray-600">Réservations ce mois</span>
                  <span class="text-sm font-medium text-gray-900">{{ stats.monthlyBookings }}</span>
                </div>
                
                <div class="flex items-center justify-between">
                  <span class="text-sm text-gray-600">Coachs favoris</span>
                  <span class="text-sm font-medium text-gray-900">{{ stats.favoriteTrainers }}</span>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Notifications -->
          <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-medium text-gray-900">Préférences de notification</h2>
            </div>
            <div class="p-6">
              <div class="space-y-4">
                <label class="flex items-center">
                  <input v-model="preferences.email_notifications" 
                         type="checkbox" 
                         class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                  <span class="ml-2 text-sm text-gray-700">Notifications par email</span>
                </label>
                
                <label class="flex items-center">
                  <input v-model="preferences.booking_reminders" 
                         type="checkbox" 
                         class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                  <span class="ml-2 text-sm text-gray-700">Rappels de réservation</span>
                </label>
                
                <label class="flex items-center">
                  <input v-model="preferences.newsletter" 
                         type="checkbox" 
                         class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                  <span class="ml-2 text-sm text-gray-700">Newsletter</span>
                </label>
              </div>
              
              <button @click="updatePreferences" 
                      :disabled="preferencesLoading"
                      class="mt-4 w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50">
                {{ preferencesLoading ? 'Mise à jour...' : 'Sauvegarder les préférences' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { useAuthStore } from '../stores/auth.js';
import { useNotificationStore } from '../stores/notifications.js';

export default {
  name: 'Profile',
  setup() {
    const authStore = useAuthStore();
    const notificationStore = useNotificationStore();
    
    const loading = ref(false);
    const passwordLoading = ref(false);
    const preferencesLoading = ref(false);
    
    const profile = ref({
      name: '',
      email: '',
      phone: '',
      role: '',
      status: '',
      membership_type: '',
      created_at: ''
    });
    
    const passwordForm = ref({
      current_password: '',
      password: '',
      password_confirmation: ''
    });
    
    const preferences = ref({
      email_notifications: true,
      booking_reminders: true,
      newsletter: false
    });
    
    const stats = ref({
      totalBookings: 0,
      monthlyBookings: 0,
      favoriteTrainers: 0
    });
    
    const originalProfile = ref({});
    
    // Fonctions utilitaires
    const getRoleLabel = (role) => {
      const labels = {
        'admin': 'Admin',
        'trainer': 'Coach',
        'user': 'Utilisateur'
      };
      return labels[role] || role;
    };
    
    const getStatusClass = (status) => {
      const classes = {
        'active': 'bg-green-100 text-green-800',
        'banned': 'bg-red-100 text-red-800',
        'pending': 'bg-yellow-100 text-yellow-800'
      };
      return classes[status] || 'bg-gray-100 text-gray-800';
    };
    
    const getStatusLabel = (status) => {
      const labels = {
        'active': 'Actif',
        'banned': 'Banni',
        'pending': 'En attente'
      };
      return labels[status] || status;
    };
    
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('fr-FR');
    };
    
    // Actions
    const loadProfile = () => {
      if (authStore.user) {
        profile.value = { ...authStore.user };
        originalProfile.value = { ...authStore.user };
        loadStats();
      }
    };
    
    const loadStats = async () => {
      try {
        // Simulation de chargement des statistiques
        stats.value = {
          totalBookings: 15,
          monthlyBookings: 4,
          favoriteTrainers: 3
        };
      } catch (error) {
        console.error('Error loading stats:', error);
      }
    };
    
    const updateProfile = async () => {
      try {
        loading.value = true;
        
        // Simulation de mise à jour
        await new Promise(resolve => setTimeout(resolve, 1000));
        
        // Mettre à jour le store
        authStore.user = { ...authStore.user, ...profile.value };
        
        notificationStore.addNotification({
          title: 'Profil mis à jour',
          message: 'Vos informations ont été mises à jour avec succès',
          type: 'success'
        });
        
        originalProfile.value = { ...profile.value };
      } catch (error) {
        console.error('Error updating profile:', error);
        notificationStore.addNotification({
          title: 'Erreur',
          message: 'Une erreur est survenue lors de la mise à jour',
          type: 'error'
        });
      } finally {
        loading.value = false;
      }
    };
    
    const changePassword = async () => {
      try {
        if (passwordForm.value.password !== passwordForm.value.password_confirmation) {
          notificationStore.addNotification({
            title: 'Erreur',
            message: 'Les mots de passe ne correspondent pas',
            type: 'error'
          });
          return;
        }
        
        passwordLoading.value = true;
        
        // Simulation de changement de mot de passe
        await new Promise(resolve => setTimeout(resolve, 1000));
        
        notificationStore.addNotification({
          title: 'Mot de passe changé',
          message: 'Votre mot de passe a été changé avec succès',
          type: 'success'
        });
        
        // Réinitialiser le formulaire
        passwordForm.value = {
          current_password: '',
          password: '',
          password_confirmation: ''
        };
      } catch (error) {
        console.error('Error changing password:', error);
        notificationStore.addNotification({
          title: 'Erreur',
          message: 'Une erreur est survenue lors du changement de mot de passe',
          type: 'error'
        });
      } finally {
        passwordLoading.value = false;
      }
    };
    
    const updatePreferences = async () => {
      try {
        preferencesLoading.value = true;
        
        // Simulation de mise à jour des préférences
        await new Promise(resolve => setTimeout(resolve, 500));
        
        notificationStore.addNotification({
          title: 'Préférences mises à jour',
          message: 'Vos préférences de notification ont été sauvegardées',
          type: 'success'
        });
      } catch (error) {
        console.error('Error updating preferences:', error);
        notificationStore.addNotification({
          title: 'Erreur',
          message: 'Une erreur est survenue lors de la mise à jour des préférences',
          type: 'error'
        });
      } finally {
        preferencesLoading.value = false;
      }
    };
    
    const resetProfile = () => {
      profile.value = { ...originalProfile.value };
    };
    
    onMounted(() => {
      loadProfile();
    });
    
    return {
      loading,
      passwordLoading,
      preferencesLoading,
      profile,
      passwordForm,
      preferences,
      stats,
      getRoleLabel,
      getStatusClass,
      getStatusLabel,
      formatDate,
      updateProfile,
      changePassword,
      updatePreferences,
      resetProfile
    };
  }
}
</script>
