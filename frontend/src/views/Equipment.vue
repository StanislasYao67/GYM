<template>
    <div class="equipment p-6">
        <h1 class="text-3xl font-bold mb-8">Gestion des Équipements</h1>
        
        <!-- Bouton d'ajout -->
        <div class="mb-6">
            <button 
                @click="showEquipmentForm = true"
                class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
            >
                + Ajouter un équipement
            </button>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-sm text-blue-600 font-medium">Total Équipements</p>
                <p class="text-2xl font-bold text-blue-900">{{ equipmentList.length }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <p class="text-sm text-green-600 font-medium">Disponibles</p>
                <p class="text-2xl font-bold text-green-900">{{ availableCount }}</p>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg">
                <p class="text-sm text-yellow-600 font-medium">En maintenance</p>
                <p class="text-2xl font-bold text-yellow-900">{{ maintenanceCount }}</p>
            </div>
            <div class="bg-red-50 p-4 rounded-lg">
                <p class="text-sm text-red-600 font-medium">Hors service</p>
                <p class="text-2xl font-bold text-red-900">{{ outOfOrderCount }}</p>
            </div>
        </div>

        <!-- Liste des équipements -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left">ID</th>
                            <th class="px-4 py-3 text-left">Nom</th>
                            <th class="px-4 py-3 text-left">Type</th>
                            <th class="px-4 py-3 text-left">Quantité</th>
                            <th class="px-4 py-3 text-left">Statut</th>
                            <th class="px-4 py-3 text-left">Dernière Maintenance</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="equipment in equipmentList" :key="equipment.id" class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">{{ equipment.id }}</td>
                            <td class="px-4 py-3 font-medium">{{ equipment.name }}</td>
                            <td class="px-4 py-3">{{ equipment.type }}</td>
                            <td class="px-4 py-3">{{ equipment.quantity }}</td>
                            <td class="px-4 py-3">
                                <span :class="getStatusClass(equipment.status)">
                                    {{ getStatusText(equipment.status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ formatDate(equipment.last_maintenance) }}</td>
                            <td class="px-4 py-3">
                                <button class="text-blue-500 hover:text-blue-700 mr-2">Modifier</button>
                                <button class="text-red-500 hover:text-red-700">Supprimer</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Formulaire d'ajout d'équipement -->
        <ModalForm
            :show="showEquipmentForm"
            title="Ajouter un équipement"
            submitText="Créer l'équipement"
            :loading="loading"
            @close="showEquipmentForm = false"
            @submit="handleCreateEquipment"
        >
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom de l'équipement</label>
                    <input 
                        v-model="equipmentForm.name"
                        type="text" 
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Tapis de course Pro"
                    >
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select 
                        v-model="equipmentForm.type"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Sélectionner un type</option>
                        <option value="Cardio">Cardio</option>
                        <option value="Musculation">Musculation</option>
                        <option value="Poids libres">Poids libres</option>
                        <option value="Fitness">Fitness</option>
                        <option value="CrossFit">CrossFit</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantité</label>
                    <input 
                        v-model.number="equipmentForm.quantity"
                        type="number" 
                        min="1"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="1"
                    >
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select 
                        v-model="equipmentForm.status"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Sélectionner un statut</option>
                        <option value="available">Disponible</option>
                        <option value="maintenance">En maintenance</option>
                        <option value="out_of_order">Hors service</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea 
                        v-model="equipmentForm.description"
                        rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Description de l'équipement..."
                    ></textarea>
                </div>
            </div>
        </ModalForm>
    </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import ModalForm from '../components/ModalForm.vue';
import { useGymStore } from '../stores/gym.js';
import { useNotificationStore } from '../stores/notifications.js';

export default {
    name: 'Equipment',
    setup() {
        const gymStore = useGymStore();
        const notificationStore = useNotificationStore();
        
        const equipmentList = ref([]);
        const showEquipmentForm = ref(false);
        const loading = ref(false);

        const equipmentForm = ref({
            name: '',
            type: '',
            quantity: 1,
            status: 'available',
            description: ''
        });

        // Computed properties
        const availableCount = computed(() => {
            return equipmentList.value.filter(e => e.status === 'available').length;
        });

        const maintenanceCount = computed(() => {
            return equipmentList.value.filter(e => e.status === 'maintenance').length;
        });

        const outOfOrderCount = computed(() => {
            return equipmentList.value.filter(e => e.status === 'out_of_order').length;
        });

        // Méthodes
        const fetchEquipment = async () => {
            try {
                await gymStore.fetchEquipment();
                equipmentList.value = gymStore.equipment;
            } catch (error) {
                console.error('Error fetching equipment:', error);
                notificationStore.addNotification({
                    title: 'Erreur',
                    message: 'Impossible de charger les équipements',
                    type: 'error'
                });
            }
        };

        const handleCreateEquipment = async () => {
            loading.value = true;
            try {
                const newEquipment = await gymStore.createEquipment(equipmentForm.value);
                
                notificationStore.addNotification({
                    title: 'Succès',
                    message: `L'équipement "${newEquipment.name}" a été ajouté avec succès`,
                    type: 'booking'
                });
                
                // Réinitialiser le formulaire
                equipmentForm.value = {
                    name: '',
                    type: '',
                    quantity: 1,
                    status: 'available',
                    description: ''
                };
                showEquipmentForm.value = false;
                
                // Rafraîchir la liste
                await fetchEquipment();
                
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

        const formatDate = (date) => {
            return date ? new Date(date).toLocaleDateString('fr-FR') : 'N/A';
        };

        const getStatusClass = (status) => {
            const classes = {
                'available': 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold',
                'maintenance': 'bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold',
                'out_of_order': 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold'
            };
            return classes[status] || 'bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-semibold';
        };

        const getStatusText = (status) => {
            const texts = {
                'available': 'Disponible',
                'maintenance': 'En maintenance',
                'out_of_order': 'Hors service'
            };
            return texts[status] || status;
        };

        onMounted(() => {
            fetchEquipment();
        });

        return {
            equipmentList,
            showEquipmentForm,
            loading,
            equipmentForm,
            availableCount,
            maintenanceCount,
            outOfOrderCount,
            handleCreateEquipment,
            formatDate,
            getStatusClass,
            getStatusText
        };
    }
};
</script>
