<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Clients</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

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
  

    <!-- Main Content -->
    <!-- <main class="max-w-7xl mx-auto px-4 py-8"> -->
    <div class="lg:ml-64">

       <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <h1 class="text-3xl font-bold text-gray-900">Liste des Clients</h1>
            <p class="text-gray-600 mt-2">Gestion et consultation des clients du système</p>
        </div>
    </header>
        <!-- Filtres -->
        <div class="bg-white p-6 rounded-lg shadow border mb-8">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Rechercher</label>
                    <input type="text" id="search" placeholder="Nom, email, téléphone..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="type-filter" class="block text-sm font-medium text-gray-700 mb-2">Type de client</label>
                    <select id="type-filter" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tous les types</option>
                        <option value="particulier">Expéditeurs</option>
                        <option value="entreprise">Destinataires</option>
                    </select>
                </div>
               
            </div>
        </div>

        <!-- Table des clients -->
        <div class="bg-white rounded-lg shadow border overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Clients enregistrés</h2>
            </div>
            
            <!-- Table responsive -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date d'inscription</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="listeClient" class="bg-white divide-y divide-gray-200" id="clients-tbody">
                        <!-- Client 1 -->
                        <!-- <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                            <span class="text-white font-medium">JD</span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Jean Dupont</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    Particulier
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">jean.dupont@email.com</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">+33 1 23 45 67 89</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Actif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">15/01/2024</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-blue-600 hover:text-blue-900 mr-4">Voir</a>
                                <a href="#" class="text-gray-600 hover:text-gray-900">Modifier</a>
                            </td>
                        </tr> -->

                       
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6 rounded-b-lg mt-4">
            <div class="flex items-center justify-between">
                <div class="flex justify-between sm:hidden">
                    <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Précédent
                    </a>
                    <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Suivant
                    </a>
                </div>
                <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Affichage de <span class="font-medium">1</span> à <span class="font-medium">6</span> sur <span class="font-medium">12</span> clients
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                Précédent
                            </a>
                            <a href="#" class="bg-blue-50 border-blue-500 text-blue-600 relative inline-flex items-center px-4 py-2 border text-sm font-medium">1</a>
                            <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">2</a>
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                Suivant
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
</div>
   <script type="module" src="./dist/services/listerClient.js">
    
   </script>

</body>
</html>