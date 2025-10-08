

import { CargaisonType } from "./models/CargaisonType";
import { ColisType } from "./models/ColisType";
import { Etat_avancement } from "./models/Etat_avancement";
import { EtatColis } from "./models/EtatColis";
import { Gerant } from "./models/Gerant";
import { coliscar } from "./services/cargoColis";
import { afficherCargaison } from "./services/listerCargaison.js";
export {};


interface Coordonnees {
    ville: string;
    latitude?: number;
    longitude?: number;
}

interface Trajet {
    depart: Coordonnees;
    arrivee: Coordonnees;
}

interface Cargaison {
    numero: string;
    type: 'maritime' | 'aerienne' | 'terrestre';
    poidsMax: number;
    trajet: Trajet;
    prix: number;
    etatAvancement: 'en_attente' | 'en_cours' | 'arrive';
    etatGlobal: 'ouverte' | 'fermee';
    dateCreation: string;
    dateDepart?: string;
    dateArriveeEstimee?: string;
}

interface Personne {
    nom: string;
    prenom: string;
    telephone: string;
    adresse: string;
    email?: string;
}

interface Colis {
    code: string;
    expediteur: Personne;
    destinataire?: Personne;
    poids: number;
    prix: number;
    etat: 'en_attente' | 'en_cours' | 'arrive';
    typeCargaison: string;
    cargaisonNumero: string;
    joursRestants?: number;
    dateCreation?: string;
}

type NotificationType = 'success' | 'error' | 'warning' | 'info';
type ModalType = 'newCargo' | 'newPackage' | 'searchPackage';

let cargaisons: Cargaison[] = [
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

let colis: Colis[] = [
    {
        code: "COL170525001234",
        expediteur: {
            nom: "Diop", 
            prenom: "Mamadou",
            telephone: "+221771234567",
            adresse: "Plateau, Dakar",
            email: "mamadou.diop@email.com"
        },
        destinataire: {
            nom: "Martin", 
            prenom: "Jean", 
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
            nom: "Ba", 
            prenom: "Fatou",
            telephone: "+221777654321", 
            adresse: "Mermoz, Dakar"
        },
        destinataire: {
            nom: "Smith", 
            prenom: "John",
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

// Global functions - accessible from window
declare global {
    interface Window {
        toggleSidebar: () => void;
        setActiveNav: (event: Event) => void;
        showModal: (modalType: ModalType) => void;
        hideModal: (modalType: ModalType) => void;
        searchPackage: () => void;
        showNotification: (message: string, type?: NotificationType, duration?: number) => void;
        updateDashboardStats: () => void;
        updateCargoTable: () => void;
        updateCargoSelectors: () => void;
        viewCargo: (numeroCargo: string) => void;
        editCargo: (numeroCargo: string) => void;
        handleNewCargoForm: (e: Event) => void;
        handleNewPackageForm: (e: Event) => void;
        showPackageDetails: (packageData: Colis) => void;
        updateClock: () => void;
    }
}

// Sidebar functionality
function toggleSidebar(): void {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    
    if (sidebar && overlay) {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
}

// Navigation active state
function setActiveNav(event: Event): void {
    document.querySelectorAll('.sidebar-item').forEach(item => {
        item.classList.remove('active');
    });

    (event.currentTarget as HTMLElement).classList.add('active');
}


// Modal Functions
function showModal(modalType: ModalType): void {
    const modal = document.getElementById(modalType + 'Modal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

function hideModal(modalType: ModalType): void {
    const modal = document.getElementById(modalType + 'Modal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

// Enhanced notification system with different types
function showNotification(message: string, type: NotificationType = 'success', duration: number = 4000): void {
    const notification = document.createElement('div');
    const colors: Record<NotificationType, string> = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500',
        info: 'bg-blue-500'
    };
    
    const icons: Record<NotificationType, string> = {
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
    
    setTimeout((): void => {
        notification.style.opacity = '1';
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    setTimeout((): void => {
        if (document.body.contains(notification)) {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout((): void => {
                if (document.body.contains(notification)) {
                    document.body.removeChild(notification);
                }
            }, 300);
        }
    }, duration);
}

function searchPackage(): void {
    const searchInput = document.getElementById('searchPackageInput') as HTMLInputElement;
    const code = searchInput?.value.trim();
    
    if (!code) {
        showNotification('Veuillez entrer un code de colis', 'warning');
        return;
    }

    const foundPackage: Colis | undefined = colis.find((c: Colis) => 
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

function showPackageDetails(packageData: Colis): void {
    const modal = document.createElement('div');
    modal.id = 'packageDetailsModal';
    modal.className = 'fixed inset-0 bg-gray-600 bg-opacity-50 z-50';
    
    const getStatusColor = (etat: string): string => {
        switch (etat) {
            case 'en_cours': return 'green';
            case 'arrive': return 'blue';
            default: return 'yellow';
        }
    };
    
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
                            <p><strong>État:</strong> <span class="px-2 py-1 text-xs font-medium bg-${getStatusColor(packageData.etat)}-100 text-${getStatusColor(packageData.etat)}-800 rounded-full">${packageData.etat}</span></p>
                            <p><strong>Prix:</strong> ${packageData.prix.toLocaleString()} FCFA</p>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900 mb-2">Expéditeur</h4>
                            <p><strong>Nom:</strong> ${packageData.expediteur.prenom} ${packageData.expediteur.nom}</p>
                            <p><strong>Téléphone:</strong> ${packageData.expediteur.telephone}</p>
                            <p><strong>Adresse:</strong> ${packageData.expediteur.adresse}</p>
                        </div>
                    </div>
                    ${packageData.destinataire ? `
                    <div>
                        <h4 class="font-medium text-gray-900 mb-2">Destinataire</h4>
                        <p><strong>Nom:</strong> ${packageData.destinataire.prenom} ${packageData.destinataire.nom}</p>
                        <p><strong>Téléphone:</strong> ${packageData.destinataire.telephone}</p>
                        <p><strong>Adresse:</strong> ${packageData.destinataire.adresse}</p>
                    </div>
                    ` : ''}
                </div>
                
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                    <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Fermer</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
}

function updateDashboardStats(): void {
    const activeCargo: number = cargaisons.filter((c: Cargaison) => c.etatGlobal === 'ouverte').length;
    const activePackages: number = colis.filter((c: Colis) => c.etat === 'en_cours').length;
    const pendingPackages: number = colis.filter((c: Colis) => c.etat === 'en_attente').length;
    const monthlyRevenue: number = cargaisons.reduce((sum: number, c: Cargaison) => sum + c.prix, 0);

    const statsElements = document.querySelectorAll('.text-2xl.font-bold.text-gray-900');
    if (statsElements[0]) (statsElements[0] as HTMLElement).textContent = activeCargo.toString();
    if (statsElements[1]) (statsElements[1] as HTMLElement).textContent = activePackages.toString();
    if (statsElements[2]) (statsElements[2] as HTMLElement).textContent = pendingPackages.toString();
    if (statsElements[3]) (statsElements[3] as HTMLElement).textContent = `${(monthlyRevenue / 1000000).toFixed(1)}M FCFA`;
}

function updateCargoTable(): void {
    const tbody = document.querySelector('tbody');
    if (!tbody) return;

    const getCargoIcon = (type: string): string => {
        switch (type) {
            case 'maritime': return 'ship';
            case 'aerienne': return 'plane';
            default: return 'truck';
        }
    };

    const getCargoColor = (type: string): string => {
        switch (type) {
            case 'maritime': return 'blue';
            case 'aerienne': return 'purple';
            default: return 'green';
        }
    };

    const getStatusColor = (etat: string): string => {
        switch (etat) {
            case 'en_cours': return 'green';
            case 'en_attente': return 'yellow';
            default: return 'blue';
        }
    };
    //  tbody.innerHTML = cargaisons.slice(-3).map((cargo: Cargaison) => `
    //       <tr class="hover:bg-gray-50">
    //           <td class="px-6 py-4 whitespace-nowrap font-medium text-blue-600">${cargo.numero}</td>
    //           <td class="px-6 py-4 whitespace-nowrap">
    //               <span class="flex items-center">
    //                   <i class="fas fa-${getCargoIcon(cargo.type)} text-${getCargoColor(cargo.type)}-500 mr-2"></i>
    //                   ${cargo.type.charAt(0).toUpperCase() + cargo.type.slice(1)}
    //               </span>
    //           </td>
    //           <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${cargo.trajet.depart.ville}</td>
    //           <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${cargo.trajet.arrivee.ville}</td>
    //           <td class="px-6 py-4 whitespace-nowrap">
    //               <span class="px-2 py-1 text-xs font-medium bg-${getStatusColor(cargo.etatAvancement)}-100 text-${getStatusColor(cargo.etatAvancement)}-800 rounded-full">
    //                   ${cargo.etatAvancement.replace('_', ' ')}
    //               </span>
    //           </td>
    //           <td class="px-6 py-4 whitespace-nowrap">
    //               <span class="px-2 py-1 text-xs font-medium bg-${cargo.etatGlobal === 'ouverte' ? 'green' : 'red'}-100 text-${cargo.etatGlobal === 'ouverte' ? 'green' : 'red'}-800 rounded-full">
    //                   ${cargo.etatGlobal === 'ouverte' ? 'Ouvert' : 'Fermé'}
    //               </span>
    //           </td>
    //           <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
    //               <button onclick="viewCargo('${cargo.numero}')" class="text-blue-600 hover:text-blue-900 mr-3">Voir</button>
    //               <button onclick="editCargo('${cargo.numero}')" class="text-green-600 hover:text-green-900">Modifier</button>
    //           </td>
    //       </tr>
    //   `).join('');
}

// Update cargo selectors in forms
function updateCargoSelectors(): void {
    const selectors = document.querySelectorAll('select[name="cargaison"]') as NodeListOf<HTMLSelectElement>;
    selectors.forEach((select: HTMLSelectElement) => {
        const openCargos: Cargaison[] = cargaisons.filter((c: Cargaison) => c.etatGlobal === 'ouverte');
        select.innerHTML = '<option value="">Sélectionner une cargaison</option>' +
            openCargos.map((c: Cargaison) => 
                `<option value="${c.numero}">${c.numero} - ${c.trajet.depart.ville} → ${c.trajet.arrivee.ville}</option>`
            ).join('');
    });
}

// Cargo management functions
function viewCargo(numeroCargo: string): void {
    const cargo: Cargaison | undefined = cargaisons.find((c: Cargaison) => c.numero === numeroCargo);
    if (cargo) {
        showNotification(`Affichage des détails de ${numeroCargo}`, 'info');
        // Here you would show a detailed view modal
    }
}

function editCargo(numeroCargo: string): void {
    showNotification(`Modification de ${numeroCargo}`, 'info');
    // Here you would open an edit modal
}

// Form handling with validation
function handleNewCargoForm(e: Event): void {
    e.preventDefault();
    const form = e.target as HTMLFormElement;
    const formData = new FormData(form);
    
    // Generate cargo number
    const cargoNumber: string = `CAR${Date.now()}`;
    
    // Validate required fields
    const requiredFields: string[] = ['type', 'poidsMax', 'depart', 'arrivee', 'dateDepart', 'dateArrivee'];
    const missingFields: string[] = requiredFields.filter((field: string) => !formData.get(field));
    
    if (missingFields.length > 0) {
        showNotification('Veuillez remplir tous les champs obligatoires', 'warning');
        return;
    }

    // Create new cargo object
    const newCargo: Cargaison = {
        numero: cargoNumber,
        type: formData.get('type') as 'maritime' | 'aerienne' | 'terrestre',
        poidsMax: parseInt(formData.get('poidsMax') as string),
        trajet: {
            depart: { ville: formData.get('depart') as string },
            arrivee: { ville: formData.get('arrivee') as string }
        },
        prix: 0,
        etatAvancement: "en_attente",
        etatGlobal: "ouverte",
        dateCreation: new Date().toISOString(),
        dateDepart: formData.get('dateDepart') as string,
        dateArriveeEstimee: formData.get('dateArrivee') as string
    };

    // Add to array
    cargaisons.push(newCargo);
    
    // Update UI
    updateDashboardStats();
    updateCargoTable();
    updateCargoSelectors();
    
    showNotification(`Cargaison ${cargoNumber} créée avec succès!`, 'success');
    hideModal('newCargo');
    form.reset();
}

// Package form handler
function handleNewPackageForm(e: Event): void {
    e.preventDefault();
    const form = e.target as HTMLFormElement;
    const formData = new FormData(form);
    
    const packageCode: string = `COL${Date.now()}`;
    
    const newPackage: Colis = {
        code: packageCode,
        expediteur: {
            nom: (formData.get('nom') as string) || '',
            prenom: (formData.get('prenom') as string) || '',
            telephone: (formData.get('telephone') as string) || '',
            adresse: (formData.get('adresse') as string) || '',
            email: (formData.get('email') as string) || undefined
        },
        poids: parseFloat((formData.get('poids') as string)) || 0,
        prix: 10000, // Minimum price for demo
        etat: "en_attente",
        typeCargaison: (formData.get('typeCargaison') as string) || '',
        cargaisonNumero: (formData.get('cargaison') as string) || '',
        dateCreation: new Date().toISOString()
    };

    colis.push(newPackage);
    updateDashboardStats();
    
    showNotification(`Colis ${packageCode} enregistré avec succès!`, 'success');
    hideModal('newPackage');
    form.reset();
}

// Real-time clock
function updateClock(): void {
    const now = new Date();
    const timeString: string = now.toLocaleTimeString('fr-FR');
    const dateString: string = now.toLocaleDateString('fr-FR', {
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

// Expose functions to global scope
window.toggleSidebar = toggleSidebar;
window.setActiveNav = setActiveNav;
window.showModal = showModal;
window.hideModal = hideModal;
window.searchPackage = searchPackage;
window.showNotification = showNotification;
window.updateDashboardStats = updateDashboardStats;
window.updateCargoTable = updateCargoTable;
window.updateCargoSelectors = updateCargoSelectors;
window.viewCargo = viewCargo;
window.editCargo = editCargo;
window.handleNewCargoForm = handleNewCargoForm;
window.handleNewPackageForm = handleNewPackageForm;
window.showPackageDetails = showPackageDetails;
window.updateClock = updateClock;

// Initialize everything when page loads
document.addEventListener('DOMContentLoaded', function(): void {

    // Update stats on load
    updateDashboardStats();
    updateCargoTable();
    updateCargoSelectors();
    
    // Start clock
    updateClock();
    setInterval(updateClock, 1000);
    
    // Add click handlers to navigation items
    document.querySelectorAll('.sidebar-item').forEach((item: Element) => {
        item.addEventListener('click', setActiveNav);
    });

    // Enhanced form submission handlers
    const forms = document.querySelectorAll('form');
    forms.forEach((form: Element) => {
        const formElement = form as HTMLFormElement;
        if (!formElement.hasAttribute('data-handler-added')) {
            formElement.setAttribute('data-handler-added', 'true');
            formElement.addEventListener('submit', function(e: Event): void {
                e.preventDefault();
                
                // Determine form type from modal
                const modal = (e.target as HTMLElement).closest('[id$="Modal"]');
                if (modal) {
                    const modalId: string = modal.id;
                    
                    if (modalId === 'newCargoModal') {
                        handleNewCargoForm(e);
                    } else if (modalId === 'newPackageModal') {
                        handleNewPackageForm(e);
                    }
                }
            });
        }
    });

    // Close modals when clicking outside
    document.addEventListener('click', function(e: Event): void {
        const target = e.target as HTMLElement;
        if (target.classList.contains('bg-opacity-50')) {
            const modals: ModalType[] = ['newCargo', 'newPackage', 'searchPackage'];
            modals.forEach((modal: ModalType) => hideModal(modal));
        }
    });

    // Handle escape key for modals and sidebar
    document.addEventListener('keydown', function(e: KeyboardEvent): void {
        if (e.key === 'Escape') {
            // Close any open modals
            const modals: ModalType[] = ['newCargo', 'newPackage', 'searchPackage'];
            modals.forEach((modal: ModalType) => hideModal(modal));
            
            // Close sidebar on mobile
            if (window.innerWidth < 1024) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebar-overlay');
                if (sidebar && overlay) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                }
            }
        }
    });
    afficherCargaison();

    
});

