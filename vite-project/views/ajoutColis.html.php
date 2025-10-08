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
                <!-- <img class="" src="" alt="Profile"> -->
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
                    <h1 class="text-xl font-semibold text-gray-900 lg:hidden">Nouveau Colis</h1>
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

        <div id="newPackageModal" class="p-6">
            <div class="flex items-center justify-center min-h-screen">
                <div class="bg-white rounded-xl shadow-xl max-w-6xl w-full max-h-[90vh] overflow-y-auto">
                    <form class="p-8 space-y-8">
                        <!-- Informations de l'expéditeur -->
                         <div class="flex justify-between items-center">
                            <h2 class="text-2xl font-bold text-gray-900">Nouveau Colis</h2>
                            <button type="button" onclick="simulateData()" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors shadow-lg">
                                <i class="fas fa-flask mr-2"></i>
                                Simulation de données
                            </button>
                        </div>
                        <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                            <h4 class="text-lg font-semibold text-blue-900 mb-6 flex items-center">
                                <i class="fas fa-user mr-3 text-blue-600"></i>
                                Informations de l'expéditeur
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom <span class="text-red-600">*</span></label>
                                    <input id="nom" type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" >
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Prénom <span class="text-red-600">*</span></label>
                                    <input id="prenom" type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" >
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone <span class="text-red-600">*</span></label>
                                    <input id="tel" type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="+221XXXXXXXXX" >
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input id="mail" type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                            </div>
                            <div class="mt-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Adresse <span class="text-red-600">*</span></label>
                                <textarea id="adresse" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" rows="3" ></textarea>
                            </div>
                        </div>

                        <!-- Informations du destinataire -->
                        <div class="bg-green-50 p-6 rounded-lg border border-green-200">
                            <h4 class="text-lg font-semibold text-green-900 mb-6 flex items-center">
                                <i class="fas fa-map-marker-alt mr-3 text-green-600"></i>
                                Informations du destinataire
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom <span class="text-red-600">*</span></label>
                                    <input id="dest_nom" type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" >
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Prénom <span class="text-red-600">*</span></label>
                                    <input id="dest_prenom" type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" >
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone <span class="text-red-600">*</span></label>
                                    <input id="dest_tel" type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="+33XXXXXXXXX" >
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input id="dest_mail" type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                </div>
                            </div>
                            <div class="mt-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Adresse <span class="text-red-600">*</span></label>
                                <textarea id="dest_adresse" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" rows="3" ></textarea>
                            </div>
                        </div>

                        <!-- Informations du colis -->
                        <div class="bg-orange-50 p-6 rounded-lg border border-orange-200">
                            <h4 class="text-lg font-semibold text-orange-900 mb-6 flex items-center">
                                <i class="fas fa-box mr-3 text-orange-600"></i>
                                Informations du colis
                            </h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nombre de colis <span class="text-red-600">*</span></label>
                                    <input id="nbr" type="number" min="1" value="1" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent" >
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Poids total (kg) <span class="text-red-600">*</span></label>
                                    <input id="poid" type="number" step="0.1" min="0.1" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent" >
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Type de cargaison <span class="text-red-600">*</span> </label>
                                    <select id="typeC" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent" >
                                        <option value="">Sélectionner</option>
                                        <option value="MARITIME">Maritime</option>
                                        <option value="AERIENNE">Aérienne</option>
                                        <option value="ROUTIERE">Routière</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Type de produit <span class="text-red-600">*</span></label>
                                    <select id="typeP" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent" >
                                        <option value="">Sélectionner</option>
                                        <option value="CHIMIQUE">Chimique</option>
                                        <option value="ALIMENTAIRE">Alimentaire</option>
                                        <option value="MATERIEL INCASSABLE">Matériel incassable</option>
                                        <option value="MATERIEL FRAGILE">Matériel fragile</option>
                                    </select>
                                </div>

                                <div id="toxicite-container" class="hidden">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Degré de toxicité (0-10) <span class="text-red-600">*</span></label>
                                    <input type="number" id="toxicite" min="0" max="10" step="1" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Description du contenu (libellé) <span class="text-red-600">*</span></label>
                                <textarea id="libelle" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent" rows="3" placeholder="Ex: Produits alimentaires - Riz" ></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Date d'expédition <span class="text-red-600">*</span></label>
                                    <input id="dateExpedition" type="date" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent" >
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Date d'arrivée estimée <span class="text-red-600">*</span></label>
                                    <input id="dateArrivee" type="date" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent" >
                                </div>
                            </div>

                            <div id="col">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Cargaison de destination <span class="text-red-600">*</span></label>
                                <select id="cargodisp" class="cargodisp w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent" >
                                     <option value="">Sélectionner une cargaison</option>
                                     <!-- <option value="CAR170525001">CAR170525001 - Dakar → Paris (Maritime)</option>
                                    <option value="CAR170525002">CAR170525002 - Dakar → New York (Aérienne)</option>  -->
                                </select>
                            </div>
                        </div>

                        <!-- Calcul du prix -->
                        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-calculator mr-3 text-gray-600"></i>
                                Calcul du prix
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm mb-4">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Prix calculé:</span>
                                    <span class="font-medium" id="prix-calcule">0 FCFA</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Prix minimum:</span>
                                    <span class="font-medium" id="prix-minimum">10,000 FCFA</span>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-gray-300">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-semibold text-gray-900">Total à payer:</span>
                                    <span class="text-2xl font-bold text-blue-600" id="prix-total">10,000 FCFA</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-end space-x-4 pt-6">
                            <button type="button" onclick="window.history.back()" class="px-6 py-3 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                                <i class="fas fa-times mr-2"></i>
                                Annuler
                            </button>
                            <button type="submit" class="px-6 py-3 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-lg transition-colors shadow-lg">
                                <i class="fas fa-save mr-2"></i>
                                Enregistrer le colis
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- <script type="module" src="./dist/services/cargoColis.js"></script> -->

    <script>
        // Gestion de l'affichage du champ toxicité
        document.getElementById("typeP").addEventListener("change", function() {
            const toxiciteContainer = document.getElementById("toxicite-container");
            const toxiciteInput = document.getElementById("toxicite");
            
            if (this.value === "CHIMIQUE") {
                toxiciteContainer.classList.remove("hidden");
                toxiciteInput.setAttribute("required", "true");
            } else {
                toxiciteContainer.classList.add("hidden");
                toxiciteInput.removeAttribute("required");
                toxiciteInput.value = "0";
            }
        });

        // // Calcul automatique du prix
        // const updatePrice = () => {
        //     const poids = parseFloat(document.getElementById("poid").value) || 0;
        //     const nombre = parseInt(document.getElementById("nbr").value) || 1;
        //     const type = document.getElementById("typeC").value;
            
        //     let tarifParKg = 0;
        //     switch (type) {
        //         case 'MARITIME':
        //             tarifParKg = 500;
        //             break;
        //         case 'AERIENNE':
        //             tarifParKg = 1500;
        //             break;
        //         case 'ROUTIERE':
        //             tarifParKg = 800;
        //             break;
        //     }
            
        //     const prixCalcule = poids * tarifParKg * nombre;
        //     const prixMinimum = 10000;
        //     const prixFinal = Math.max(prixCalcule, prixMinimum);
            
        //     document.getElementById("prix-calcule").textContent = `${prixCalcule.toLocaleString()} FCFA`;
        //     document.getElementById("prix-total").textContent = `${prixFinal.toLocaleString()} FCFA`;
        // };

        // Initialisation des dates
        const initializeDates = () => {
            const today = new Date();
            const nextWeek = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000);
            
            document.getElementById("dateExpedition").value = today.toISOString().split('T')[0];
            document.getElementById("dateArrivee").value = nextWeek.toISOString().split('T')[0];
        };

        // Fonction pour basculer la sidebar (mobile)
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        // Écouteurs d'événements
        document.addEventListener("DOMContentLoaded", () => {
            initializeDates();
            updatePrice();
        });

        // ["poid", "nbr", "typeC"].forEach(id => {
        //     document.getElementById(id).addEventListener('input', updatePrice);
        // });
    </script>

<script>

        // Fonction de simulation des données
        function simulateData() {
            // Données de l'expéditeur
            document.getElementById('nom').value = 'Diallo';
            document.getElementById('prenom').value = 'Amadou';
            document.getElementById('tel').value = '+221771234567';
            document.getElementById('mail').value = 'amadou.diallo@email.com';
            document.getElementById('adresse').value = 'Médina, Rue 15 x 16, Dakar, Sénégal';

            // Données du destinataire
            document.getElementById('dest_nom').value = 'Martin';
            document.getElementById('dest_prenom').value = 'Pierre';
            document.getElementById('dest_tel').value = '+33623456789';
            document.getElementById('dest_mail').value = 'pierre.martin@email.fr';
            document.getElementById('dest_adresse').value = '12 Avenue des Champs Élysées, 75008 Paris, France';

            // Données du colis
            document.getElementById('nbr').value = '3';
            document.getElementById('poid').value = '25.5';
            document.getElementById('typeC').value = 'MARITIME';
            document.getElementById('typeP').value = 'ALIMENTAIRE';
            document.getElementById('libelle').value = 'Produits alimentaires traditionnels sénégalais - Céréales et épices';

            // Dates
            const today = new Date();
            const nextMonth = new Date(today.getTime() + 30 * 24 * 60 * 60 * 1000);
            document.getElementById('dateExpedition').value = today.toISOString().split('T')[0];
            document.getElementById('dateArrivee').value = nextMonth.toISOString().split('T')[0];

            // Cargaison
            document.getElementById('cargodisp').value = 'CAR170525001';

            // Déclencher l'événement change pour recalculer le prix et gérer la toxicité
            document.getElementById('typeP').dispatchEvent(new Event('change'));
            updatePrice();

            // Notification visuelle
            const button = event.target;
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check mr-2"></i>Données simulées !';
            button.classList.remove('bg-purple-600', 'hover:bg-purple-700');
            button.classList.add('bg-green-600', 'hover:bg-green-700');
            
            setTimeout(() => {
                button.innerHTML = originalText;
                button.classList.remove('bg-green-600', 'hover:bg-green-700');
                button.classList.add('bg-purple-600', 'hover:bg-purple-700');
            }, 2000);
        }

        // Gestion de l'affichage du champ toxicité
        document.getElementById("typeP").addEventListener("change", function() {
            const toxiciteContainer = document.getElementById("toxicite-container");
            const toxiciteInput = document.getElementById("toxicite");
            
            if (this.value === "CHIMIQUE") {
                toxiciteContainer.classList.remove("hidden");
                toxiciteInput.setAttribute("required", "true");
            } else {
                toxiciteContainer.classList.add("hidden");
                toxiciteInput.removeAttribute("required");
                toxiciteInput.value = "0";
            }
        });

        // Calcul automatique du prix
        const updatePrice = () => {
            const poids = parseFloat(document.getElementById("poid").value) || 0;
            const nombre = parseInt(document.getElementById("nbr").value) || 1;
            const type = document.getElementById("typeC").value;
            
            let tarifParKg = 0;
            switch (type) {
                case 'MARITIME':
                    tarifParKg = 500;
                    break;
                case 'AERIENNE':
                    tarifParKg = 1500;
                    break;
                case 'ROUTIERE':
                    tarifParKg = 800;
                    break;
            }
            
            const prixCalcule = poids * tarifParKg * nombre;
            const prixMinimum = 10000;
            const prixFinal = Math.max(prixCalcule, prixMinimum);
            
            document.getElementById("prix-calcule").textContent = `${prixCalcule.toLocaleString()} FCFA`;
            document.getElementById("prix-total").textContent = `${prixFinal.toLocaleString()} FCFA`;
        };

        // Initialisation des dates
        const initializeDate = () => {
            const today = new Date();
            const nextWeek = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000);
            
            document.getElementById("dateExpedition").value = today.toISOString().split('T')[0];
            document.getElementById("dateArrivee").value = nextWeek.toISOString().split('T')[0];
        };

        // Fonction pour basculer la sidebar (mobile)
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        // Écouteurs d'événements
        document.addEventListener("DOMContentLoaded", () => {
            initializeDate();
            updatePrice();
        });

        ["poid", "nbr", "typeC"].forEach(id => {
            document.getElementById(id).addEventListener('input', updatePrice);
        });
    </script>
    <script type="module" src="./dist/services/creerColis.js"></script>

    <style>
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
        
        #sidebar-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 40;
            display: none;
        }
        
        #sidebar-overlay:not(.hidden) {
            display: block;
        }
        
        @media (min-width: 1024px) {
            #sidebar-overlay {
                display: none !important;
            }
        }
    </style>
</body>
</html>


