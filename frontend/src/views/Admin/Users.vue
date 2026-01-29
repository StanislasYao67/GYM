<template>
    <div class="admin-users p-6">
        <h1 class="text-3xl font-bold mb-8">Gestion des Utilisateurs</h1>
        
        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-sm text-blue-600 font-medium">Total Utilisateurs</p>
                <p class="text-2xl font-bold text-blue-900">{{ stats.total_users || 0 }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <p class="text-sm text-green-600 font-medium">Actifs</p>
                <p class="text-2xl font-bold text-green-900">{{ stats.active_users || 0 }}</p>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg">
                <p class="text-sm text-yellow-600 font-medium">En attente</p>
                <p class="text-2xl font-bold text-yellow-900">{{ stats.pending_users || 0 }}</p>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg">
                <p class="text-sm text-purple-600 font-medium">Administrateurs</p>
                <p class="text-2xl font-bold text-purple-900">{{ stats.admin_users || 0 }}</p>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <select 
                        v-model="filters.status"
                        @change="fetchUsers"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Tous les statuts</option>
                        <option value="pending">En attente</option>
                        <option value="active">Actifs</option>
                        <option value="banned">Bannis</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rôle</label>
                    <select 
                        v-model="filters.role"
                        @change="fetchUsers"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Tous les rôles</option>
                        <option value="user">Utilisateurs</option>
                        <option value="admin">Administrateurs</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                    <select 
                        v-model="filters.type"
                        @change="fetchUsers"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Tous les types</option>
                        <option value="coach">Coachs</option>
                        <option value="member">Membres</option>
                        <option value="user">Utilisateurs simples</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                    <input 
                        v-model="filters.search"
                        @input="debouncedFetchUsers"
                        type="text" 
                        placeholder="Rechercher par nom ou email..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>
            </div>
        </div>

        <!-- Tableau des utilisateurs -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6 border-b flex justify-between items-center">
                <h2 class="text-xl font-semibold">Liste des Utilisateurs</h2>
                <button 
                    @click="showAddUserModal = true"
                    class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors"
                >
                    Ajouter un utilisateur
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rôle</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date d'inscription</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50">
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ user.id }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ user.email }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ user.phone || 'N/A' }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span :class="getTypeBadgeClass(user.user_type)">
                                    {{ user.user_type }}
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span :class="getRoleBadgeClass(user.role)">
                                    {{ getRoleLabel(user.role) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span :class="getStatusBadgeClass(user.status)">
                                    {{ getStatusLabel(user.status) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ formatDate(user.created_at) }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <!-- Actions pour les utilisateurs en attente -->
                                    <template v-if="user.status === 'pending'">
                                        <button 
                                            @click="validateUser(user)"
                                            class="text-green-600 hover:text-green-900"
                                            title="Approuver"
                                        >
                                            ✓
                                        </button>
                                        <button 
                                            @click="banUser(user)"
                                            class="text-red-600 hover:text-red-900"
                                            title="Rejeter/Bannir"
                                        >
                                            ✗
                                        </button>
                                    </template>
                                    
                                    <!-- Actions pour les utilisateurs actifs -->
                                    <template v-else>
                                        <button 
                                            @click="editUser(user)"
                                            class="text-blue-600 hover:text-blue-900"
                                            title="Modifier"
                                        >
                                            ✏️
                                        </button>
                                        <button 
                                            v-if="user.role !== 'admin'"
                                            @click="deleteUser(user)"
                                            class="text-red-600 hover:text-red-900"
                                            title="Supprimer"
                                        >
                                            🗑️
                                        </button>
                                        <button 
                                            v-if="user.status === 'active' && user.role !== 'admin'"
                                            @click="banUser(user)"
                                            class="text-orange-600 hover:text-orange-900"
                                            title="Bannir"
                                        >
                                            🚫
                                        </button>
                                        <button 
                                            v-if="user.status === 'banned'"
                                            @click="unbanUser(user)"
                                            class="text-green-600 hover:text-green-900"
                                            title="Débannir"
                                        >
                                            ✅
                                        </button>
                                        <button 
                                            v-if="user.role === 'user' && !user.is_coach"
                                            @click="promoteToAdmin(user)"
                                            class="text-purple-600 hover:text-purple-900"
                                            title="Promouvoir admin"
                                        >
                                            👑
                                        </button>
                                    </template>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                
                <!-- Pagination -->
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    <div class="flex-1 flex justify-between sm:hidden">
                        <button 
                            @click="previousPage"
                            :disabled="!users.prev_page_url"
                            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                        >
                            Précédent
                        </button>
                        <button 
                            @click="nextPage"
                            :disabled="!users.next_page_url"
                            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                        >
                            Suivant
                        </button>
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Affichage de 
                                <span class="font-medium">{{ users.from || 0 }}</span> à 
                                <span class="font-medium">{{ users.to || 0 }}</span> sur 
                                <span class="font-medium">{{ users.total || 0 }}</span> résultats
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                                <button 
                                    @click="previousPage"
                                    :disabled="!users.prev_page_url"
                                    class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
                                >
                                    Précédent
                                </button>
                                <button 
                                    @click="nextPage"
                                    :disabled="!users.next_page_url"
                                    class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
                                >
                                    Suivant
                                </button>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal d'ajout/modification d'utilisateur -->
        <ModalForm
            :show="showAddUserModal"
            :title="editingUser ? 'Modifier l\'utilisateur' : 'Ajouter un utilisateur'"
            submitText="Enregistrer"
            :loading="loading"
            @close="closeUserModal"
            @submit="handleUserSubmit"
        >
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                    <input 
                        v-model="userForm.name"
                        type="text" 
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input 
                        v-model="userForm.email"
                        type="email" 
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                    <input 
                        v-model="userForm.phone"
                        type="tel" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
                    <select 
                        v-model="userForm.role"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="user">Utilisateur</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>
                
                <div v-if="!editingUser">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select 
                        v-model="userForm.status"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="pending">En attente</option>
                        <option value="active">Actif</option>
                    </select>
                </div>
            </div>
        </ModalForm>

        <!-- Modal de confirmation -->
        <ModalForm
            :show="showConfirmModal"
            :title="confirmModal.title"
            submitText="Confirmer"
            :loading="loading"
            @close="showConfirmModal = false"
            @submit="confirmAction"
        >
            <div class="text-center py-4">
                <p class="text-lg">{{ confirmModal.message }}</p>
            </div>
        </ModalForm>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import ModalForm from '../../components/ModalForm.vue';
import { useNotificationStore } from '../../stores/notifications.js';
import { useAuthStore } from '../../stores/auth.js';
import axios from 'axios';

const API_BASE_URL = 'http://localhost:8000/api';

const notificationStore = useNotificationStore();
const authStore = useAuthStore();

// État
const loading = ref(false);
const showAddUserModal = ref(false);
const showConfirmModal = ref(false);
const editingUser = ref(null);
const users = ref({ data: [], total: 0, per_page: 10, current_page: 1 });
const stats = ref({});

// Filtres
const filters = ref({
    status: '',
    role: '',
    type: '',
    search: ''
});

// Formulaire utilisateur
const userForm = ref({
    name: '',
    email: '',
    phone: '',
    role: 'user',
    status: 'pending'
});

// Modal de confirmation
const confirmModal = ref({
    title: '',
    message: '',
    action: null,
    data: null
});

// Debounce pour la recherche
let searchTimeout = null;
const debouncedFetchUsers = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        fetchUsers();
    }, 500);
};

// Méthodes
const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('fr-FR');
};

const getTypeBadgeClass = (type) => {
    const classes = {
        'Administrateur': 'bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs font-medium',
        'Coach': 'bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-medium',
        'Membre': 'bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-medium',
        'Utilisateur': 'bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-medium'
    };
    return classes[type] || 'bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-medium';
};

const getRoleBadgeClass = (role) => {
    const classes = {
        'admin': 'bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs font-medium',
        'user': 'bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-medium'
    };
    return classes[role] || 'bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-medium';
};

const getStatusBadgeClass = (status) => {
    const classes = {
        'active': 'bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-medium',
        'pending': 'bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-medium',
        'banned': 'bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-medium'
    };
    return classes[status] || 'bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-medium';
};

const getRoleLabel = (role) => {
    const labels = {
        'admin': 'Administrateur',
        'user': 'Utilisateur'
    };
    return labels[role] || role;
};

const getStatusLabel = (status) => {
    const labels = {
        'active': 'Actif',
        'pending': 'En attente',
        'banned': 'Banni'
    };
    return labels[status] || status;
};

// API calls
const fetchUsers = async () => {
    loading.value = true;
    try {
        const params = new URLSearchParams();
        Object.keys(filters.value).forEach(key => {
            if (filters.value[key]) {
                params.append(key, filters.value[key]);
            }
        });
        
        const response = await axios.get(`${API_BASE_URL}/admin/users?${params}`);
        users.value = response.data;
    } catch (error) {
        notificationStore.addNotification({
            title: 'Erreur',
            message: 'Impossible de charger les utilisateurs',
            type: 'error'
        });
    } finally {
        loading.value = false;
    }
};

const fetchStats = async () => {
    try {
        const response = await axios.get(`${API_BASE_URL}/admin/stats`);
        stats.value = response.data;
    } catch (error) {
        console.error('Erreur lors du chargement des statistiques:', error);
    }
};

const validateUser = (user) => {
    confirmModal.value = {
        title: 'Valider l\'utilisateur',
        message: `Êtes-vous sûr de vouloir valider l'utilisateur ${user.name} ?`,
        action: 'validate',
        data: user
    };
    showConfirmModal.value = true;
};

const banUser = (user) => {
    confirmModal.value = {
        title: 'Bannir l\'utilisateur',
        message: `Êtes-vous sûr de vouloir bannir ${user.name} ?`,
        action: 'ban',
        data: user
    };
    showConfirmModal.value = true;
};

const unbanUser = (user) => {
    confirmModal.value = {
        title: 'Débannir l\'utilisateur',
        message: `Êtes-vous sûr de vouloir débannir ${user.name} ?`,
        action: 'unban',
        data: user
    };
    showConfirmModal.value = true;
};

const deleteUser = (user) => {
    confirmModal.value = {
        title: 'Supprimer l\'utilisateur',
        message: `Êtes-vous sûr de vouloir supprimer l'utilisateur ${user.name} ? Cette action est irréversible.`,
        action: 'delete',
        data: user
    };
    showConfirmModal.value = true;
};

const promoteToAdmin = (user) => {
    confirmModal.value = {
        title: 'Promouvoir administrateur',
        message: `Êtes-vous sûr de vouloir promouvoir ${user.name} comme administrateur ?`,
        action: 'promote',
        data: user
    };
    showConfirmModal.value = true;
};

const editUser = (user) => {
    editingUser.value = user;
    userForm.value = { ...user };
    showAddUserModal.value = true;
};

const closeUserModal = () => {
    showAddUserModal.value = false;
    editingUser.value = null;
    userForm.value = {
        name: '',
        email: '',
        phone: '',
        role: 'user',
        status: 'pending'
    };
};

const handleUserSubmit = async () => {
    loading.value = true;
    
    try {
        if (editingUser.value) {
            await axios.put(`${API_BASE_URL}/admin/users/${editingUser.value.id}`, userForm.value);
            notificationStore.addNotification({
                title: 'Utilisateur modifié',
                message: `L'utilisateur ${userForm.value.name} a été modifié avec succès`,
                type: 'booking'
            });
        } else {
            await axios.post(`${API_BASE_URL}/admin/users`, userForm.value);
            notificationStore.addNotification({
                title: 'Utilisateur ajouté',
                message: `L'utilisateur ${userForm.value.name} a été ajouté avec succès`,
                type: 'booking'
            });
        }
        
        closeUserModal();
        await fetchUsers();
        
    } catch (error) {
        notificationStore.addNotification({
            title: 'Erreur',
            message: error.response?.data?.message || 'Une erreur est survenue',
            type: 'error'
        });
    } finally {
        loading.value = false;
    }
};

const confirmAction = async () => {
    loading.value = true;
    
    try {
        const { action, data } = confirmModal.value;
        
        switch (action) {
            case 'validate':
                await axios.post(`${API_BASE_URL}/admin/users/${data.id}/validate`);
                notificationStore.addNotification({
                    title: 'Utilisateur validé',
                    message: `${data.name} a été validé avec succès`,
                    type: 'booking'
                });
                break;
            case 'ban':
                await axios.post(`${API_BASE_URL}/admin/users/${data.id}/ban`, {
                    ban_reason: 'Violation des conditions d\'utilisation'
                });
                notificationStore.addNotification({
                    title: 'Utilisateur banni',
                    message: `${data.name} a été banni avec succès`,
                    type: 'warning'
                });
                break;
            case 'unban':
                await axios.post(`${API_BASE_URL}/admin/users/${data.id}/unban`);
                notificationStore.addNotification({
                    title: 'Utilisateur débanni',
                    message: `${data.name} a été débanni avec succès`,
                    type: 'booking'
                });
                break;
            case 'delete':
                await axios.delete(`${API_BASE_URL}/admin/users/${data.id}`);
                notificationStore.addNotification({
                    title: 'Utilisateur supprimé',
                    message: `${data.name} a été supprimé avec succès`,
                    type: 'warning'
                });
                break;
            case 'promote':
                await axios.post(`${API_BASE_URL}/admin/users/${data.id}/promote`);
                notificationStore.addNotification({
                    title: 'Promotion réussie',
                    message: `${data.name} est maintenant administrateur`,
                    type: 'booking'
                });
                break;
        }
        
        showConfirmModal.value = false;
        await fetchUsers();
        
    } catch (error) {
        notificationStore.addNotification({
            title: 'Erreur',
            message: error.response?.data?.message || 'Une erreur est survenue',
            type: 'error'
        });
    } finally {
        loading.value = false;
    }
};

// Pagination
const previousPage = () => {
    if (users.value.prev_page_url) {
        // Implémenter la logique de pagination précédente
        fetchUsers();
    }
};

const nextPage = () => {
    if (users.value.next_page_url) {
        // Implémenter la logique de pagination suivante
        fetchUsers();
    }
};

onMounted(async () => {
    await fetchUsers();
    await fetchStats();
});
</script>
