<template>
    <div class="trainers p-6">
        <h1 class="text-3xl font-bold mb-8">Coachs Professionnels</h1>
        
        <!-- Filtres et recherche -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                    <input 
                        v-model="searchQuery" 
                        type="text" 
                        placeholder="Nom, spécialité..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Spécialité</label>
                    <select 
                        v-model="selectedSpecialty"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Toutes les spécialités</option>
                        <option value="Musculation">Musculation</option>
                        <option value="Cardio">Cardio</option>
                        <option value="Yoga">Yoga</option>
                        <option value="CrossFit">CrossFit</option>
                        <option value="Nutrition">Nutrition</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Disponibilité</label>
                    <select 
                        v-model="availability"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Indifférent</option>
                        <option value="available">Disponible</option>
                        <option value="busy">Occupé</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-sm text-blue-600 font-medium">Total Coachs</p>
                <p class="text-2xl font-bold text-blue-900">{{ filteredTrainers.length }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <p class="text-sm text-green-600 font-medium">Disponibles</p>
                <p class="text-2xl font-bold text-green-900">{{ availableTrainers }}</p>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg">
                <p class="text-sm text-purple-600 font-medium">Note moyenne</p>
                <p class="text-2xl font-bold text-purple-900">{{ averageRating }}/5</p>
            </div>
            <div class="bg-orange-50 p-4 rounded-lg">
                <p class="text-sm text-orange-600 font-medium">Mes favoris</p>
                <p class="text-2xl font-bold text-orange-900">{{ favoriteTrainers }}</p>
            </div>
        </div>

        <!-- Liste des coachs -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="trainer in filteredTrainers" :key="trainer.id" class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <!-- Header du profil -->
                <div class="relative">
                    <img 
                        :src="trainer.photo || `https://picsum.photos/seed/${trainer.name}/400/200.jpg`" 
                        :alt="trainer.name"
                        class="w-full h-48 object-cover"
                    >
                    <div class="absolute top-4 right-4">
                        <button 
                            @click="toggleFavorite(trainer)"
                            :class="[
                                'p-2 rounded-full transition-colors',
                                trainer.isFavorite ? 'bg-red-500 text-white' : 'bg-white text-gray-600 hover:bg-red-50'
                            ]"
                        >
                            ❤️
                        </button>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <span :class="[
                            'px-3 py-1 rounded-full text-xs font-semibold',
                            trainer.available ? 'bg-green-500 text-white' : 'bg-yellow-500 text-white'
                        ]">
                            {{ trainer.available ? 'Disponible' : 'Occupé' }}
                        </span>
                    </div>
                </div>

                <!-- Contenu du profil -->
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-16 h-16 bg-gray-300 rounded-full mr-4 overflow-hidden">
                            <img 
                                :src="trainer.avatar || `https://picsum.photos/seed/${trainer.name}/100/100.jpg`" 
                                :alt="trainer.name"
                                class="w-full h-full object-cover"
                            >
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-lg">{{ trainer.name }}</h3>
                            <p class="text-gray-600">{{ trainer.specialization }}</p>
                            <div class="flex items-center mt-1">
                                <span class="text-yellow-500">⭐</span>
                                <span class="text-sm text-gray-700 ml-1">{{ trainer.rating }}/5 ({{ trainer.reviews }} avis)</span>
                            </div>
                        </div>
                    </div>

                    <p class="text-gray-700 mb-4 line-clamp-2">{{ trainer.bio }}</p>

                    <!-- Spécialisations -->
                    <div class="mb-4">
                        <div class="flex flex-wrap gap-2">
                            <span v-for="spec in trainer.specializations" :key="spec" 
                                  class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                                {{ spec }}
                            </span>
                        </div>
                    </div>

                    <!-- Informations supplémentaires -->
                    <div class="space-y-2 mb-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Expérience:</span>
                            <span class="font-medium">{{ trainer.experience }} ans</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tarif/h:</span>
                            <span class="font-medium">{{ trainer.hourly_rate }}€</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Langues:</span>
                            <span class="font-medium">{{ trainer.languages.join(', ') }}</span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex space-x-2">
                        <button 
                            @click="viewProfile(trainer)"
                            class="flex-1 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
                        >
                            Voir Profil
                        </button>
                        <button 
                            @click="contactTrainer(trainer)"
                            :disabled="!trainer.available"
                            :class="[
                                'flex-1 px-4 py-2 rounded-lg transition-colors',
                                trainer.available 
                                    ? 'bg-green-500 text-white hover:bg-green-600' 
                                    : 'bg-gray-300 text-gray-500 cursor-not-allowed'
                            ]"
                        >
                            Contacter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de profil détaillé -->
        <div v-if="selectedTrainer" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="relative">
                    <img 
                        :src="selectedTrainer.photo || `https://picsum.photos/seed/${selectedTrainer.name}/800/300.jpg`" 
                        :alt="selectedTrainer.name"
                        class="w-full h-64 object-cover"
                    >
                    <button 
                        @click="selectedTrainer = null"
                        class="absolute top-4 right-4 bg-white rounded-full p-2 hover:bg-gray-100"
                    >
                        ✕
                    </button>
                </div>

                <div class="p-8">
                    <div class="flex items-start space-x-6 mb-6">
                        <div class="w-24 h-24 bg-gray-300 rounded-full overflow-hidden">
                            <img 
                                :src="selectedTrainer.avatar || `https://picsum.photos/seed/${selectedTrainer.name}/150/150.jpg`" 
                                :alt="selectedTrainer.name"
                                class="w-full h-full object-cover"
                            >
                        </div>
                        <div class="flex-1">
                            <h2 class="text-2xl font-bold mb-2">{{ selectedTrainer.name }}</h2>
                            <p class="text-gray-600 mb-2">{{ selectedTrainer.specialization }}</p>
                            <div class="flex items-center space-x-4">
                                <span class="text-yellow-500">⭐ {{ selectedTrainer.rating }}/5</span>
                                <span>{{ selectedTrainer.reviews }} avis</span>
                                <span>{{ selectedTrainer.experience }} ans d'expérience</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h3 class="font-bold text-lg mb-4">À propos</h3>
                            <p class="text-gray-700 mb-6">{{ selectedTrainer.bio }}</p>

                            <h3 class="font-bold text-lg mb-4">Spécialisations</h3>
                            <div class="flex flex-wrap gap-2 mb-6">
                                <span v-for="spec in selectedTrainer.specializations" :key="spec" 
                                      class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full">
                                    {{ spec }}
                                </span>
                            </div>

                            <h3 class="font-bold text-lg mb-4">Certifications</h3>
                            <ul class="space-y-2">
                                <li v-for="cert in selectedTrainer.certifications" :key="cert" 
                                    class="flex items-center text-gray-700">
                                    <span class="text-green-500 mr-2">✓</span>
                                    {{ cert }}
                                </li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="font-bold text-lg mb-4">Disponibilités</h3>
                            <div class="grid grid-cols-7 gap-2 mb-6">
                                <div v-for="day in selectedTrainer.availability_schedule" :key="day.day" 
                                     class="text-center">
                                    <p class="text-xs font-medium text-gray-600 mb-1">{{ day.day }}</p>
                                    <div :class="[
                                        'p-2 rounded text-xs',
                                        day.available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                                    ]">
                                        {{ day.available ? 'Dispo' : 'Complet' }}
                                    </div>
                                </div>
                            </div>

                            <h3 class="font-bold text-lg mb-4">Tarifs</h3>
                            <div class="space-y-2 mb-6">
                                <div class="flex justify-between p-3 bg-gray-50 rounded">
                                    <span>Session individuelle</span>
                                    <span class="font-bold">{{ selectedTrainer.hourly_rate }}€/h</span>
                                </div>
                                <div class="flex justify-between p-3 bg-gray-50 rounded">
                                    <span>Pack 5 sessions</span>
                                    <span class="font-bold">{{ selectedTrainer.hourly_rate * 5 * 0.9 }}€</span>
                                </div>
                                <div class="flex justify-between p-3 bg-gray-50 rounded">
                                    <span>Pack 10 sessions</span>
                                    <span class="font-bold">{{ selectedTrainer.hourly_rate * 10 * 0.8 }}€</span>
                                </div>
                            </div>

                            <button 
                                @click="bookTrainer(selectedTrainer)"
                                :disabled="!selectedTrainer.available"
                                :class="[
                                    'w-full py-3 rounded-lg font-semibold transition-colors',
                                    selectedTrainer.available 
                                        ? 'bg-green-500 text-white hover:bg-green-600' 
                                        : 'bg-gray-300 text-gray-500 cursor-not-allowed'
                                ]"
                            >
                                {{ selectedTrainer.available ? 'Réserver une session' : 'Indisponible' }}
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
import { useNotificationStore } from '../stores/notifications.js';

export default {
    name: 'Trainers',
    setup() {
        const notificationStore = useNotificationStore();
        const trainers = ref([]);
        const selectedTrainer = ref(null);
        const searchQuery = ref('');
        const selectedSpecialty = ref('');
        const availability = ref('');

        // Données simulées de coachs
        const mockTrainers = [
            {
                id: 1,
                name: 'Sarah Martin',
                specialization: 'Musculation & Fitness',
                bio: 'Coach professionnelle depuis 8 ans, spécialisée en musculation et préparation physique. Je vous aide à atteindre vos objectifs de manière sûre et efficace.',
                experience: 8,
                rating: 4.8,
                reviews: 127,
                hourly_rate: 60,
                available: true,
                isFavorite: false,
                languages: ['Français', 'Anglais'],
                specializations: ['Musculation', 'Fitness', 'Nutrition'],
                certifications: ['Certification IFBB', 'BPJEPS AGFF', 'Nutrition sportive'],
                availability_schedule: [
                    { day: 'Lun', available: true },
                    { day: 'Mar', available: true },
                    { day: 'Mer', available: false },
                    { day: 'Jeu', available: true },
                    { day: 'Ven', available: true },
                    { day: 'Sam', available: false },
                    { day: 'Dim', available: false }
                ]
            },
            {
                id: 2,
                name: 'Thomas Dubois',
                specialization: 'CrossFit & HIIT',
                bio: 'Passionné de CrossFit depuis 10 ans, je vous motive à dépasser vos limites avec des entraînements intenses et variés.',
                experience: 6,
                rating: 4.9,
                reviews: 89,
                hourly_rate: 55,
                available: true,
                isFavorite: true,
                languages: ['Français'],
                specializations: ['CrossFit', 'HIIT', 'Cardio'],
                certifications: ['CrossFit Level 2', 'Premiers secours'],
                availability_schedule: [
                    { day: 'Lun', available: true },
                    { day: 'Mar', available: false },
                    { day: 'Mer', available: true },
                    { day: 'Jeu', available: false },
                    { day: 'Ven', available: true },
                    { day: 'Sam', available: true },
                    { day: 'Dim', available: false }
                ]
            },
            {
                id: 3,
                name: 'Emma Lefebvre',
                specialization: 'Yoga & Pilates',
                bio: 'Professeure de yoga certifiée, je vous propose des séances pour améliorer votre flexibilité, force intérieure et bien-être.',
                experience: 5,
                rating: 4.7,
                reviews: 156,
                hourly_rate: 50,
                available: false,
                isFavorite: false,
                languages: ['Français', 'Espagnol'],
                specializations: ['Yoga', 'Pilates', 'Méditation'],
                certifications: ['RYT 500', 'Pilates Mat', 'Yoga thérapeutique'],
                availability_schedule: [
                    { day: 'Lun', available: false },
                    { day: 'Mar', available: true },
                    { day: 'Mer', available: true },
                    { day: 'Jeu', available: true },
                    { day: 'Ven', available: false },
                    { day: 'Sam', available: true },
                    { day: 'Dim', available: true }
                ]
            },
            {
                id: 4,
                name: 'Lucas Bernard',
                specialization: 'Préparation Physique',
                bio: 'Ancien athlète de haut niveau, je spécialise dans la préparation physique et le suivi personnalisé pour les sportifs.',
                experience: 12,
                rating: 4.9,
                reviews: 203,
                hourly_rate: 75,
                available: true,
                isFavorite: false,
                languages: ['Français', 'Anglais', 'Italien'],
                specializations: ['Préparation physique', 'Réathlétisation', 'Sport de compétition'],
                certifications: ['DEJEPS', 'Master STAPS', 'Réathlétisation'],
                availability_schedule: [
                    { day: 'Lun', available: true },
                    { day: 'Mar', available: true },
                    { day: 'Mer', available: true },
                    { day: 'Jeu', available: true },
                    { day: 'Ven', available: false },
                    { day: 'Sam', available: false },
                    { day: 'Dim', available: false }
                ]
            },
            {
                id: 5,
                name: 'Chloé Petit',
                specialization: 'Nutrition & Bien-être',
                bio: 'Diététicienne-nutritionniste et coach sportif, j\'accompagne vos projets de transformation physique avec une approche globale.',
                experience: 7,
                rating: 4.6,
                reviews: 94,
                hourly_rate: 65,
                available: true,
                isFavorite: true,
                languages: ['Français'],
                specializations: ['Nutrition', 'Perte de poids', 'Bien-être'],
                certifications: ['Diététicienne', 'Coach nutrition', 'Micronutrition'],
                availability_schedule: [
                    { day: 'Lun', available: true },
                    { day: 'Mar', available: true },
                    { day: 'Mer', available: false },
                    { day: 'Jeu', available: true },
                    { day: 'Ven', available: true },
                    { day: 'Sam', available: false },
                    { day: 'Dim', available: false }
                ]
            },
            {
                id: 6,
                name: 'Maxime Girard',
                specialization: 'Boxe & Combat',
                bio: 'Champion de boxe amateur, je vous enseigne les techniques de combat pour vous défouler et améliorer votre condition physique.',
                experience: 9,
                rating: 4.8,
                reviews: 67,
                hourly_rate: 55,
                available: false,
                isFavorite: false,
                languages: ['Français', 'Anglais'],
                specializations: ['Boxe', 'MMA', 'Self-défense'],
                certifications: ['Moniteur fédéral', 'Arbitre boxe', 'Préparateur physique'],
                availability_schedule: [
                    { day: 'Lun', available: false },
                    { day: 'Mar', available: false },
                    { day: 'Mer', available: true },
                    { day: 'Jeu', available: true },
                    { day: 'Ven', available: true },
                    { day: 'Sam', available: true },
                    { day: 'Dim', available: true }
                ]
            }
        ];

        // Computed properties
        const filteredTrainers = computed(() => {
            return trainers.value.filter(trainer => {
                const matchesSearch = !searchQuery.value || 
                    trainer.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                    trainer.specialization.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                    trainer.specializations.some(spec => spec.toLowerCase().includes(searchQuery.value.toLowerCase()));
                
                const matchesSpecialty = !selectedSpecialty.value || 
                    trainer.specializations.includes(selectedSpecialty.value);
                
                const matchesAvailability = !availability.value || 
                    (availability.value === 'available' && trainer.available) ||
                    (availability.value === 'busy' && !trainer.available);
                
                return matchesSearch && matchesSpecialty && matchesAvailability;
            });
        });

        const availableTrainers = computed(() => {
            return filteredTrainers.value.filter(t => t.available).length;
        });

        const averageRating = computed(() => {
            if (filteredTrainers.value.length === 0) return 0;
            const sum = filteredTrainers.value.reduce((acc, trainer) => acc + trainer.rating, 0);
            return (sum / filteredTrainers.value.length).toFixed(1);
        });

        const favoriteTrainers = computed(() => {
            return filteredTrainers.value.filter(t => t.isFavorite).length;
        });

        // Méthodes
        const fetchTrainers = async () => {
            try {
                // Simuler un appel API
                await new Promise(resolve => setTimeout(resolve, 500));
                trainers.value = mockTrainers;
            } catch (error) {
                console.error('Error fetching trainers:', error);
                notificationStore.addNotification({
                    title: 'Erreur',
                    message: 'Impossible de charger la liste des coachs',
                    type: 'error'
                });
            }
        };

        const toggleFavorite = (trainer) => {
            trainer.isFavorite = !trainer.isFavorite;
            const message = trainer.isFavorite ? 
                `${trainer.name} ajouté aux favoris` : 
                `${trainer.name} retiré des favoris`;
            
            notificationStore.addNotification({
                title: 'Favoris',
                message: message,
                type: 'booking'
            });
        };

        const viewProfile = (trainer) => {
            selectedTrainer.value = trainer;
        };

        const contactTrainer = (trainer) => {
            if (!trainer.available) return;
            
            notificationStore.addNotification({
                title: 'Contact envoyé',
                message: `Votre message a été envoyé à ${trainer.name}`,
                type: 'booking'
            });
        };

        const bookTrainer = (trainer) => {
            if (!trainer.available) return;
            
            // Créer une réservation directe avec le coach
            const bookingData = {
                trainer_id: trainer.id,
                trainer_name: trainer.name,
                hourly_rate: trainer.hourly_rate
            };
            
            notificationStore.addNotification({
                title: 'Réservation de coach',
                message: `Redirection vers le calendrier pour réserver une session avec ${trainer.name}`,
                type: 'booking'
            });
            
            // Rediriger vers le calendrier avec pré-sélection du coach
            setTimeout(() => {
                // Stocker les informations du coach pour le calendrier
                localStorage.setItem('selectedTrainer', JSON.stringify(bookingData));
                window.location.href = '/calendar';
            }, 1500);
        };

        onMounted(() => {
            fetchTrainers();
        });

        return {
            trainers,
            selectedTrainer,
            searchQuery,
            selectedSpecialty,
            availability,
            filteredTrainers,
            availableTrainers,
            averageRating,
            favoriteTrainers,
            toggleFavorite,
            viewProfile,
            contactTrainer,
            bookTrainer
        };
    }
};
</script>
