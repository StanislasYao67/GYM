<template>
  <div id="app" class="min-h-screen bg-gray-50">
    <Navbar />
    <Notifications ref="notificationsRef" />
    
    <main class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <router-view />
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, provide, onMounted } from 'vue';
import Navbar from './components/Navbar.vue';
import Notifications from './components/Notifications.vue';
import { useNotificationStore } from './stores/notifications.js';

const notificationsRef = ref(null);

// Fournir la référence aux composants enfants
provide('notificationsRef', notificationsRef);

// Initialiser le système de notifications
const notificationStore = useNotificationStore();

onMounted(() => {
  notificationStore.initialize();
  
  // Ajouter quelques notifications de test après 2 secondes
  setTimeout(() => {
    notificationStore.addNotification({
      title: 'Bienvenue dans GymManager',
      message: 'Votre système de gestion de gym est prêt',
      type: 'success',
      persistent: false
    });
    
    notificationStore.addNotification({
      title: 'Rappel de réservation',
      message: 'Vous avez une séance prévue demain à 10h00',
      type: 'reminder',
      persistent: false // Changé à false
    });
  }, 2000);
});
</script>
