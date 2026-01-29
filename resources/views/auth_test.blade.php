<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test d'Authentification - Gym</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center mb-8">Test d'Authentification - Gym</h1>
        
        <!-- Formulaire de connexion -->
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4">Connexion</h2>
            <form id="loginForm">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                        Email
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="email" type="email" placeholder="email@example.com" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                        Mot de passe
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="password" type="password" placeholder="Mot de passe" required>
                </div>
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full" 
                        type="submit">
                    Se connecter
                </button>
            </form>
        </div>

        <!-- Formulaire d'inscription -->
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4">Inscription</h2>
            <form id="registerForm">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="reg-name">
                        Nom
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="reg-name" type="text" placeholder="Votre nom" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="reg-email">
                        Email
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="reg-email" type="email" placeholder="email@example.com" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="reg-password">
                        Mot de passe
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="reg-password" type="password" placeholder="Mot de passe (min 6 caractères)" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="reg-password-confirm">
                        Confirmer le mot de passe
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="reg-password-confirm" type="password" placeholder="Confirmer le mot de passe" required>
                </div>
                <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full" 
                        type="submit">
                    S'inscrire
                </button>
            </form>
        </div>

        <!-- Panel d'administration -->
        <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6 mb-8" id="adminPanel" style="display: none;">
            <h2 class="text-xl font-semibold mb-4">Panel d'Administration</h2>
            <div class="mb-4">
                <button class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded" 
                        onclick="loadUsers()">
                    Charger les utilisateurs
                </button>
            </div>
            <div id="usersList"></div>
        </div>

        <!-- Messages -->
        <div id="message" class="max-w-md mx-auto"></div>
    </div>

    <script>
        let authToken = null;
        let currentUser = null;

        // Afficher un message
        function showMessage(message, type = 'info') {
            const messageDiv = document.getElementById('message');
            const bgColor = type === 'success' ? 'bg-green-500' : 
                           type === 'error' ? 'bg-red-500' : 
                           type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500';
            
            messageDiv.innerHTML = `
                <div class="${bgColor} text-white px-4 py-3 rounded mb-4">
                    ${message}
                </div>
            `;
            
            setTimeout(() => {
                messageDiv.innerHTML = '';
            }, 5000);
        }

        // Connexion
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            try {
                const response = await fetch('/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({ email, password })
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    authToken = data.token;
                    currentUser = data.user;
                    showMessage(data.message, 'success');
                    
                    // Afficher le panel admin si c'est un admin
                    if (currentUser.role === 'admin') {
                        document.getElementById('adminPanel').style.display = 'block';
                    }
                } else {
                    showMessage(data.message || 'Erreur de connexion', 'error');
                }
            } catch (error) {
                showMessage('Erreur réseau', 'error');
            }
        });

        // Inscription
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const name = document.getElementById('reg-name').value;
            const email = document.getElementById('reg-email').value;
            const password = document.getElementById('reg-password').value;
            const password_confirmation = document.getElementById('reg-password-confirm').value;
            
            if (password !== password_confirmation) {
                showMessage('Les mots de passe ne correspondent pas', 'error');
                return;
            }
            
            try {
                const response = await fetch('/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({ name, email, password, password_confirmation })
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    showMessage(data.message, 'success');
                    document.getElementById('registerForm').reset();
                } else {
                    showMessage(data.message || 'Erreur d\'inscription', 'error');
                }
            } catch (error) {
                showMessage('Erreur réseau', 'error');
            }
        });

        // Charger les utilisateurs (admin)
        async function loadUsers() {
            if (!authToken) {
                showMessage('Veuillez vous connecter en tant qu\'admin', 'error');
                return;
            }
            
            try {
                const response = await fetch('/admin/users', {
                    headers: {
                        'Authorization': `Bearer ${authToken}`,
                        'Content-Type': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    displayUsers(data.data);
                } else {
                    showMessage(data.message || 'Erreur lors du chargement des utilisateurs', 'error');
                }
            } catch (error) {
                showMessage('Erreur réseau', 'error');
            }
        }

        // Afficher les utilisateurs
        function displayUsers(users) {
            const usersList = document.getElementById('usersList');
            
            let html = '<h3 class="text-lg font-semibold mb-4">Liste des utilisateurs</h3>';
            html += '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">';
            
            users.forEach(user => {
                const statusColor = user.status === 'active' ? 'bg-green-100 text-green-800' :
                                  user.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                  'bg-red-100 text-red-800';
                
                html += `
                    <div class="border rounded-lg p-4">
                        <h4 class="font-semibold">${user.name}</h4>
                        <p class="text-sm text-gray-600">${user.email}</p>
                        <p class="text-sm text-gray-600">Rôle: ${user.role}</p>
                        <span class="inline-block px-2 py-1 text-xs rounded-full ${statusColor} mt-2">
                            ${user.status}
                        </span>
                        ${user.status === 'pending' ? `
                            <button onclick="validateUser(${user.id})" 
                                    class="mt-2 bg-green-500 hover:bg-green-700 text-white text-sm px-3 py-1 rounded">
                                Valider
                            </button>
                        ` : ''}
                    </div>
                `;
            });
            
            html += '</div>';
            usersList.innerHTML = html;
        }

        // Valider un utilisateur
        async function validateUser(userId) {
            if (!authToken) return;
            
            try {
                const response = await fetch(`/admin/users/${userId}/validate`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${authToken}`,
                        'Content-Type': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    showMessage(data.message, 'success');
                    loadUsers(); // Recharger la liste
                } else {
                    showMessage(data.message || 'Erreur lors de la validation', 'error');
                }
            } catch (error) {
                showMessage('Erreur réseau', 'error');
            }
        }
    </script>
</body>
</html>
