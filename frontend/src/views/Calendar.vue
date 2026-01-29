<template>
    <div class="calendar p-6">
        <h1 class="text-3xl font-bold mb-8">Réservations</h1>
        
        <!-- Filtres et actions -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type de réservation</label>
                    <select 
                        v-model="selectedType"
                        @change="filterBookings"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="all">Tous les types</option>
                        <option value="equipment">Équipements</option>
                        <option value="class">Cours collectifs</option>
                        <option value="trainer">Coach personnel</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <select 
                        v-model="selectedStatus"
                        @change="filterBookings"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="all">Tous les statuts</option>
                        <option value="confirmed">Confirmées</option>
                        <option value="pending">En attente</option>
                        <option value="cancelled">Annulées</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Période</label>
                    <select 
                        v-model="selectedPeriod"
                        @change="changePeriod"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="week">Cette semaine</option>
                        <option value="month">Ce mois</option>
                        <option value="next">Le mois prochain</option>
                    </select>
                </div>
                
                <div class="flex items-end">
                    <button 
                        @click="showBookingModal = true"
                        class="w-full bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors"
                    >
                        + Nouvelle Réservation
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-sm text-blue-600 font-medium">Total réservations</p>
                <p class="text-2xl font-bold text-blue-900">{{ filteredBookings.length }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <p class="text-sm text-green-600 font-medium">Confirmées</p>
                <p class="text-2xl font-bold text-green-900">{{ confirmedBookings }}</p>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg">
                <p class="text-sm text-yellow-600 font-medium">Cette semaine</p>
                <p class="text-2xl font-bold text-yellow-900">{{ weeklyBookings }}</p>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg">
                <p class="text-sm text-purple-600 font-medium">À venir</p>
                <p class="text-2xl font-bold text-purple-900">{{ upcomingBookings }}</p>
            </div>
        </div>

        <!-- Vue calendrier et liste -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Calendrier -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold">Calendrier</h2>
                        <div class="flex space-x-2">
                            <button 
                                @click="previousPeriod"
                                class="p-2 hover:bg-gray-100 rounded"
                            >
                                ←
                            </button>
                            <span class="px-3 py-2 font-medium">{{ currentPeriodLabel }}</span>
                            <button 
                                @click="nextPeriod"
                                class="p-2 hover:bg-gray-100 rounded"
                            >
                                →
                            </button>
                        </div>
                    </div>
                    
                    <FullCalendar :options="calendarOptions" />
                </div>
            </div>

            <!-- Réservations à venir -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Réservations à venir</h3>
                    
                    <div v-if="upcomingBookingsList.length === 0" class="text-center py-8 text-gray-500">
                        Aucune réservation à venir
                    </div>
                    
                    <div v-else class="space-y-3">
                        <div v-for="booking in upcomingBookingsList" :key="booking.id" 
                             class="border rounded-lg p-3 hover:bg-gray-50">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-sm">{{ getBookingTitle(booking) }}</h4>
                                    <p class="text-xs text-gray-600 mt-1">
                                        {{ formatDateTime(booking.start_time) }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        Durée: {{ getDuration(booking) }}
                                    </p>
                                </div>
                                <span :class="getStatusBadgeClass(booking.status)">
                                    {{ getStatusLabel(booking.status) }}
                                </span>
                            </div>
                            
                            <div class="mt-3 flex space-x-2">
                                <button 
                                    @click="viewBooking(booking)"
                                    class="flex-1 px-2 py-1 bg-blue-500 text-white text-xs rounded hover:bg-blue-600"
                                >
                                    Voir
                                </button>
                                <button 
                                    v-if="booking.status === 'confirmed'"
                                    @click="cancelBooking(booking)"
                                    class="flex-1 px-2 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600"
                                >
                                    Annuler
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de réservation -->
        <ModalForm
            :show="showBookingModal"
            title="Nouvelle Réservation"
            submitText="Réserver"
            :loading="loading"
            @close="showBookingModal = false"
            @submit="handleCreateBooking"
        >
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type de réservation</label>
                    <select 
                        v-model="bookingForm.type"
                        @change="updateBookingOptions"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Sélectionner un type</option>
                        <option value="equipment">Équipement</option>
                        <option value="class">Cours collectif</option>
                        <option value="trainer">Coach personnel</option>
                    </select>
                </div>
                
                <div v-if="bookingForm.type">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ getBookingLabel() }}
                    </label>
                    <select 
                        v-model="bookingForm.bookable_id"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Sélectionner une option</option>
                        <option v-for="option in bookingOptions" :key="option.id" :value="option.id">
                            {{ option.name }} - {{ option.description }}
                        </option>
                    </select>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                        <input 
                            v-model="bookingForm.date"
                            type="date" 
                            required
                            :min="minDate"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Heure</label>
                        <input 
                            v-model="bookingForm.time"
                            type="time" 
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Durée (minutes)</label>
                    <select 
                        v-model="bookingForm.duration"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="30">30 minutes</option>
                        <option value="60">1 heure</option>
                        <option value="90">1h30</option>
                        <option value="120">2 heures</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optionnel)</label>
                    <textarea 
                        v-model="bookingForm.notes"
                        rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Informations supplémentaires..."
                    ></textarea>
                </div>
            </div>
        </ModalForm>

        <!-- Modal de détails de réservation -->
        <ModalForm
            :show="showDetailsModal"
            :title="'Détails de la réservation'"
            @close="showDetailsModal = false"
        >
            <div v-if="selectedBooking" class="space-y-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-lg mb-2">{{ getBookingTitle(selectedBooking) }}</h3>
                    <div class="space-y-2 text-sm">
                        <p><strong>Date:</strong> {{ formatDateTime(selectedBooking.start_time) }}</p>
                        <p><strong>Durée:</strong> {{ getDuration(selectedBooking) }}</p>
                        <p><strong>Statut:</strong> 
                            <span :class="getStatusBadgeClass(selectedBooking.status)">
                                {{ getStatusLabel(selectedBooking.status) }}
                            </span>
                        </p>
                        <p v-if="selectedBooking.notes"><strong>Notes:</strong> {{ selectedBooking.notes }}</p>
                    </div>
                </div>
                
                <div v-if="selectedBooking.status === 'confirmed'" class="flex space-x-2">
                    <button 
                        @click="cancelBooking(selectedBooking)"
                        class="flex-1 px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600"
                    >
                        Annuler la réservation
                    </button>
                    <button 
                        @click="modifyBooking(selectedBooking)"
                        class="flex-1 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600"
                    >
                        Modifier
                    </button>
                </div>
            </div>
        </ModalForm>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import ModalForm from '../components/ModalForm.vue';
import { useGymStore } from '../stores/gym.js';
import { useNotificationStore } from '../stores/notifications.js';
import { useAuthStore } from '../stores/auth.js';

const gymStore = useGymStore();
const notificationStore = useNotificationStore();
const authStore = useAuthStore();

// État
const loading = ref(false);
const showBookingModal = ref(false);
const showDetailsModal = ref(false);
const selectedBooking = ref(null);
const selectedType = ref('all');
const selectedStatus = ref('all');
const selectedPeriod = ref('week');
const currentPeriod = ref(new Date());

// Formulaire de réservation
const bookingForm = ref({
    type: '',
    bookable_id: '',
    date: '',
    time: '',
    duration: '60',
    notes: ''
});

// Options pour les réservations
const bookingOptions = ref([]);

// Données simulées
const mockEquipment = [
    { id: 1, name: 'Tapis de course Pro', description: 'Cardio intense', type: 'equipment' },
    { id: 2, name: 'Haltères 10kg', description: 'Musculation', type: 'equipment' },
    { id: 3, name: 'Banc de presse', description: 'Pectoraux', type: 'equipment' }
];

const mockClasses = [
    { id: 1, name: 'Yoga', description: 'Détente et flexibilité', type: 'class' },
    { id: 2, name: 'CrossFit', description: 'Entraînement intense', type: 'class' },
    { id: 3, name: 'Spinning', description: 'Cardio en groupe', type: 'class' }
];

const mockTrainers = [
    { id: 1, name: 'Sarah Martin', description: 'Musculation & Fitness', type: 'trainer' },
    { id: 2, name: 'Thomas Dubois', description: 'CrossFit & HIIT', type: 'trainer' },
    { id: 3, name: 'Emma Lefebvre', description: 'Yoga & Pilates', type: 'trainer' }
];

// Données calculées
const filteredBookings = computed(() => {
    let bookings = gymStore.bookings.filter(b => b.user_id === authStore.user?.id);
    
    if (selectedType.value !== 'all') {
        bookings = bookings.filter(b => b.bookable_type.toLowerCase().includes(selectedType.value));
    }
    
    if (selectedStatus.value !== 'all') {
        bookings = bookings.filter(b => b.status === selectedStatus.value);
    }
    
    return bookings;
});

const confirmedBookings = computed(() => {
    return filteredBookings.value.filter(b => b.status === 'confirmed').length;
});

const weeklyBookings = computed(() => {
    const now = new Date();
    const weekStart = new Date(now.setDate(now.getDate() - now.getDay()));
    const weekEnd = new Date(now.setDate(now.getDate() - now.getDay() + 6));
    
    return filteredBookings.value.filter(b => {
        const bookingDate = new Date(b.start_time);
        return bookingDate >= weekStart && bookingDate <= weekEnd;
    }).length;
});

const upcomingBookings = computed(() => {
    return filteredBookings.value.filter(b => 
        b.status === 'confirmed' && 
        new Date(b.start_time) > new Date()
    ).length;
});

const upcomingBookingsList = computed(() => {
    return filteredBookings.value
        .filter(b => b.status === 'confirmed' && new Date(b.start_time) > new Date())
        .sort((a, b) => new Date(a.start_time) - new Date(b.start_time))
        .slice(0, 5);
});

const currentPeriodLabel = computed(() => {
    return currentPeriod.value.toLocaleDateString('fr-FR', { 
        month: 'long', 
        year: 'numeric' 
    });
});

const minDate = computed(() => {
    return new Date().toISOString().split('T')[0];
});

// Options FullCalendar
const calendarOptions = computed(() => ({
    plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
    initialView: 'timeGridWeek',
    headerToolbar: { 
        left: 'prev,next today', 
        center: 'title', 
        right: 'dayGridMonth,timeGridWeek,timeGridDay' 
    },
    events: filteredBookings.value.map(booking => ({
        id: booking.id,
        title: getBookingTitle(booking),
        start: booking.start_time,
        end: booking.end_time,
        backgroundColor: getEventColor(booking.status),
        borderColor: getEventColor(booking.status),
        extendedProps: { booking }
    })),
    dateClick: handleDateClick,
    eventClick: handleEventClick,
    slotMinTime: '06:00:00',
    slotMaxTime: '22:00:00',
    locale: 'fr'
}));

// Méthodes
const getBookingTitle = (booking) => {
    if (booking.bookable_type.includes('Equipment')) {
        return '🏃 ' + (mockEquipment.find(e => e.id === booking.bookable_id)?.name || 'Équipement');
    } else if (booking.bookable_type.includes('GymClass')) {
        return '🧘 ' + (mockClasses.find(c => c.id === booking.bookable_id)?.name || 'Cours');
    } else if (booking.bookable_type.includes('Trainer')) {
        return '👨‍🏫 ' + (mockTrainers.find(t => t.id === booking.bookable_id)?.name || 'Coach');
    }
    return 'Réservation';
};

const getEventColor = (status) => {
    const colors = {
        'confirmed': '#10b981',
        'pending': '#f59e0b',
        'cancelled': '#ef4444'
    };
    return colors[status] || '#6b7280';
};

const getStatusBadgeClass = (status) => {
    const classes = {
        'confirmed': 'bg-green-100 text-green-800 px-2 py-1 rounded text-xs',
        'pending': 'bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs',
        'cancelled': 'bg-red-100 text-red-800 px-2 py-1 rounded text-xs'
    };
    return classes[status] || 'bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs';
};

const getStatusLabel = (status) => {
    const labels = {
        'confirmed': 'Confirmée',
        'pending': 'En attente',
        'cancelled': 'Annulée'
    };
    return labels[status] || status;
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

const getDuration = (booking) => {
    if (!booking.start_time || !booking.end_time) return 'N/A';
    const start = new Date(booking.start_time);
    const end = new Date(booking.end_time);
    const duration = (end - start) / (1000 * 60);
    return `${duration} minutes`;
};

const getBookingLabel = () => {
    const labels = {
        'equipment': 'Équipement',
        'class': 'Cours collectif',
        'trainer': 'Coach personnel'
    };
    return labels[bookingForm.value.type] || 'Sélectionner';
};

const updateBookingOptions = () => {
    switch (bookingForm.value.type) {
        case 'equipment':
            bookingOptions.value = mockEquipment;
            break;
        case 'class':
            bookingOptions.value = mockClasses;
            break;
        case 'trainer':
            bookingOptions.value = mockTrainers;
            break;
        default:
            bookingOptions.value = [];
    }
    bookingForm.value.bookable_id = '';
};

const handleDateClick = (info) => {
    bookingForm.value.date = info.dateStr.split('T')[0];
    bookingForm.value.time = info.dateStr.split('T')[1]?.substring(0, 5) || '09:00';
    showBookingModal.value = true;
};

const handleEventClick = (info) => {
    selectedBooking.value = info.event.extendedProps.booking;
    showDetailsModal.value = true;
};

const filterBookings = () => {
    // La réactivité se charge du filtrage
};

const changePeriod = () => {
    const now = new Date();
    switch (selectedPeriod.value) {
        case 'week':
            currentPeriod.value = new Date(now.setDate(now.getDate() - now.getDay()));
            break;
        case 'month':
            currentPeriod.value = new Date(now.getFullYear(), now.getMonth(), 1);
            break;
        case 'next':
            currentPeriod.value = new Date(now.getFullYear(), now.getMonth() + 1, 1);
            break;
    }
};

const previousPeriod = () => {
    currentPeriod.value = new Date(currentPeriod.value.getFullYear(), currentPeriod.value.getMonth() - 1, 1);
};

const nextPeriod = () => {
    currentPeriod.value = new Date(currentPeriod.value.getFullYear(), currentPeriod.value.getMonth() + 1, 1);
};

const viewBooking = (booking) => {
    selectedBooking.value = booking;
    showDetailsModal.value = true;
};

const handleCreateBooking = async () => {
    loading.value = true;
    
    try {
        const startDateTime = new Date(`${bookingForm.value.date}T${bookingForm.value.time}`);
        const endDateTime = new Date(startDateTime.getTime() + parseInt(bookingForm.value.duration) * 60 * 1000);
        
        let bookableType = 'App\\Models\\Equipment';
        if (bookingForm.value.type === 'class') bookableType = 'App\\Models\\GymClass';
        if (bookingForm.value.type === 'trainer') bookableType = 'App\\Models\\Trainer';
        
        const newBooking = await gymStore.createBooking({
            user_id: authStore.user.id,
            bookable_id: parseInt(bookingForm.value.bookable_id),
            bookable_type: bookableType,
            start_time: startDateTime.toISOString(),
            end_time: endDateTime.toISOString(),
            status: 'confirmed',
            notes: bookingForm.value.notes
        });
        
        notificationStore.addNotification({
            title: 'Réservation confirmée',
            message: `Votre réservation a été confirmée avec succès`,
            type: 'booking'
        });
        
        // Planifier un rappel 30 minutes avant
        scheduleReminder(newBooking);
        
        // Réinitialiser le formulaire
        bookingForm.value = {
            type: '',
            bookable_id: '',
            date: '',
            time: '',
            duration: '60',
            notes: ''
        };
        showBookingModal.value = false;
        
    } catch (error) {
        notificationStore.addNotification({
            title: 'Erreur',
            message: error.message,
            type: 'error'
        });
    } finally {
        loading.value = false;
    }
};

const cancelBooking = async (booking) => {
    try {
        booking.status = 'cancelled';
        
        notificationStore.addNotification({
            title: 'Réservation annulée',
            message: 'Votre réservation a été annulée avec succès',
            type: 'warning'
        });
        
        showDetailsModal.value = false;
    } catch (error) {
        notificationStore.addNotification({
            title: 'Erreur',
            message: error.message,
            type: 'error'
        });
    }
};

const modifyBooking = (booking) => {
    // Pré-remplir le formulaire avec les données de la réservation
    const startDateTime = new Date(booking.start_time);
    bookingForm.value = {
        type: booking.bookable_type.toLowerCase().includes('equipment') ? 'equipment' : 
               booking.bookable_type.toLowerCase().includes('class') ? 'class' : 'trainer',
        bookable_id: booking.bookable_id.toString(),
        date: startDateTime.toISOString().split('T')[0],
        time: startDateTime.toTimeString().substring(0, 5),
        duration: ((new Date(booking.end_time) - startDateTime) / (1000 * 60)).toString(),
        notes: booking.notes || ''
    };
    
    updateBookingOptions();
    showDetailsModal.value = false;
    showBookingModal.value = true;
};

const scheduleReminder = (booking) => {
    const reminderTime = new Date(booking.start_time.getTime() - 30 * 60 * 1000);
    const now = new Date();
    
    if (reminderTime > now) {
        const timeout = reminderTime - now;
        setTimeout(() => {
            notificationStore.notifyBookingReminder(booking);
        }, timeout);
    }
};

onMounted(async () => {
    await gymStore.fetchBookings();
    
    // Vérifier si un entraîneur a été présélectionné
    const selectedTrainerData = localStorage.getItem('selectedTrainer');
    if (selectedTrainerData) {
        const trainerData = JSON.parse(selectedTrainerData);
        bookingForm.value.type = 'trainer';
        updateBookingOptions();
        bookingForm.value.bookable_id = trainerData.trainer_id.toString();
        
        notificationStore.addNotification({
            title: 'Coach présélectionné',
            message: `${trainerData.trainer_name} a été présélectionné. Choisissez votre date et heure.`,
            type: 'booking'
        });
        
        // Nettoyer le localStorage
        localStorage.removeItem('selectedTrainer');
        showBookingModal.value = true;
    }
});
</script>
