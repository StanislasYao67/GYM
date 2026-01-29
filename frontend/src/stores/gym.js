import { defineStore } from 'pinia';
import { ref } from 'vue';
import { useAuthStore } from './auth.js';
import axios from 'axios';

const API_BASE_URL = 'http://localhost:8000/api';

export const useGymStore = defineStore('gym', () => {
    // État
    const memberships = ref([]);
    const trainers = ref([]);
    const equipment = ref([]);
    const bookings = ref([]);
    const gymClasses = ref([]);
    const users = ref([]);
    const loading = ref(false);
    const error = ref(null);
    
    // Authentification
    const authStore = useAuthStore();
    const token = ref(authStore.token);

    // Données de démonstration
    const mockData = {
        memberships: [
            {
                id: 1,
                user_id: 1,
                plan: 'Premium',
                type: 'monthly',
                start_date: '2024-01-01',
                end_date: '2024-12-31',
                status: 'active',
                price: 89.90
            },
            {
                id: 2,
                user_id: 2,
                plan: 'Standard',
                type: 'monthly',
                start_date: '2024-06-01',
                end_date: '2024-11-30',
                status: 'active',
                price: 49.90
            }
        ],
        bookings: [
            {
                id: 1,
                user_id: 1,
                bookable_id: 1,
                bookable_type: 'App\\Models\\GymClass',
                start_time: new Date(Date.now() + 2 * 60 * 60 * 1000).toISOString(),
                end_time: new Date(Date.now() + 3 * 60 * 60 * 1000).toISOString(),
                status: 'confirmed'
            },
            {
                id: 2,
                user_id: 1,
                bookable_id: 3,
                bookable_type: 'App\\Models\\Equipment',
                start_time: new Date(Date.now() + 24 * 60 * 60 * 1000).toISOString(),
                end_time: new Date(Date.now() + 25 * 60 * 60 * 1000).toISOString(),
                status: 'confirmed'
            }
        ],
        equipment: [
            {
                id: 1,
                name: 'Tapis de course Pro',
                type: 'Cardio',
                quantity: 5,
                status: 'available',
                last_maintenance: '2024-01-15'
            },
            {
                id: 2,
                name: 'Haltères 10kg',
                type: 'Musculation',
                quantity: 20,
                status: 'available',
                last_maintenance: '2024-01-10'
            },
            {
                id: 3,
                name: 'Banc de presse',
                type: 'Musculation',
                quantity: 3,
                status: 'maintenance',
                last_maintenance: '2024-01-20'
            }
        ],
        users: [
            {
                id: 1,
                name: 'Jean Dupont',
                email: 'jean.dupont@email.com',
                phone: '0612345678',
                membership_type: 'Premium',
                created_at: '2024-01-01'
            },
            {
                id: 2,
                name: 'Marie Martin',
                email: 'marie.martin@email.com',
                phone: '0623456789',
                membership_type: 'Standard',
                created_at: '2024-06-01'
            }
        ]
    };

    // Actions
    const initializeData = (currentUser = null) => {
        const user = currentUser || authStore.user;
        
        if (!user) {
            // Si pas d'utilisateur, vider les données
            memberships.value = [];
            bookings.value = [];
            equipment.value = [];
            users.value = [];
            return;
        }
        
        // Filtrer les données pour l'utilisateur connecté
        memberships.value = mockData.memberships.filter(m => m.user_id === user.id);
        bookings.value = mockData.bookings.filter(b => b.user_id === user.id);
        equipment.value = mockData.equipment; // L'équipement est partagé
        users.value = [user]; // Ne montrer que l'utilisateur connecté
    };

    const fetchMemberships = async () => {
        loading.value = true;
        try {
            // Pour l'instant, utiliser les données mockées
            await new Promise(resolve => setTimeout(resolve, 500));
            memberships.value = mockData.memberships;
        } catch (error) {
            error.value = error.message;
        } finally {
            loading.value = false;
        }
    };

    const fetchTrainers = async () => {
        loading.value = true;
        try {
            await new Promise(resolve => setTimeout(resolve, 500));
            // Les trainers sont déjà chargés dans la page Trainers.vue
        } catch (error) {
            error.value = error.message;
        } finally {
            loading.value = false;
        }
    };

    const fetchEquipment = async () => {
        loading.value = true;
        try {
            await new Promise(resolve => setTimeout(resolve, 500));
            equipment.value = mockData.equipment;
        } catch (error) {
            error.value = error.message;
        } finally {
            loading.value = false;
        }
    };

    const fetchBookings = async () => {
        loading.value = true;
        error.value = null;
        
        try {
            const response = await axios.get(`${API_BASE_URL}/bookings`);
            bookings.value = response.data;
            return bookings.value;
        } catch (err) {
            const errorMessage = err.response?.data?.message || 'Erreur lors de la récupération des réservations';
            error.value = errorMessage;
            throw new Error(errorMessage);
        } finally {
            loading.value = false;
        }
    };

    const fetchUsers = async () => {
        loading.value = true;
        try {
            // Pour l'instant, utiliser les données mockées
            await new Promise(resolve => setTimeout(resolve, 500));
            users.value = mockData.users;
        } catch (error) {
            error.value = error.message;
        } finally {
            loading.value = false;
        }
    };

    // Actions CRUD
    const createUser = async (userData) => {
        try {
            // Simuler l'appel API
            await new Promise(resolve => setTimeout(resolve, 1000));
            const newUser = {
                id: users.value.length + 1,
                ...userData,
                created_at: new Date().toISOString()
            };
            users.value.push(newUser);
            return newUser;
        } catch (error) {
            throw new Error('Erreur lors de la création de l\'utilisateur');
        }
    };

    const createEquipment = async (equipmentData) => {
        try {
            await new Promise(resolve => setTimeout(resolve, 1000));
            const newEquipment = {
                id: equipment.value.length + 1,
                ...equipmentData,
                last_maintenance: new Date().toISOString().split('T')[0]
            };
            equipment.value.push(newEquipment);
            return newEquipment;
        } catch (error) {
            throw new Error('Erreur lors de la création de l\'équipement');
        }
    };

    const createMembership = async (membershipData) => {
        try {
            // Simuler l'appel API
            await new Promise(resolve => setTimeout(resolve, 1000));
            const newMembership = {
                id: memberships.value.length + 1,
                ...membershipData,
                status: 'active'
            };
            memberships.value.push(newMembership);
            return newMembership;
        } catch (error) {
            throw new Error('Erreur lors de la création de l\'adhésion');
        }
    };

    const createBooking = async (bookingData) => {
        loading.value = true;
        error.value = null;
        
        try {
            const response = await axios.post(`${API_BASE_URL}/bookings`, bookingData);
            const newBooking = response.data;
            bookings.value.push(newBooking);
            return newBooking;
        } catch (err) {
            const errorMessage = err.response?.data?.message || 'Erreur lors de la création de la réservation';
            error.value = errorMessage;
            throw new Error(errorMessage);
        } finally {
            loading.value = false;
        }
    };

    // Getters
    const getUpcomingBookings = () => {
        const user = authStore.user;
        if (!user) return [];
        
        return bookings.value
            .filter(booking => 
                booking.user_id === user.id && 
                new Date(booking.start_time) > new Date()
            )
            .sort((a, b) => new Date(a.start_time) - new Date(b.start_time));
    };

    const getUserMemberships = (userId) => {
        return memberships.value.filter(membership => membership.user_id === userId);
    };

    const getStats = () => {
        const user = authStore.user;
        if (!user) {
            return {
                membershipPlan: 'Aucun',
                membershipDaysLeft: 0,
                weeklyBookings: 0,
                upcomingBookings: 0,
                favoriteTrainers: 0,
                monthlyProgress: 0,
                visitsThisMonth: 0
            };
        }
        
        const userMemberships = memberships.value.filter(m => m.user_id === user.id && m.status === 'active');
        const userBookings = bookings.value.filter(b => b.user_id === user.id);
        const upcomingBookings = userBookings.filter(booking => 
            new Date(booking.start_time) > new Date()
        );
        
        // Calculer les jours restants pour l'abonnement
        let membershipDaysLeft = 0;
        let membershipPlan = 'Aucun';
        
        if (userMemberships.length > 0) {
            const activeMembership = userMemberships[0];
            membershipPlan = activeMembership.plan;
            const endDate = new Date(activeMembership.end_date);
            const today = new Date();
            membershipDaysLeft = Math.ceil((endDate - today) / (1000 * 60 * 60 * 24));
        }
        
        // Calculer les réservations de la semaine
        const weekStart = new Date();
        weekStart.setDate(weekStart.getDate() - weekStart.getDay());
        weekStart.setHours(0, 0, 0, 0);
        
        const weekEnd = new Date(weekStart);
        weekEnd.setDate(weekEnd.getDate() + 7);
        
        const weeklyBookings = userBookings.filter(booking => {
            const bookingDate = new Date(booking.start_time);
            return bookingDate >= weekStart && bookingDate < weekEnd;
        }).length;
        
        return {
            membershipPlan: membershipPlan,
            membershipDaysLeft: Math.max(0, membershipDaysLeft),
            weeklyBookings: weeklyBookings,
            upcomingBookings: upcomingBookings.length,
            favoriteTrainers: 3, // Simulé - pourrait être calculé
            monthlyProgress: Math.min(100, userBookings.length * 20), // Simulé
            visitsThisMonth: userBookings.length
        };
    };

    // Initialisation avec données par défaut
    const initializeWithDefaults = () => {
        if (!authStore.user) return;
        
        const userId = authStore.user.id;
        
        // Ajouter un abonnement par défaut si aucun n'existe
        if (!memberships.value.some(m => m.user_id === userId)) {
            memberships.value.push({
                id: Date.now(),
                user_id: userId,
                plan: 'Premium',
                type: 'monthly',
                start_date: new Date().toISOString().split('T')[0],
                end_date: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
                status: 'active',
                price: 59.99
            });
        }
        
        // Ajouter quelques réservations par défaut
        if (!bookings.value.some(b => b.user_id === userId)) {
            const tomorrow = new Date(Date.now() + 24 * 60 * 60 * 1000);
            bookings.value.push({
                id: Date.now(),
                user_id: userId,
                bookable_id: 1,
                bookable_type: 'App\\Models\\GymClass',
                start_time: tomorrow.toISOString(),
                end_time: new Date(tomorrow.getTime() + 60 * 60 * 1000).toISOString(),
                status: 'confirmed',
                notes: 'Cours de yoga'
            });
        }
    };

    return {
        // État
        memberships,
        trainers,
        equipment,
        bookings,
        gymClasses,
        users,
        loading,
        error,
        
        // Actions
        initializeData,
        fetchMemberships,
        fetchTrainers,
        fetchEquipment,
        fetchBookings,
        fetchUsers,
        createUser,
        createEquipment,
        createMembership,
        createBooking,
        
        // Getters
        getUpcomingBookings,
        getUserMemberships,
        getStats,
        initializeWithDefaults
    };
});
