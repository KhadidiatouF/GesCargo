<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>


    <title>Document</title>
</head>
<body>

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
    <div id="sidebar-overlay" class="" onclick="toggleSidebar()"></div>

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

    <div id="newCargoModal" class="">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                
                <form class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Numéro de cargaison</label>
                            <input  id="code" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Généré automatiquement" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type de cargaison</label>
                            <select  id="type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Sélectionner le type</option>
                                <option value="maritime">Maritime</option>
                                <option value="aerienne">Aérienne</option>
                                <option value="routiere">Routière</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Poids maximum (kg)</label>
                        <input  id="poids" type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Lieu de départ</label>
                            <input  id="lieuD" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ville de départ">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Lieu d'arrivée</label>
                            <input  id="lieuA" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ville d'arrivée">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date de départ</label>
                            <input  id="datee" type="datetime-local" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'arrivée estimée</label>
                            <input  id="date" type="datetime-local" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Distance (km)</label>
                        <input id="number" type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0">
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="hideModal('newCargo')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors">
                            Annuler
                        </button>
                        <button id="bouton" type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition-colors">
                            Créer la cargaison
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script type="module" src="./dist/services/creerCargaison.js"></script>
</body>
</html>