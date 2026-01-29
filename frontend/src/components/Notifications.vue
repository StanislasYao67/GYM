<template>
  <!-- Dropdown des notifications -->
  <div v-if="showDropdown" class="fixed top-16 right-4 w-96 bg-white rounded-lg shadow-xl border border-gray-200 z-50 max-h-96 overflow-hidden">
    <div class="p-4 border-b border-gray-200">
      <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
      <p class="text-sm text-gray-500">{{ notifications.length }} notification(s)</p>
    </div>
    
    <div class="max-h-64 overflow-y-auto">
      <div v-if="notifications.length === 0" class="p-8 text-center text-gray-500">
        <div class="text-4xl mb-2">🔔</div>
        <p>Aucune notification</p>
      </div>
      
      <div v-else class="divide-y divide-gray-100">
        <div v-for="notification in notifications" :key="notification.id" 
             class="p-4 hover:bg-gray-50 transition-colors cursor-pointer"
             @click="handleNotificationClick(notification)">
          <div class="flex items-start space-x-3">
            <div class="flex-shrink-0 mt-1">
              <span class="text-xl">{{ getNotificationIcon(notification.type) }}</span>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-900 truncate">{{ notification.title }}</p>
                <button @click.stop="removeNotification(notification.id)" 
                        class="text-gray-400 hover:text-gray-600 ml-2">
                  ✕
                </button>
              </div>
              <p class="text-sm text-gray-600 mt-1">{{ notification.message }}</p>
              <div class="flex items-center justify-between mt-2">
                <p class="text-xs text-gray-400">{{ formatTime(notification.created_at) }}</p>
                <div v-if="notification.requiresAction" class="flex space-x-2">
                  <button @click.stop="handleAction(notification)"
                          class="text-xs bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">
                    Action
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Notifications flottantes (uniquement pour les alertes critiques) -->
  <div class="fixed top-20 right-4 z-50 space-y-2 max-w-sm">
    <div 
      v-for="notification in criticalNotifications" 
      :key="notification.id"
      :class="[
        'p-4 rounded-lg shadow-lg transform transition-all duration-300 animate-slide-in',
        getNotificationClass(notification.type)
      ]"
    >
      <div class="flex justify-between items-start">
        <div class="flex-1">
          <div class="flex items-center mb-1">
            <span class="text-lg mr-2">{{ getNotificationIcon(notification.type) }}</span>
            <h4 class="font-semibold">{{ notification.title }}</h4>
          </div>
          <p class="text-sm mt-1">{{ notification.message }}</p>
          <div class="flex justify-between items-center mt-2">
            <p class="text-xs opacity-75">{{ formatTime(notification.created_at) }}</p>
            <div v-if="notification.requiresAction" class="flex space-x-2">
              <button 
                @click="handleAction(notification)"
                class="text-xs bg-white bg-opacity-20 px-2 py-1 rounded hover:bg-opacity-30"
              >
                Action
              </button>
            </div>
          </div>
        </div>
        <button 
          @click="removeNotification(notification.id)"
          class="ml-3 text-white hover:text-gray-200"
        >
          ✕
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useNotificationStore } from '../stores/notifications.js';
import { useRouter } from 'vue-router';

const notificationStore = useNotificationStore();
const router = useRouter();
const showDropdown = ref(false);

const notifications = computed(() => notificationStore.notifications);
const criticalNotifications = computed(() => 
  notifications.value.filter(n => n.persistent && n.type === 'error' && !n.closed)
);

const getNotificationClass = (type) => {
  const classes = {
    'reminder': 'bg-blue-500 text-white',
    'booking': 'bg-green-500 text-white',
    'warning': 'bg-yellow-500 text-white',
    'error': 'bg-red-500 text-white',
    'success': 'bg-green-600 text-white',
    'info': 'bg-blue-600 text-white'
  };
  return classes[type] || 'bg-gray-500 text-white';
};

const getNotificationIcon = (type) => {
  const icons = {
    'reminder': '⏰',
    'booking': '📅',
    'warning': '⚠️',
    'error': '❌',
    'success': '✅',
    'info': 'ℹ️'
  };
  return icons[type] || '📢';
};

const formatTime = (date) => {
  return new Date(date).toLocaleTimeString('fr-FR', { 
    hour: '2-digit', 
    minute: '2-digit' 
  });
};

const toggleDropdown = () => {
  showDropdown.value = !showDropdown.value;
};

const closeDropdown = () => {
  showDropdown.value = false;
};

const handleNotificationClick = (notification) => {
  if (!notification.read) {
    notificationStore.markAsRead(notification.id);
  }
  closeDropdown();
};

const removeNotification = (id) => {
  notificationStore.removeNotification(id);
};

const handleAction = (notification) => {
  if (notification.actionType === 'user_validation') {
    router.push('/admin');
    notificationStore.removeNotification(notification.id);
    closeDropdown();
  }
};

// Exposer les méthodes pour la navbar
defineExpose({
  toggleDropdown,
  closeDropdown,
  unreadCount: computed(() => notifications.value.length)
});
</script>

<style scoped>
@keyframes slide-in {
  from {
    transform: translateX(100%);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

.animate-slide-in {
  animation: slide-in 0.3s ease-out;
}
</style>
