<template>
  <div class="space-y-6">
    <!-- En-tête personnalisé -->
    <div class="bg-white shadow rounded-lg p-6">
      <h1 class="text-3xl font-bold text-gray-900">
        Tableau de bord de {{ authStore.user?.name || 'Client' }}
      </h1>
      <p class="text-gray-600 mt-2">Bienvenue dans votre espace personnel</p>
    </div>
    
    <!-- Statistiques personnelles -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-blue-100 text-sm">Mon abonnement</p>
            <p class="text-2xl font-bold">{{ userStats.membershipPlan || 'Aucun' }}</p>
            <p class="text-blue-100 text-sm mt-1">{{ userStats.membershipDaysLeft }} jours restants</p>
          </div>
          <div class="p-3 bg-white bg-opacity-20 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
            </svg>
          </div>
        </div>
      </div>
      
      <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow p-6 text-white">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-green-100 text-sm">Réservations cette semaine</p>
            <p class="text-2xl font-bold">{{ userStats.weeklyBookings }}</p>
            <p class="text-green-100 text-sm mt-1">{{ userStats.upcomingBookings }} à venir</p>
          </div>
          <div class="p-3 bg-white bg-opacity-20 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
        </div>
      </div>
      
      <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow p-6 text-white">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-purple-100 text-sm">Coachs favoris</p>
            <p class="text-2xl font-bold">{{ userStats.favoriteTrainers }}</p>
            <p class="text-purple-100 text-sm mt-1">Disponibles</p>
          </div>
          <div class="p-3 bg-white bg-opacity-20 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
          </div>
        </div>
      </div>
      
      <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg shadow p-6 text-white">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-orange-100 text-sm">Progression mensuelle</p>
            <p class="text-2xl font-bold">{{ userStats.monthlyProgress }}%</p>
            <p class="text-orange-100 text-sm mt-1">{{ userStats.visitsThisMonth }} visites</p>
          </div>
          <div class="p-3 bg-white bg-opacity-20 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Prochaines réservations -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
          <h2 class="text-lg font-medium text-gray-900">Mes prochaines réservations</h2>
          <router-link to="/calendar" class="text-blue-600 hover:text-blue-800 text-sm">
            Voir tout →
          </router-link>
        </div>
        <div class="p-6">
          <div v-if="upcomingBookings.length === 0" class="text-center py-8 text-gray-500">
            Aucune réservation à venir
          </div>
          <div v-else class="space-y-4">
            <div v-for="booking in upcomingBookings.slice(0, 3)" :key="booking.id" 
                 class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
              <div class="flex items-center space-x-4">
                <div class="p-2 bg-blue-100 rounded-full">
                  <span class="text-blue-600">{{ getBookingIcon(booking) }}</span>
                </div>
                <div>
                  <p class="font-medium text-gray-900">{{ getBookingTitle(booking) }}</p>
                  <p class="text-sm text-gray-500">{{ formatDateTime(booking.start_time) }}</p>
                </div>
              </div>
              <div class="flex space-x-2">
                <button @click="viewBooking(booking)" class="text-blue-600 hover:text-blue-800">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Coachs recommandés -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
          <h2 class="text-lg font-medium text-gray-900">Coachs recommandés</h2>
          <router-link to="/trainers" class="text-blue-600 hover:text-blue-800 text-sm">
            Voir tout →
          </router-link>
        </div>
        <div class="p-6">
          <div class="space-y-4">
            <div v-for="trainer in recommendedTrainers" :key="trainer.id" 
                 class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
              <div class="flex items-center space-x-4">
                <img :src="`https://picsum.photos/seed/${trainer.name}/50/50.jpg`" 
                     :alt="trainer.name" class="w-12 h-12 rounded-full object-cover">
                <div>
                  <p class="font-medium text-gray-900">{{ trainer.name }}</p>
                  <p class="text-sm text-gray-500">{{ trainer.specialization }}</p>
                  <div class="flex items-center mt-1">
                    <span class="text-yellow-500 text-sm">⭐</span>
                    <span class="text-sm text-gray-700 ml-1">{{ trainer.rating }}/5</span>
                  </div>
                </div>
              </div>
              <button @click="bookTrainer(trainer)" 
                      class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 text-sm">
                Réserver
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Activités récentes -->
    <div class="bg-white shadow rounded-lg">
      <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Mon activité récente</h2>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Détails</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="activity in userActivities" :key="activity.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                      :class="getActivityTypeClass(activity.type)">
                  {{ getActivityTypeLabel(activity.type) }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-500">{{ activity.details }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ formatDate(activity.date) }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                      :class="getStatusClass(activity.status)">
                  {{ activity.status }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { useAuthStore } from '../../stores/auth.js';
import { useGymStore } from '../../stores/gym.js';
import { useNotificationStore } from '../../stores/notifications.js';

export default {
  name: 'DashboardIndex',
  setup() {
    const authStore = useAuthStore();
    const gymStore = useGymStore();
    const notificationStore = useNotificationStore();

    // Statistiques personnalisées pour l'utilisateur
    const userStats = computed(() => {
      return gymStore.getStats();
    });

    // Prochaines réservations
    const upcomingBookings = computed(() => {
      return gymStore.getUpcomingBookings();
    });

    // Coachs recommandés (mock data pour l'instant)
    const recommendedTrainers = ref([
      {
        id: 1,
        name: 'Sarah Martin',
        specialization: 'Musculation & Fitness',
        rating: 4.8
      },
      {
        id: 2,
        name: 'Thomas Dubois',
        specialization: 'CrossFit & HIIT',
        rating: 4.9
      },
      {
        id: 3,
        name: 'Emma Lefebvre',
        specialization: 'Yoga & Pilates',
        rating: 4.7
      }
    ]);

    // Activités de l'utilisateur
    const userActivities = computed(() => {
      const bookings = gymStore.bookings.filter(b => b.user_id === authStore.user?.id);
      const memberships = gymStore.memberships.filter(m => m.user_id === authStore.user?.id);
      
      const activities = [];
      
      // Ajouter les réservations
      bookings.forEach(booking => {
        activities.push({
          id: `booking-${booking.id}`,
          type: 'booking',
          details: getBookingTitle(booking),
          date: booking.start_time,
          status: booking.status
        });
      });
      
      // Ajouter les adhésions
      memberships.forEach(membership => {
        activities.push({
          id: `membership-${membership.id}`,
          type: 'membership',
          details: `Adhésion ${membership.plan}`,
          date: membership.created_at,
          status: membership.status
        });
      });
      
      // Trier par date (plus récent d'abord)
      return activities.sort((a, b) => new Date(b.date) - new Date(a.date)).slice(0, 10);
    });

    // Fonctions utilitaires
    const getBookingTitle = (booking) => {
      if (booking.bookable_type.includes('GymClass')) {
        return 'Cours collectif';
      } else if (booking.bookable_type.includes('Equipment')) {
        return 'Réservation équipement';
      } else if (booking.bookable_type.includes('Trainer')) {
        return 'Session avec coach';
      }
      return 'Réservation';
    };

    const getBookingIcon = (booking) => {
      if (booking.bookable_type.includes('GymClass')) {
        return '🧘';
      } else if (booking.bookable_type.includes('Equipment')) {
        return '🏃';
      } else if (booking.bookable_type.includes('Trainer')) {
        return '👨‍🏫';
      }
      return '📅';
    };

    const getActivityTypeClass = (type) => {
      const classes = {
        booking: 'bg-blue-100 text-blue-800',
        membership: 'bg-green-100 text-green-800',
        training: 'bg-purple-100 text-purple-800',
        equipment: 'bg-orange-100 text-orange-800'
      };
      return classes[type] || 'bg-gray-100 text-gray-800';
    };

    const getActivityTypeLabel = (type) => {
      const labels = {
        booking: 'Réservation',
        membership: 'Adhésion',
        training: 'Entraînement',
        equipment: 'Équipement'
      };
      return labels[type] || type;
    };

    const getStatusClass = (status) => {
      const classes = {
        'confirmé': 'bg-green-100 text-green-800',
        'actif': 'bg-green-100 text-green-800',
        'confirmed': 'bg-green-100 text-green-800',
        'active': 'bg-green-100 text-green-800',
        'terminé': 'bg-gray-100 text-gray-800',
        'en cours': 'bg-yellow-100 text-yellow-800',
        'annulé': 'bg-red-100 text-red-800',
        'cancelled': 'bg-red-100 text-red-800'
      };
      return classes[status] || 'bg-gray-100 text-gray-800';
    };

    const formatDateTime = (dateTime) => {
      if (!dateTime) return 'N/A';
      return new Date(dateTime).toLocaleString('fr-FR', {
        day: 'numeric',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit'
      });
    };

    const formatDate = (date) => {
      if (!date) return 'N/A';
      return new Date(date).toLocaleDateString('fr-FR');
    };

    const viewBooking = (booking) => {
      notificationStore.addNotification({
        title: 'Détails de la réservation',
        message: `Consultation de la réservation: ${getBookingTitle(booking)}`,
        type: 'booking'
      });
    };

    const bookTrainer = (trainer) => {
      // Rediriger vers le calendrier avec présélection du coach
      const bookingData = {
        trainer_id: trainer.id,
        trainer_name: trainer.name
      };
      
      localStorage.setItem('selectedTrainer', JSON.stringify(bookingData));
      
      notificationStore.addNotification({
        title: 'Coach présélectionné',
        message: `Redirection vers le calendrier pour réserver avec ${trainer.name}`,
        type: 'booking'
      });
      
      setTimeout(() => {
        window.location.href = '/calendar';
      }, 1000);
    };

    onMounted(async () => {
      // Initialiser les données utilisateur
      await gymStore.initializeData();
      await gymStore.initializeWithDefaults();
      
      // Envoyer une notification de bienvenue si c'est la première connexion
      if (authStore.user && !localStorage.getItem('welcome-sent')) {
        notificationStore.notifyWelcome(authStore.user);
        localStorage.setItem('welcome-sent', 'true');
      }
    });

    return {
      authStore,
      userStats,
      upcomingBookings,
      recommendedTrainers,
      userActivities,
      getBookingTitle,
      getBookingIcon,
      getActivityTypeClass,
      getActivityTypeLabel,
      getStatusClass,
      formatDateTime,
      formatDate,
      viewBooking,
      bookTrainer
    };
  }
}
</script>
