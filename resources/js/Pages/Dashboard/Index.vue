<template>
  <div class="p-8 space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold">Abonnement Actif</h3>
        <p class="text-3xl font-bold text-blue-600">
          {{ stats.activeMembership ? 'Oui' : 'Non' }}
        </p>
      </div>
      <!-- Autres stats -->
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div>
        <h3 class="text-xl font-semibold mb-4">Prochaines Réservations</h3>
        <div v-for="booking in upcomingBookings" :key="booking.id" class="p-4 bg-gray-50 rounded-lg mb-3">
          <p>{{ booking.bookable_type === 'App\\Models\\GymClass' ? 'Cours' : 'Équipement' }} - {{ booking.start_time | date }}</p>
        </div>
      </div>
      
      <div>
        <h3 class="text-xl font-semibold mb-4">Mes Abonnements</h3>
        <div v-for="membership in memberships" :key="membership.id" class="p-4 bg-blue-50 rounded-lg mb-3">
          <p class="font-semibold">{{ membership.plan.toUpperCase() }}</p>
          <p>Valable jusqu'au {{ membership.end_date }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  memberships: Array,
  upcomingBookings: Array,
  stats: Object
});
</script>
