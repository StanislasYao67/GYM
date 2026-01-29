<template>
    <div class="users p-6">
        <h1 class="text-3xl font-bold mb-8">Gestion des Utilisateurs</h1>
        
        <!-- Bouton d'ajout -->
        <div class="mb-6">
            <button 
                @click="showUserForm = true"
                class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
            >
                + Ajouter un utilisateur
            </button>
        </div>

        <!-- Liste des utilisateurs -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left">ID</th>
                            <th class="px-4 py-3 text-left">Nom</th>
                            <th class="px-4 py-3 text-left">Email</th>
                            <th class="px-4 py-3 text-left">Téléphone</th>
                            <th class="px-4 py-3 text-left">Type d'adhésion</th>
                            <th class="px-4 py-3 text-left">Date d'inscription</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="user in users" :key="user.id" class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">{{ user.id }}</td>
                            <td class="px-4 py-3 font-medium">{{ user.name }}</td>
                            <td class="px-4 py-3">{{ user.email }}</td>
                            <td class="px-4 py-3">{{ user.phone }}</td>
                            <td class="px-4 py-3">
                                <span :class="[
                                    'px-2 py-1 rounded-full text-xs font-semibold',
                                    user.membership_type === 'Premium' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800'
                                ]">
                                    {{ user.membership_type }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ formatDate(user.created_at) }}</td>
                            <td class="px-4 py-3">
                                <button class="text-blue-500 hover:text-blue-700 mr-2">Modifier</button>
                                <button class="text-red-500 hover:text-red-700">Supprimer</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Formulaire d'ajout d'utilisateur -->
        <ModalForm
            :show="showUserForm"
            title="Ajouter un utilisateur"
            submitText="Créer l'utilisateur"
            :loading="loading"
            @close="showUserForm = false"
            @submit="handleCreateUser"
        >
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                    <input 
                        v-model="userForm.name"
                        type="text" 
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Jean Dupont"
                    >
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input 
                        v-model="userForm.email"
                        type="email" 
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="jean.dupont@email.com"
                    >
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                    <input 
                        v-model="userForm.phone"
                        type="tel" 
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="0612345678"
                    >
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type d'adhésion</label>
                    <select 
                        v-model="userForm.membership_type"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Sélectionner un type</option>
                        <option value="Standard">Standard</option>
                        <option value="Premium">Premium</option>
                        <option value="VIP">VIP</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                    <input 
                        v-model="userForm.password"
                        type="password" 
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="••••••••"
                    >
                </div>
            </div>
        </ModalForm>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import ModalForm from '../components/ModalForm.vue';
import { useGymStore } from '../stores/gym.js';
import { useNotificationStore } from '../stores/notifications.js';

const gymStore = useGymStore();
const notificationStore = useNotificationStore();

const users = ref([]);
const showUserForm = ref(false);
const loading = ref(false);

const userForm = ref({
    name: '',
    email: '',
    phone: '',
    membership_type: '',
    password: ''
});

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('fr-FR');
};

const handleCreateUser = async () => {
    loading.value = true;
    try {
        const newUser = await gymStore.createUser(userForm.value);
        
        notificationStore.addNotification({
            title: 'Succès',
            message: `L'utilisateur ${newUser.name} a été créé avec succès`,
            type: 'booking'
        });
        
        // Réinitialiser le formulaire
        userForm.value = {
            name: '',
            email: '',
            phone: '',
            membership_type: '',
            password: ''
        };
        showUserForm.value = false;
        
        // Rafraîchir la liste
        await gymStore.fetchUsers();
        users.value = gymStore.users;
        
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

onMounted(async () => {
    await gymStore.fetchUsers();
    users.value = gymStore.users;
});
</script>
