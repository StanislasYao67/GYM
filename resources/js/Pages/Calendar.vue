<template>
  <div class="p-6">
    <FullCalendar :options="calendarOptions" />
  </div>
</template>

<script setup>
import { Inertia } from '@inertiajs/inertia';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';

const props = defineProps({ events: Array });

const calendarOptions = {
  plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
  initialView: 'timeGridWeek',
  headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
  events: props.events,
  dateClick: function(info) {
    Inertia.post('/bookings', {
      bookable_id: 1, // À adapter avec sélection
      bookable_type: 'App\\Models\\Equipment',
      start_time: info.dateStr,
      end_time: new Date(new Date(info.dateStr).getTime() + 60*60*1000).toISOString()
    });
  },
  eventClick: function(info) {
    // Ouvrir détails réservation
  }
};
</script>
