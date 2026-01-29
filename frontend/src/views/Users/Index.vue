<template>
  <div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Gestion des Utilisateurs</h1>
      <button @click="showAddModal = true" 
              class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium">
        Ajouter un utilisateur
      </button>
    </div>

    <!-- Filtres et recherche -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
          <input v-model="searchTerm" 
                 type="text" 
                 placeholder="Nom, email..."
                 class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Rôle</label>
          <select v-model="filterRole" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Tous</option>
            <option value="user">Utilisateur</option>
            <option value="admin">Admin</option>
            <option value="trainer">Coach</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
          <select v-model="filterStatus" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Tous</option>
            <option value="active">Actif</option>
            <option value="banned">Banni</option>
            <option value="pending">En attente</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Abonnement</label>
          <select v-model="filterMembership" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Tous</option>
            <option value="Standard">Standard</option>
            <option value="Premium">Premium</option>
            <option value="VIP">VIP</option>
            <option value="none">Aucun</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Tableau des utilisateurs -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rôle</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Abonnement</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Inscription</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <img :src="`https://picsum.photos/seed/${user.email}/40/40.jpg`" 
                       :alt="user.name" 
                       class="w-10 h-10 rounded-full object-cover mr-3">
                  <div>
                    <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                    <div class="text-sm text-gray-500">{{ user.email }}</div>
                    <div class="text-xs text-gray-400">{{ user.phone || 'N/A' }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                      :class="getRoleClass(user.role)">
                  {{ getRoleLabel(user.role) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                      :class="getStatusClass(user.status)">
                  {{ getStatusLabel(user.status) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="text-sm text-gray-900">{{ user.membership_type || 'Aucun' }}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(user.created_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <div class="flex space-x-2">
                  <button @click="editUser(user)" 
                          class="text-blue-600 hover:text-blue-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                  </button>
                  <button @click="toggleUserStatus(user)" 
                          :class="user.status === 'active' ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path v-if="user.status === 'active'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                      <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </button>
                  <button @click="deleteUser(user)" 
                          class="text-red-600 hover:text-red-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal Ajout/Modification -->
    <div v-if="showAddModal || showEditModal" 
         class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <h3 class="text-lg font-medium text-gray-900 mb-4">
            {{ showAddModal ? 'Ajouter un utilisateur' : 'Modifier un utilisateur' }}
          </h3>
          
          <form @submit.prevent="saveUser">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Nom</label>
                <input v-model="currentUser.name" 
                       type="text" 
                       required
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input v-model="currentUser.email" 
                       type="email" 
                       required
                       :disabled="showEditModal"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                <input v-model="currentUser.phone" 
                       type="tel"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700">Rôle</label>
                <select v-model="currentUser.role" 
                        required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                  <option value="user">Utilisateur</option>
                  <option value="admin">Admin</option>
                  <option value="trainer">Coach</option>
                </select>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700">Type d'abonnement</label>
                <select v-model="currentUser.membership_type" 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                  <option value="">Aucun</option>
                  <option value="Standard">Standard</option>
                  <option value="Premium">Premium</option>
                  <option value="VIP">VIP</option>
                </select>
              </div>
              
              <div v-if="showAddModal">
                <label class="block text-sm font-medium text-gray-700">Mot de passe</label>
                <input v-model="currentUser.password" 
                       type="password" 
                       required
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
              </div>
            </div>
            
            <div class="mt-6 flex justify-end space-x-3">
              <button type="button" 
                      @click="closeModal"
                      class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                Annuler
              </button>
              <button type="submit" 
                      :disabled="loading"
                      class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50">
                {{ loading ? 'Enregistrement...' : 'Enregistrer' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { useGymStore } from '../../stores/gym.js';
import { useNotificationStore } from '../../stores/notifications.js';

export default {
  name: 'UsersIndex',
  setup() {
    const gymStore = useGymStore();
    const notificationStore = useNotificationStore();
    
    const users = ref([]);
    const loading = ref(false);
    const searchTerm = ref('');
    const filterRole = ref('');
    const filterStatus = ref('');
    const filterMembership = ref('');
    
    const showAddModal = ref(false);
    const showEditModal = ref(false);
    const currentUser = ref({
      name: '',
      email: '',
      phone: '',
      role: 'user',
      membership_type: '',
      password: ''
    });

    // Utilisateurs filtrés
    const filteredUsers = computed(() => {
      return users.value.filter(user => {
        const matchesSearch = !searchTerm.value || 
          user.name.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
          user.email.toLowerCase().includes(searchTerm.value.toLowerCase());
        
        const matchesRole = !filterRole.value || user.role === filterRole.value;
        const matchesStatus = !filterStatus.value || user.status === filterStatus.value;
        const matchesMembership = !filterMembership.value || 
          (filterMembership.value === 'none' && !user.membership_type) ||
          user.membership_type === filterMembership.value;
        
        return matchesSearch && matchesRole && matchesStatus && matchesMembership;
      });
    });

    // Fonctions utilitaires
    const getRoleClass = (role) => {
      const classes = {
        'admin': 'bg-purple-100 text-purple-800',
        'trainer': 'bg-green-100 text-green-800',
        'user': 'bg-blue-100 text-blue-800'
      };
      return classes[role] || 'bg-gray-100 text-gray-800';
    };

    const getRoleLabel = (role) => {
      const labels = {
        'admin': 'Admin',
        'trainer': 'Coach',
        'user': 'Utilisateur'
      };
      return labels[role] || role;
    };

    const getStatusClass = (status) => {
      const classes = {
        'active': 'bg-green-100 text-green-800',
        'banned': 'bg-red-100 text-red-800',
        'pending': 'bg-yellow-100 text-yellow-800'
      };
      return classes[status] || 'bg-gray-100 text-gray-800';
    };

    const getStatusLabel = (status) => {
      const labels = {
        'active': 'Actif',
        'banned': 'Banni',
        'pending': 'En attente'
      };
      return labels[status] || status;
    };

    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('fr-FR');
    };

    // CRUD operations
    const fetchUsers = async () => {
      try {
        loading.value = true;
        const response = await fetch('/api/users');
        const data = await response.json();
        users.value = data;
      } catch (error) {
        console.error('Error fetching users:', error);
        // Fallback to mock data
        users.value = gymStore.users;
      } finally {
        loading.value = false;
      }
    };

    const saveUser = async () => {
      try {
        loading.value = true;
        
        if (showAddModal.value) {
          // Ajout d'un nouvel utilisateur
          const response = await fetch('/api/users', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
            },
            body: JSON.stringify(currentUser.value)
          });
          
          if (response.ok) {
            const newUser = await response.json();
            users.value.push(newUser);
            notificationStore.addNotification({
              title: 'Utilisateur ajouté',
              message: `${currentUser.value.name} a été ajouté avec succès`,
              type: 'success'
            });
          }
        } else {
          // Modification d'un utilisateur existant
          const response = await fetch(`/api/users/${currentUser.value.id}`, {
            method: 'PUT',
            headers: {
              'Content-Type': 'application/json',
            },
            body: JSON.stringify(currentUser.value)
          });
          
          if (response.ok) {
            const updatedUser = await response.json();
            const index = users.value.findIndex(u => u.id === updatedUser.id);
            users.value[index] = updatedUser;
            notificationStore.addNotification({
              title: 'Utilisateur modifié',
              message: `${currentUser.value.name} a été modifié avec succès`,
              type: 'success'
            });
          }
        }
        
        closeModal();
      } catch (error) {
        console.error('Error saving user:', error);
        notificationStore.addNotification({
          title: 'Erreur',
          message: 'Une erreur est survenue lors de l\'enregistrement',
          type: 'error'
        });
      } finally {
        loading.value = false;
      }
    };

    const editUser = (user) => {
      currentUser.value = { ...user, password: '' };
      showEditModal.value = true;
    };

    const toggleUserStatus = async (user) => {
      try {
        const newStatus = user.status === 'active' ? 'banned' : 'active';
        const response = await fetch(`/api/users/${user.id}/status`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({ status: newStatus })
        });
        
        if (response.ok) {
          user.status = newStatus;
          const action = newStatus === 'banned' ? 'banni' : 'activé';
          notificationStore.addNotification({
            title: 'Statut modifié',
            message: `${user.name} a été ${action}`,
            type: newStatus === 'banned' ? 'warning' : 'success'
          });
        }
      } catch (error) {
        console.error('Error updating user status:', error);
      }
    };

    const deleteUser = async (user) => {
      if (!confirm(`Êtes-vous sûr de vouloir supprimer ${user.name} ?`)) {
        return;
      }
      
      try {
        const response = await fetch(`/api/users/${user.id}`, {
          method: 'DELETE'
        });
        
        if (response.ok) {
          users.value = users.value.filter(u => u.id !== user.id);
          notificationStore.addNotification({
            title: 'Utilisateur supprimé',
            message: `${user.name} a été supprimé avec succès`,
            type: 'warning'
          });
        }
      } catch (error) {
        console.error('Error deleting user:', error);
      }
    };

    const closeModal = () => {
      showAddModal.value = false;
      showEditModal.value = false;
      currentUser.value = {
        name: '',
        email: '',
        phone: '',
        role: 'user',
        membership_type: '',
        password: ''
      };
    };

    onMounted(() => {
      fetchUsers();
    });

    return {
      users,
      loading,
      searchTerm,
      filterRole,
      filterStatus,
      filterMembership,
      showAddModal,
      showEditModal,
      currentUser,
      filteredUsers,
      getRoleClass,
      getRoleLabel,
      getStatusClass,
      getStatusLabel,
      formatDate,
      saveUser,
      editUser,
      toggleUserStatus,
      deleteUser,
      closeModal
    };
  }
}
</script>
