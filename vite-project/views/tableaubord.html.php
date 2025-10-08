<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPduMonde- Gestion de Cargaison</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <style>
      
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
        .sidebar-item {
            transition: all 0.2s ease-in-out;
        }
        .sidebar-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }
        .sidebar-item.active {
            background: rgba(255, 255, 255, 0.15);
            border-right: 3px solid white;
        }
    </style>
</head>
<body class="bg-gray-50 overflow-x-hidden">
    <!-- Sidebar -->
    <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-purple-600 transform -translate-x-full lg:translate-x-0 sidebar-transition">
        <!-- Logo Section -->
        <div class="flex items-center justify-center h-16 px-4 border-b border-white border-opacity-20">
            <div class="flex items-center">
                <i class="fas fa-shipping-fast text-white text-2xl mr-3"></i>
                <span class="text-white text-xl font-bold">GpDuMonde</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="mt-8 px-4">
            <div class="space-y-2">
                <a href="/tableaubord" class="sidebar-item active flex items-center px-4 py-3 text-white rounded-lg">
                    <i class="fas fa-chart-pie mr-3 w-5"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="/creationCargo" class="sidebar-item flex items-center px-4 py-3 text-gray-200 rounded-lg">
                    <i class="fas fa-ship mr-3 w-5"></i>
                    <span>Cargaisons</span>
                </a>
                <a href="/creationColis" class="sidebar-item flex items-center px-4 py-3 text-gray-200 rounded-lg">
                    <i class="fas fa-box mr-3 w-5"></i>
                    <span>Colis</span>
                </a>
                <a href="/clients" class="sidebar-item flex items-center px-4 py-3 text-gray-200 rounded-lg">
                    <i class="fas fa-users mr-3 w-5"></i>
                    <span>Clients</span>
                </a>
                <a href="#rapports" class="sidebar-item flex items-center px-4 py-3 text-gray-200 rounded-lg">
                    <i class="fas fa-chart-bar mr-3 w-5"></i>
                    <span>Rapports</span>
                </a>
                <a href="#parametres" class="sidebar-item flex items-center px-4 py-3 text-gray-200 rounded-lg">
                    <i class="fas fa-cog mr-3 w-5"></i>
                    <span>Paramètres</span>
                </a>
            </div>
        </nav>

        <!-- User Section -->
        <div class="absolute bottom-0 w-full p-4 border-t border-white border-opacity-20">
            <div class="flex items-center">
                <i class="fa-solid fa-user-tie text-white h-10 w-10 rounded-full"></i>
                <div class="ml-3 flex-1">
                    <p class="text-white text-sm font-bold">Milaya</p>
                    <p class="text-gray-300 text-xs font-bold">Administrateur</p>
                </div>
                <button class="text-red-600 hover:text-red-300 transition-colors">
                    <a href="/deconnexion"><i class="fas fa-sign-out-alt text-xl"></i></a>
                </button>
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay for mobile -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden" onclick="toggleSidebar()"></div>

    <!-- Main Content -->
    <div class="lg:ml-64">
        <!-- Top Header -->
        <header class="bg-white shadow-sm border-b border-gray-200 h-16">
            <div class="flex items-center justify-between h-full px-4 sm:px-6">
                <!-- Mobile menu button -->
                <button onclick="toggleSidebar()" class="lg:hidden text-gray-500 hover:text-gray-700">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <!-- Page Title -->
                <div class="flex-1 lg:flex-none">
                    <h1 class="text-xl font-semibold text-gray-900 lg:hidden">Tableau de bord</h1>
                </div>

                <!-- Header Actions -->
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <button class="relative text-gray-500 hover:text-gray-700">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                    </button>
                    
                    <!-- Search -->
                    <div class="relative hidden md:block">
                        <input type="text" placeholder="Rechercher..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="p-6">
            <!-- Dashboard Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2 hidden lg:block">Tableau de bord</h1>
                <p class="text-gray-600">Gérez vos cargaisons et suivez vos expéditions en temps réel</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow animate-fade-in">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-blue-100">
                            <i class="fas fa-ship text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Cargaisons actives</p>
                            <p class="text-2xl font-bold text-gray-900">24</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow animate-fade-in">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-green-100">
                            <i class="fas fa-box text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Colis en cours</p>
                            <p class="text-2xl font-bold text-gray-900">342</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow animate-fade-in">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-yellow-100">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">En attente</p>
                            <p class="text-2xl font-bold text-gray-900">18</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow animate-fade-in">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-purple-100">
                            <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Revenus du mois</p>
                            <p class="text-2xl font-bold text-gray-900">1.2M FCFA</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
                <div class="xl:col-span-2">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Actions rapides</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <button onclick="showModal('newCargo')" class="cargo flex items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                                <div class="p-2 bg-blue-500 rounded-lg">
                                    <i class="fas fa-plus text-white"></i>
                                </div>
                                <div class="ml-3 text-left">
                                    <h3 class="font-medium text-gray-900">Nouvelle Cargaison</h3>
                                    <p class="text-sm text-gray-500">Créer une nouvelle cargaison</p>
                                </div>
                            </button>
                            
                            <button onclick="showModal('newPackage')" class="flex items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors">
                                <div class="p-2 bg-green-500 rounded-lg">
                                    <i class="fas fa-box text-white"></i>
                                </div>
                                <div class="ml-3 text-left">
                                    <h3 class="font-medium text-gray-900">Nouveau Colis</h3>
                                    <p class="text-sm text-gray-500">Enregistrer un nouveau colis</p>
                                </div>
                            </button>
                            
                            <button onclick="showModal('searchPackage')" class="flex items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors">
                                <div class="p-2 bg-purple-500 rounded-lg">
                                    <i class="fas fa-search text-white"></i>
                                </div>
                                <div class="ml-3 text-left">
                                    <h3 class="font-medium text-gray-900">Rechercher Colis</h3>
                                    <p class="text-sm text-gray-500">Trouver un colis par code</p>
                                </div>
                            </button>
                            
                            <button class="flex items-center p-4 bg-orange-50 hover:bg-orange-100 rounded-lg transition-colors">
                                <div class="p-2 bg-orange-500 rounded-lg">
                                    <i class="fas fa-chart-bar text-white"></i>
                                </div>
                                <div class="ml-3 text-left">
                                    <h3 class="font-medium text-gray-900">Rapports</h3>
                                    <p class="text-sm text-gray-500">Voir les statistiques</p>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Activités récentes</h2>
                        <div class="space-y-3">
                            <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                                <i class="fas fa-ship text-blue-500"></i>
                                <div class="ml-3">
                                    <p class="text-sm font-medium">Cargaison MAR-001 fermée</p>
                                    <p class="text-xs text-gray-500">Il y a 2h</p>
                                </div>
                            </div>
                            <div class="flex items-center p-3 bg-green-50 rounded-lg">
                                <i class="fas fa-box text-green-500"></i>
                                <div class="ml-3">
                                    <p class="text-sm font-medium">Colis COL-245 livré</p>
                                    <p class="text-xs text-gray-500">Il y a 4h</p>
                                </div>
                            </div>
                            <div class="flex items-center p-3 bg-yellow-50 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                                <div class="ml-3">
                                    <p class="text-sm font-medium">Retard sur AER-012</p>
                                    <p class="text-xs text-gray-500">Il y a 6h</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Cargo Table -->
            <div id="tableC" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Cargaisons récentes</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Départ</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Arrivée</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">État</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="listeCargo" class="divide-y divide-gray-200">
                     
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Les modals restent inchangés (Nouvelle Cargaison, Nouveau Colis, Recherche) -->
    <!-- New Cargo Modal -->
    <div id="newCargoModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Nouvelle Cargaison</h3>
                        <button onclick="hideModal('newCargo')" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
                <form class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Numéro de cargaison</label>
                            <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Généré automatiquement" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type de cargaison</label>
                            <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Sélectionner le type</option>
                                <option value="maritime">Maritime</option>
                                <option value="aerienne">Aérienne</option>
                                <option value="routiere">Routière</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Poids maximum (kg)</label>
                        <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Lieu de départ</label>
                            <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ville de départ">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Lieu d'arrivée</label>
                            <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ville d'arrivée">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date de départ</label>
                            <input type="datetime-local" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'arrivée estimée</label>
                            <input type="datetime-local" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Distance (km)</label>
                        <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0">
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="hideModal('newCargo')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors">
                            Annuler
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition-colors">
                            Créer la cargaison
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- New Package Modal -->
    <div id="newPackageModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Nouveau Colis</h3>
                        <button onclick="hideModal('newPackage')" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
                <form class="p-6 space-y-8">
                    <!-- Client Information -->
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-4">Informations de l'expéditeur</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                <input type="tel" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email (facultatif)</label>
                                <input type="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                            <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" rows="2" required></textarea>
                        </div>
                    </div>

                    <!-- Package Information -->
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-4">Informations du colis</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre de colis</label>
                                <input type="number" min="1" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Poids total (kg)</label>
                                <input type="number" step="0.1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Type de cargaison</label>
                                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    <option value="">Sélectionner</option>
                                    <option value="maritime">Maritime</option>
                                    <option value="aerienne">Aérienne</option>
                                    <option value="routiere">Routière</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type de produit</label>
                            <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Description du contenu" required>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cargaison de destination</label>
                            <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="">Sélectionner une cargaison</option>
                                <option value="CAR170525001">CAR170525001 - Dakar → Paris</option>
                                <option value="CAR170525002">CAR170525002 - Dakar → New York</option>
                            </select>
                        </div>
                    </div>

                    <!-- Price Calculation -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-md font-medium text-gray-900 mb-3">Calcul du prix</h4>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Prix calculé:</span>
                                <span class="font-medium">8,500 FCFA</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Prix minimum:</span>
                                <span class="font-medium">10,000 FCFA</span>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t border-gray-200">
                            <div class="flex justify-between items-center">
                                <span class="font-medium text-gray-900">Total à payer:</span>
                                <span class="text-lg font-bold text-blue-600">10,000 FCFA</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="hideModal('newPackage')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors">
                            Annuler
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-md transition-colors">
                            Enregistrer le colis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Search Package Modal -->
    <div id="searchPackageModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-md w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Rechercher un colis</h3>
                        <button onclick="hideModal('searchPackage')" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Code du colis</label>
                        <input type="text" id="searchPackageInput" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Entrer le code du colis">
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideModal('searchPackage')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors">
                            Annuler
                        </button>
                        <button type="button" onclick="searchPackage()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition-colors">
                            <i class="fas fa-search mr-2"></i>Rechercher
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <!-- <footer class="bg-white border-t border-gray-200 mt-12 lg:ml-64">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-center">
                <p class="text-center text-gray-500 text-sm">
                    © 2025 GP du Monde. Tous droits réservés. | Système de gestion de cargaison
                </p>
            </div>
        </div>
    </footer> -->


   <script type="module" src="./dist/main.js"></script>
    <!-- <script>
        // Sidebar functionality
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        // Navigation active state
        function setActiveNav(section) {
            // Remove active class from all navigation items
            document.querySelectorAll('.sidebar-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Add active class to clicked item
            event.currentTarget.classList.add('active');
        }

        // Add click handlers to navigation items
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.sidebar-item').forEach(item => {
                item.addEventListener('click', setActiveNav);
            });
        });

        // Modal Functions
        function showModal(modalType) {
            const modal = document.getElementById(modalType + 'Modal');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function hideModal(modalType) {
            const modal = document.getElementById(modalType + 'Modal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }

        // Search Package Function
        function searchPackage() {
            const code = document.getElementById('searchPackageInput').value;
            if (code.trim()) {
                // Simulate search - in real app, this would be an API call
                showNotification(`Recherche du colis: ${code}`, 'success');
                hideModal('searchPackage');
            } else {
                showNotification('Veuillez entrer un code de colis', 'error');
            }
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('bg-opacity-50')) {
                const modals = ['newCargo', 'newPackage', 'searchPackage'];
                modals.forEach(modal => hideModal(modal));
            }
        });

        // Form submissions
        document.addEventListener('DOMContentLoaded', function() {
            // Add form submission handlers here
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    // Handle form submission
                    showNotification('Formulaire soumis avec succès!', 'success');
                    // Close the modal
                    const modal = e.target.closest('[id$="Modal"]');
                    if (modal) {
                        const modalType = modal.id.replace('Modal', '');
                        hideModal(modalType.replace('new', '').replace('search', '').toLowerCase());
                    }
                });
            });
        });

        // Enhanced notification system with different types
        function showNotification(message, type = 'success', duration = 4000) {
            const notification = document.createElement('div');
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                warning: 'bg-yellow-500',
                info: 'bg-blue-500'
            };
            
            const icons = {
                success: 'fa-check-circle',
                error: 'fa-exclamation-triangle',
                warning: 'fa-exclamation-circle',
                info: 'fa-info-circle'
            };
            
            notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg text-white shadow-lg ${colors[type]} opacity-0 transition-all duration-300 transform translate-x-full max-w-sm`;
            
            notification.innerHTML = `
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas ${icons[type]} mr-2"></i>
                        <span class="text-sm">${message}</span>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-3 text-white hover:text-gray-200">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Trigger animation
            setTimeout(() => {
                notification.style.opacity = '1';
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            // Auto-remove notification
            setTimeout(() => {
                if (document.body.contains(notification)) {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        if (document.body.contains(notification)) {
                            document.body.removeChild(notification);
                        }
                    }, 300);
                }
            }, duration);
        }

        // Data management functions with localStorage simulation (using variables)
        let cargaisons = [
            {
                numero: "CAR170525001",
                type: "maritime", 
                poidsMax: 1000,
                trajet: {
                    depart: { ville: "Dakar", latitude: 14.6928, longitude: -17.4467 },
                    arrivee: { ville: "Paris", latitude: 48.8566, longitude: 2.3522 }
                },
                prix: 2560000,
                etatAvancement: "en_cours",
                etatGlobal: "fermee",
                dateCreation: "2025-08-08 10:30:00",
                dateDepart: "2025-08-10 08:00:00",
                dateArriveeEstimee: "2025-08-25 18:00:00"
            },
            {
                numero: "CAR170525002", 
                type: "aerienne",
                poidsMax: 500,
                trajet: {
                    depart: { ville: "Dakar", latitude: 14.6928, longitude: -17.4467 },
                    arrivee: { ville: "New York", latitude: 40.7128, longitude: -74.0060 }
                },
                prix: 54400000,
                etatAvancement: "en_attente",
                etatGlobal: "ouverte",
                dateCreation: "2025-08-08 14:15:00"
            }
        ];

        let colis = [
            {
                code: "COL170525001234",
                expediteur: {
                    nom: "Diop", prenom: "Mamadou",
                    telephone: "+221771234567",
                    adresse: "Plateau, Dakar",
                    email: "mamadou.diop@email.com"
                },
                destinataire: {
                    nom: "Martin", prenom: "Jean", 
                    telephone: "+33123456789",
                    adresse: "15 rue de la Paix, Paris",
                    email: "jean.martin@email.fr"
                },
                poids: 25,
                prix: 945000,
                etat: "en_cours",
                typeCargaison: "maritime",
                cargaisonNumero: "CAR170525001",
                joursRestants: 12
            },
            {
                code: "COL170525005678",
                expediteur: {
                    nom: "Ba", prenom: "Fatou",
                    telephone: "+221777654321", 
                    adresse: "Mermoz, Dakar"
                },
                destinataire: {
                    nom: "Smith", prenom: "John",
                    telephone: "+1234567890",
                    adresse: "123 Broadway, New York",
                    email: "john.smith@email.com"
                },
                poids: 10,
                prix: 20400000,
                etat: "arrive",
                typeCargaison: "aerienne",
                cargaisonNumero: "CAR170525002"
            }
        ];

        // Update stats dynamically
        function updateDashboardStats() {
            const activeCargo = cargaisons.filter(c => c.etatGlobal === 'ouverte').length;
            const activePackages = colis.filter(c => c.etat === 'en_cours').length;
            const pendingPackages = colis.filter(c => c.etat === 'en_attente').length;
            const monthlyRevenue = cargaisons.reduce((sum, c) => sum + c.prix, 0);

            // Update DOM elements
            const statsElements = document.querySelectorAll('.text-2xl.font-bold.text-gray-900');
            if (statsElements[0]) statsElements[0].textContent = activeCargo;
            if (statsElements[1]) statsElements[1].textContent = activePackages;
            if (statsElements[2]) statsElements[2].textContent = pendingPackages;
            if (statsElements[3]) statsElements[3].textContent = `${(monthlyRevenue / 1000000).toFixed(1)}M FCFA`;
        }

        // Enhanced search functionality
        function searchPackage() {
            const code = document.getElementById('searchPackageInput').value.trim();
            if (!code) {
                showNotification('Veuillez entrer un code de colis', 'warning');
                return;
            }

            const foundPackage = colis.find(c => 
                c.code.toLowerCase().includes(code.toLowerCase())
            );

            if (foundPackage) {
                showNotification(`Colis trouvé: ${foundPackage.code}`, 'success');
                showPackageDetails(foundPackage);
                hideModal('searchPackage');
            } else {
                showNotification(`Aucun colis trouvé avec le code: ${code}`, 'error');
            }
        }

        // Show package details modal
        function showPackageDetails(packageData) {
            const modal = document.createElement('div');
            modal.id = 'packageDetailsModal';
            modal.className = 'fixed inset-0 bg-gray-600 bg-opacity-50 z-50';
            
            modal.innerHTML = `
                <div class="flex items-center justify-center min-h-screen p-4">
                    <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-medium text-gray-900">Détails du Colis</h3>
                                <button onclick="this.closest('.fixed').remove()" class="text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="p-6 space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">Informations générales</h4>
                                    <p><strong>Code:</strong> ${packageData.code}</p>
                                    <p><strong>Poids:</strong> ${packageData.poids} kg</p>
                                    <p><strong>État:</strong> <span class="px-2 py-1 text-xs font-medium bg-${packageData.etat === 'en_cours' ? 'green' : packageData.etat === 'arrive' ? 'blue' : 'yellow'}-100 text-${packageData.etat === 'en_cours' ? 'green' : packageData.etat === 'arrive' ? 'blue' : 'yellow'}-800 rounded-full">${packageData.etat}</span></p>
                                    <p><strong>Prix:</strong> ${packageData.prix.toLocaleString()} FCFA</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">Expéditeur</h4>
                                    <p><strong>Nom:</strong> ${packageData.expediteur.prenom} ${packageData.expediteur.nom}</p>
                                    <p><strong>Téléphone:</strong> ${packageData.expediteur.telephone}</p>
                                    <p><strong>Adresse:</strong> ${packageData.expediteur.adresse}</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900 mb-2">Destinataire</h4>
                                <p><strong>Nom:</strong> ${packageData.destinataire.prenom} ${packageData.destinataire.nom}</p>
                                <p><strong>Téléphone:</strong> ${packageData.destinataire.telephone}</p>
                                <p><strong>Adresse:</strong> ${packageData.destinataire.adresse}</p>
                            </div>
                        </div>
                        
                        <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                            <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Fermer</button>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
        }

        // Form handling with validation
        function handleNewCargoForm(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            // Generate cargo number
            const cargoNumber = `CAR${Date.now()}`;
            
            // Validate required fields
            const requiredFields = ['type', 'poidsMax', 'depart', 'arrivee', 'dateDepart', 'dateArrivee'];
            const missingFields = requiredFields.filter(field => !formData.get(field));
            
            if (missingFields.length > 0) {
                showNotification('Veuillez remplir tous les champs obligatoires', 'warning');
                return;
            }

            // Create new cargo object
            const newCargo = {
                numero: cargoNumber,
                type: formData.get('type'),
                poidsMax: parseInt(formData.get('poidsMax')),
                trajet: {
                    depart: { ville: formData.get('depart') },
                    arrivee: { ville: formData.get('arrivee') }
                },
                prix: 0,
                etatAvancement: "en_attente",
                etatGlobal: "ouverte",
                dateCreation: new Date().toISOString(),
                dateDepart: formData.get('dateDepart'),
                dateArriveeEstimee: formData.get('dateArrivee')
            };

            // Add to array
            cargaisons.push(newCargo);
            
            // Update UI
            updateDashboardStats();
            updateCargoTable();
            updateCargoSelectors();
            
            showNotification(`Cargaison ${cargoNumber} créée avec succès!`, 'success');
            hideModal('newCargo');
            e.target.reset();
        }

        // Update cargo selectors in forms
        function updateCargoSelectors() {
            const selectors = document.querySelectorAll('select[name="cargaison"]');
            selectors.forEach(select => {
                const openCargos = cargaisons.filter(c => c.etatGlobal === 'ouverte');
                select.innerHTML = '<option value="">Sélectionner une cargaison</option>' +
                    openCargos.map(c => 
                        `<option value="${c.numero}">${c.numero} - ${c.trajet.depart.ville} → ${c.trajet.arrivee.ville}</option>`
                    ).join('');
            });
        }

        // Update cargo table dynamically
        function updateCargoTable() {
            const tbody = document.querySelector('tbody');
            if (!tbody) return;

            tbody.innerHTML = cargaisons.slice(-3).map(cargo => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-blue-600">${cargo.numero}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="flex items-center">
                            <i class="fas fa-${cargo.type === 'maritime' ? 'ship' : cargo.type === 'aerienne' ? 'plane' : 'truck'} text-${cargo.type === 'maritime' ? 'blue' : cargo.type === 'aerienne' ? 'purple' : 'green'}-500 mr-2"></i>
                            ${cargo.type.charAt(0).toUpperCase() + cargo.type.slice(1)}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${cargo.trajet.depart.ville}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${cargo.trajet.arrivee.ville}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium bg-${cargo.etatAvancement === 'en_cours' ? 'green' : cargo.etatAvancement === 'en_attente' ? 'yellow' : 'blue'}-100 text-${cargo.etatAvancement === 'en_cours' ? 'green' : cargo.etatAvancement === 'en_attente' ? 'yellow' : 'blue'}-800 rounded-full">
                            ${cargo.etatAvancement.replace('_', ' ')}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium bg-${cargo.etatGlobal === 'ouverte' ? 'green' : 'red'}-100 text-${cargo.etatGlobal === 'ouverte' ? 'green' : 'red'}-800 rounded-full">
                            ${cargo.etatGlobal === 'ouverte' ? 'Ouvert' : 'Fermé'}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="viewCargo('${cargo.numero}')" class="text-blue-600 hover:text-blue-900 mr-3">Voir</button>
                        <button onclick="editCargo('${cargo.numero}')" class="text-green-600 hover:text-green-900">Modifier</button>
                    </td>
                </tr>
            `).join('');
        }

        // Cargo management functions
        function viewCargo(numerocargo) {
            const cargo = cargaisons.find(c => c.numero === numerocargo);
            if (cargo) {
                showNotification(`Affichage des détails de ${numerocargo}`, 'info');
                // Here you would show a detailed view modal
            }
        }

        function editCargo(numeroargo) {
            showNotification(`Modification de ${numeroargo}`, 'info');
            // Here you would open an edit modal
        }

        // Real-time clock
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('fr-FR');
            const dateString = now.toLocaleDateString('fr-FR', {
                weekday: 'long',
                year: 'numeric', 
                month: 'long',
                day: 'numeric'
            });
            
            // Add clock to header if it doesn't exist
            let clockElement = document.getElementById('headerClock');
            if (!clockElement) {
                clockElement = document.createElement('div');
                clockElement.id = 'headerClock';
                clockElement.className = 'hidden lg:block text-sm text-gray-600';
                const headerActions = document.querySelector('.flex.items-center.space-x-4');
                if (headerActions) {
                    headerActions.insertBefore(clockElement, headerActions.firstChild);
                }
            }
            
            clockElement.innerHTML = `
                <div class="text-right">
                    <div class="font-medium">${timeString}</div>
                    <div class="text-xs">${dateString}</div>
                </div>
            `;
        }

        // Initialize everything when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Update stats on load
            updateDashboardStats();
            updateCargoTable();
            updateCargoSelectors();
            
            // Start clock
            updateClock();
            setInterval(updateClock, 1000);
            
            // Add form handlers
            const newCargoForm = document.querySelector('#newCargoModal form');
            if (newCargoForm) {
                newCargoForm.addEventListener('submit', handleNewCargoForm);
            }

            // Enhanced form submission handlers
            const forms = document.querySelectorAll('form');
            forms.forEach((form, index) => {
                if (!form.hasAttribute('data-handler-added')) {
                    form.setAttribute('data-handler-added', 'true');
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        // Determine form type from modal
                        const modal = e.target.closest('[id$="Modal"]');
                        if (modal) {
                            const modalId = modal.id;
                            
                            if (modalId === 'newCargoModal') {
                                handleNewCargoForm(e);
                            } else if (modalId === 'newPackageModal') {
                                handleNewPackageForm(e);
                            }
                        }
                    });
                }
            });
        });

        // Package form handler
        function handleNewPackageForm(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            const packageCode = `COL${Date.now()}`;
            
            const newPackage = {
                code: packageCode,
                expediteur: {
                    nom: formData.get('nom') || '',
                    prenom: formData.get('prenom') || '',
                    telephone: formData.get('telephone') || '',
                    adresse: formData.get('adresse') || '',
                    email: formData.get('email') || null
                },
                poids: parseFloat(formData.get('poids')) || 0,
                prix: 10000, // Minimum price for demo
                etat: "en_attente",
                typeCargaison: formData.get('typeCargaison') || '',
                cargaisonNumero: formData.get('cargaison') || '',
                dateCreation: new Date().toISOString()
            };

            colis.push(newPackage);
            updateDashboardStats();
            
            showNotification(`Colis ${packageCode} enregistré avec succès!`, 'success');
            hideModal('newPackage');
            e.target.reset();
        }

        // Handle escape key for modals and sidebar
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                // Close any open modals
                const modals = ['newCargo', 'newPackage', 'searchPackage'];
                modals.forEach(modal => hideModal(modal));
                
                // Close sidebar on mobile
                if (window.innerWidth < 1024) {
                    const sidebar = document.getElementById('sidebar');
                    const overlay = document.getElementById('sidebar-overlay');
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                }
            }
        });
    </script> -->
</body>
</html>