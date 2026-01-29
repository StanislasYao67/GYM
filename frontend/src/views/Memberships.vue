<template>
    <div class="memberships p-6">
        <h1 class="text-3xl font-bold mb-8">Plans d'Adhésion</h1>
        
        <!-- Plans d'adhésion disponibles -->
        <div class="mb-12">
            <h2 class="text-2xl font-semibold mb-6 text-center">Choisissez votre plan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Plan Standard -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="bg-gray-600 text-white p-6 text-center">
                        <h3 class="text-2xl font-bold">Standard</h3>
                        <p class="text-3xl font-bold mt-2">29,99€<span class="text-lg font-normal">/mois</span></p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                Accès aux équipements de base
                            </li>
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                2 réservations/semaine
                            </li>
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                Application mobile
                            </li>
                            <li class="flex items-center text-gray-400">
                                <span class="text-gray-400 mr-2">✗</span>
                                Cours collectifs
                            </li>
                            <li class="flex items-center text-gray-400">
                                <span class="text-gray-400 mr-2">✗</span>
                                Coach personnel
                            </li>
                        </ul>
                        <button 
                            @click="selectPlan('Standard', 29.99, 'monthly')"
                            class="w-full bg-gray-600 text-white py-3 rounded-lg hover:bg-gray-700 transition-colors"
                        >
                            Choisir Standard
                        </button>
                    </div>
                </div>

                <!-- Plan Premium -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow border-2 border-blue-500 relative">
                    <div class="absolute top-0 right-0 bg-blue-500 text-white px-3 py-1 text-sm font-semibold">
                        POPULAIRE
                    </div>
                    <div class="bg-blue-600 text-white p-6 text-center">
                        <h3 class="text-2xl font-bold">Premium</h3>
                        <p class="text-3xl font-bold mt-2">59,99€<span class="text-lg font-normal">/mois</span></p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                Accès à tous les équipements
                            </li>
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                Réservations illimitées
                            </li>
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                Cours collectifs inclus
                            </li>
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                Application mobile + web
                            </li>
                            <li class="flex items-center text-gray-400">
                                <span class="text-gray-400 mr-2">✗</span>
                                Coach personnel dédié
                            </li>
                        </ul>
                        <button 
                            @click="selectPlan('Premium', 59.99, 'monthly')"
                            class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors"
                        >
                            Choisir Premium
                        </button>
                    </div>
                </div>

                <!-- Plan VIP -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="bg-yellow-600 text-white p-6 text-center">
                        <h3 class="text-2xl font-bold">VIP</h3>
                        <p class="text-3xl font-bold mt-2">99,99€<span class="text-lg font-normal">/mois</span></p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                Accès prioritaire à tout
                            </li>
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                Réservations illimitées
                            </li>
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                Cours collectifs + privés
                            </li>
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                Coach personnel dédié
                            </li>
                            <li class="flex items-center">
                                <span class="text-green-500 mr-2">✓</span>
                                Programme nutritionnel
                            </li>
                        </ul>
                        <button 
                            @click="selectPlan('VIP', 99.99, 'monthly')"
                            class="w-full bg-yellow-600 text-white py-3 rounded-lg hover:bg-yellow-700 transition-colors"
                        >
                            Choisir VIP
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mes adhésions actuelles -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Mes Adhésions Actuelles</h2>
            
            <div v-if="userMemberships.length === 0" class="text-center py-8 text-gray-500">
                Vous n'avez pas encore d'adhésion active. Choisissez un plan ci-dessus.
            </div>
            
            <div v-else class="space-y-4">
                <div v-for="membership in userMemberships" :key="membership.id" 
                     class="border rounded-lg p-4 hover:bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-lg">{{ membership.plan }}</h3>
                            <p class="text-gray-600">Type: {{ membership.type === 'monthly' ? 'Mensuel' : 'Annuel' }}</p>
                            <p class="text-gray-600">Du {{ formatDate(membership.start_date) }} au {{ formatDate(membership.end_date) }}</p>
                            <p class="text-2xl font-bold text-blue-600 mt-2">{{ membership.price }}€</p>
                        </div>
                        <div class="text-right">
                            <span :class="getStatusClass(membership.status)">
                                {{ membership.status === 'active' ? 'Actif' : membership.status === 'expired' ? 'Expiré' : 'En attente' }}
                            </span>
                            <div class="mt-2 space-y-2">
                                <button 
                                    v-if="membership.status === 'active'"
                                    @click="renewMembership(membership)"
                                    class="block w-full px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 text-sm"
                                >
                                    Renouveler
                                </button>
                                <button 
                                    @click="upgradeMembership(membership)"
                                    class="block w-full px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm"
                                >
                                    Mettre à niveau
                                </button>
                                <button 
                                    @click="cancelMembership(membership)"
                                    class="block w-full px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm"
                                >
                                    Annuler
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Barre de progression -->
                    <div class="mt-4" v-if="membership.status === 'active'">
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>Jours restants</span>
                            <span>{{ getDaysLeft(membership.end_date) }} jours</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div 
                                class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                                :style="{ width: getProgressPercentage(membership.end_date) + '%' }"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historique des adhésions -->
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <h2 class="text-xl font-semibold mb-4">Historique des Adhésions</h2>
            
            <div v-if="membershipHistory.length === 0" class="text-center py-8 text-gray-500">
                Aucun historique d'adhésion
            </div>
            
            <div v-else class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Plan</th>
                            <th class="px-4 py-2 text-left">Durée</th>
                            <th class="px-4 py-2 text-left">Prix</th>
                            <th class="px-4 py-2 text-left">Statut</th>
                            <th class="px-4 py-2 text-left">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="membership in membershipHistory" :key="membership.id" class="border-b">
                            <td class="px-4 py-2 font-medium">{{ membership.plan }}</td>
                            <td class="px-4 py-2">{{ membership.type === 'monthly' ? 'Mensuel' : 'Annuel' }}</td>
                            <td class="px-4 py-2">{{ membership.price }}€</td>
                            <td class="px-4 py-2">
                                <span :class="getStatusClass(membership.status)">
                                    {{ membership.status }}
                                </span>
                            </td>
                            <td class="px-4 py-2">{{ formatDate(membership.created_at) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal de confirmation -->
        <ModalForm
            :show="showConfirmationModal"
            :title="confirmationModal.title"
            submitText="Confirmer"
            :loading="loading"
            @close="showConfirmationModal = false"
            @submit="confirmAction"
        >
            <div class="text-center py-4">
                <p class="text-lg">{{ confirmationModal.message }}</p>
                <p v-if="confirmationModal.details" class="text-gray-600 mt-2">{{ confirmationModal.details }}</p>
            </div>
        </ModalForm>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import ModalForm from '../components/ModalForm.vue';
import { useGymStore } from '../stores/gym.js';
import { useNotificationStore } from '../stores/notifications.js';
import { useAuthStore } from '../stores/auth.js';

const gymStore = useGymStore();
const notificationStore = useNotificationStore();
const authStore = useAuthStore();

const loading = ref(false);
const showConfirmationModal = ref(false);
const confirmationModal = ref({
    title: '',
    message: '',
    details: '',
    action: null,
    data: null
});

// Données calculées pour l'utilisateur connecté
const userMemberships = computed(() => {
    if (!authStore.user) return [];
    return gymStore.memberships.filter(m => m.user_id === authStore.user.id);
});

const membershipHistory = computed(() => {
    if (!authStore.user) return [];
    return gymStore.memberships.filter(m => 
        m.user_id === authStore.user.id && 
        ['expired', 'cancelled'].includes(m.status)
    );
});

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('fr-FR');
};

const getStatusClass = (status) => {
    const classes = {
        'active': 'bg-green-100 text-green-800 px-2 py-1 rounded text-sm',
        'expired': 'bg-red-100 text-red-800 px-2 py-1 rounded text-sm',
        'pending': 'bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm',
        'cancelled': 'bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm'
    };
    return classes[status] || 'bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm';
};

const getDaysLeft = (endDate) => {
    if (!endDate) return 0;
    const end = new Date(endDate);
    const today = new Date();
    const diffTime = end - today;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return Math.max(0, diffDays);
};

const getProgressPercentage = (endDate) => {
    if (!endDate) return 0;
    const end = new Date(endDate);
    const start = new Date(endDate);
    start.setMonth(start.getMonth() - 1); // Supposons 1 mois de durée
    
    const today = new Date();
    const total = end - start;
    const elapsed = today - start;
    
    return Math.max(0, Math.min(100, (elapsed / total) * 100));
};

// Actions pour les plans
const selectPlan = (plan, price, type) => {
    confirmationModal.value = {
        title: `Souscrire au plan ${plan}`,
        message: `Êtes-vous sûr de vouloir souscrire au plan ${plan} pour ${price}€/${type === 'monthly' ? 'mois' : 'an'} ?`,
        details: 'Votre adhésion débutera aujourd\'hui et sera automatiquement renouvelée.',
        action: 'subscribe',
        data: { plan, price, type }
    };
    showConfirmationModal.value = true;
};

const renewMembership = (membership) => {
    confirmationModal.value = {
        title: 'Renouveler l\'adhésion',
        message: `Renouveler votre adhésion ${membership.plan} ?`,
        details: `Prix: ${membership.price}€ pour la prochaine période.`,
        action: 'renew',
        data: membership
    };
    showConfirmationModal.value = true;
};

const upgradeMembership = (membership) => {
    const plans = ['Standard', 'Premium', 'VIP'];
    const currentIndex = plans.indexOf(membership.plan);
    const nextPlan = plans[currentIndex + 1];
    
    if (!nextPlan) {
        notificationStore.addNotification({
            title: 'Information',
            message: 'Vous avez déjà le plan le plus élevé',
            type: 'booking'
        });
        return;
    }
    
    const prices = { 'Premium': 59.99, 'VIP': 99.99 };
    
    confirmationModal.value = {
        title: 'Mettre à niveau l\'adhésion',
        message: `Passer au plan ${nextPlan} ?`,
        details: `Nouveau prix: ${prices[nextPlan]}€/mois. La différence sera calculée au prorata.`,
        action: 'upgrade',
        data: { ...membership, newPlan: nextPlan, newPrice: prices[nextPlan] }
    };
    showConfirmationModal.value = true;
};

const cancelMembership = (membership) => {
    confirmationModal.value = {
        title: 'Annuler l\'adhésion',
        message: `Annuler votre adhésion ${membership.plan} ?`,
        details: 'Vous continuerez à bénéficier des avantages jusqu\'à la fin de la période en cours.',
        action: 'cancel',
        data: membership
    };
    showConfirmationModal.value = true;
};

const confirmAction = async () => {
    loading.value = true;
    
    try {
        const { action, data } = confirmationModal.value;
        
        switch (action) {
            case 'subscribe':
                await handleSubscribe(data);
                break;
            case 'renew':
                await handleRenew(data);
                break;
            case 'upgrade':
                await handleUpgrade(data);
                break;
            case 'cancel':
                await handleCancel(data);
                break;
        }
        
        showConfirmationModal.value = false;
        
        // Rafraîchir les données
        await gymStore.fetchMemberships();
        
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

const handleSubscribe = async (data) => {
    if (!authStore.user) throw new Error('Utilisateur non connecté');
    
    const newMembership = await gymStore.createMembership({
        user_id: authStore.user.id,
        plan: data.plan,
        type: data.type,
        start_date: new Date().toISOString().split('T')[0],
        end_date: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
        price: data.price,
        status: 'active'
    });
    
    notificationStore.addNotification({
        title: 'Succès',
        message: `Félicitations ! Votre adhésion ${data.plan} est maintenant active.`,
        type: 'booking'
    });
};

const handleRenew = async (membership) => {
    const renewedMembership = await gymStore.createMembership({
        user_id: membership.user_id,
        plan: membership.plan,
        type: membership.type,
        start_date: membership.end_date,
        end_date: new Date(new Date(membership.end_date).getTime() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
        price: membership.price,
        status: 'active'
    });
    
    notificationStore.addNotification({
        title: 'Succès',
        message: `Votre adhésion ${membership.plan} a été renouvelée avec succès.`,
        type: 'booking'
    });
};

const handleUpgrade = async (data) => {
    const upgradedMembership = await gymStore.createMembership({
        user_id: data.user_id,
        plan: data.newPlan,
        type: data.type,
        start_date: new Date().toISOString().split('T')[0],
        end_date: data.end_date,
        price: data.newPrice,
        status: 'active'
    });
    
    // Marquer l'ancienne adhésion comme remplacée
    data.status = 'replaced';
    
    notificationStore.addNotification({
        title: 'Succès',
        message: `Votre adhésion a été mise à niveau vers le plan ${data.newPlan} !`,
        type: 'booking'
    });
};

const handleCancel = async (membership) => {
    membership.status = 'cancelled';
    
    notificationStore.addNotification({
        title: 'Adhésion annulée',
        message: `Votre adhésion ${membership.plan} a été annulée. Vous pouvez continuer à utiliser les services jusqu'au ${formatDate(membership.end_date)}.`,
        type: 'warning'
    });
};

onMounted(async () => {
    await gymStore.fetchMemberships();
});
</script>
