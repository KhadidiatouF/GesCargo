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
                <a href="#dashboard" class="sidebar-item active flex items-center px-4 py-3 text-white rounded-lg">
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
                <a href="#clients" class="sidebar-item flex items-center px-4 py-3 text-gray-200 rounded-lg">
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
                <img class="h-10 w-10 rounded-full" src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiM2NjdlZWEiLz4KPHN2ZyB4PSIxMCIgeT0iMTAiIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJ3aGl0ZSI+CjxwYXRoIGQ9Ik0xMiAxMmMyLjIxIDAgNC0xLjc5IDQtNHMtMS43OS00LTQtNC00IDEuNzktNCA0IDEuNzkgNCA0IDR6bTAgMmMtMi42NyAwLTggMS4zNC04IDR2MmgxNnYtMmMwLTIuNjYtNS4zMy00LTgtNHoiLz4KPC9zdmc+CjwvYWN0Zz4KPC9zdmc+" alt="Profile">
                <div class="ml-3 flex-1">
                    <p class="text-white text-sm font-medium">Milaya</p>
                    <p class="text-gray-300 text-xs">Administrateur</p>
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

        <?php echo $containeForLayout; ?>
    
              
</body>
</html>