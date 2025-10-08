import { CargaisonType } from "../models/CargaisonType.js";
import { Colis } from "../models/Colis.js";
import { ColisType } from "../models/ColisType.js";
import { EtatColis } from "../models/EtatColis.js";
import { creerColis, getColis } from "../server.js";
import { coliscar } from "../services/cargoColis.js";

function genererCodeColis(): string {
    const date = new Date();
    const yyyymmdd = date.toISOString().slice(0, 10).replace(/-/g, ""); 
    const random = Math.random().toString(36).substring(2, 7).toUpperCase(); 
    return `COL${yyyymmdd}${random}`;
}

function genererIdUnique(): number {
    return Date.now() + Math.floor(Math.random() * 1000);
}

const form = document.querySelector("form") as HTMLFormElement;

const nomInput = document.getElementById('nom') as HTMLInputElement;
const prenomInput = document.getElementById('prenom') as HTMLInputElement;
const telephoneInput = document.getElementById('tel') as HTMLInputElement;
const emailInput = document.getElementById('mail') as HTMLInputElement;
const adresseInput = document.getElementById('adresse') as HTMLTextAreaElement;

// Éléments du formulaire - Destinataire
const destNomInput = document.getElementById('dest_nom') as HTMLInputElement;
const destPrenomInput = document.getElementById('dest_prenom') as HTMLInputElement;
const destTelephoneInput = document.getElementById('dest_tel') as HTMLInputElement;
const destEmailInput = document.getElementById('dest_mail') as HTMLInputElement;
const destAdresseInput = document.getElementById('dest_adresse') as HTMLTextAreaElement;

// Éléments du formulaire - Colis
const nombreColis = document.getElementById("nbr") as HTMLInputElement;
const poidsColis = document.getElementById("poid") as HTMLInputElement;
const typeCargaison = document.getElementById("typeC") as HTMLSelectElement;
const typeProduit = document.getElementById("typeP") as HTMLSelectElement;
const toxiciteInput = document.getElementById("toxicite") as HTMLInputElement;
const libelleInput = document.getElementById("libelle") as HTMLTextAreaElement;
const cargaisonDispo = document.getElementById("cargodisp") as HTMLSelectElement;
const dateExpeditionInput = document.getElementById("dateExpedition") as HTMLInputElement;
const dateArriveeInput = document.getElementById("dateArrivee") as HTMLInputElement;

const createErrorMessage = (parent: HTMLElement, id: string): HTMLDivElement => {
    const errorDiv = document.createElement("div");
    errorDiv.classList.add("text-red-500", "text-sm", "mt-1", "hidden");
    errorDiv.id = id;
    parent.appendChild(errorDiv);
    return errorDiv;
};

const errorNom = createErrorMessage(nomInput.parentElement!, "error-nom");
const errorPrenom = createErrorMessage(prenomInput.parentElement!, "error-prenom");
const errorTelephone = createErrorMessage(telephoneInput.parentElement!, "error-telephone");
const errorAdresse = createErrorMessage(adresseInput.parentElement!, "error-adresse");

const errorDestNom = createErrorMessage(destNomInput.parentElement!, "error-dest-nom");
const errorDestPrenom = createErrorMessage(destPrenomInput.parentElement!, "error-dest-prenom");
const errorDestTelephone = createErrorMessage(destTelephoneInput.parentElement!, "error-dest-telephone");
const errorDestAdresse = createErrorMessage(destAdresseInput.parentElement!, "error-dest-adresse");

const errorNombre = createErrorMessage(nombreColis.parentElement!, "error-nombre");
const errorPoids = createErrorMessage(poidsColis.parentElement!, "error-poids");
const errorTypeCargaison = createErrorMessage(typeCargaison.parentElement!, "error-type-cargaison");
const errorTypeProduit = createErrorMessage(typeProduit.parentElement!, "error-type-produit");
const errorLibelle = createErrorMessage(libelleInput.parentElement!, "error-libelle");
// const errorCargaisonDest = createErrorMessage(cargaisonDispo.parentElement!, "error-cargaison-dest");
const errorDateExpedition = createErrorMessage(dateExpeditionInput.parentElement!, "error-date-expedition");
const errorDateArrivee = createErrorMessage(dateArriveeInput.parentElement!, "error-date-arrivee");
const errorToxicite = createErrorMessage(toxiciteInput.parentElement!, "error-toxicite");

const hideAllErrors = (): void => {
    [errorNom, errorPrenom, errorTelephone, errorAdresse,
     errorDestNom, errorDestPrenom, errorDestTelephone, errorDestAdresse,
     errorNombre, errorPoids, errorTypeCargaison, errorTypeProduit, 
     errorLibelle, errorDateExpedition, errorDateArrivee, errorToxicite].forEach(error => {
        error.classList.add("hidden");
    });
};

const showError = (errorElement: HTMLDivElement, message: string): void => {
    errorElement.textContent = message;
    errorElement.classList.remove("hidden");
};

const gererRestrictionProduitsChimiques = (): void => {
    if (typeProduit.value === "CHIMIQUE") {
        typeCargaison.value = "MARITIME";
        
        Array.from(typeCargaison.options).forEach(option => {
            if (option.value !== "MARITIME" && option.value !== "") {
                option.disabled = true;
                option.style.color = "#999";
            } else {
                option.disabled = false;
                option.style.color = "";
            }
        });
        
        const infoMessage = typeCargaison.parentElement?.querySelector(".info-chimique");
        if (!infoMessage) {
            const infoDiv = document.createElement("div");
            infoDiv.classList.add("text-blue-600", "text-sm", "mt-1", "info-chimique");
            infoDiv.textContent = "ATTENTION ! Les produits chimiques ne peuvent être transportés que par voie maritime pour des raisons de sécurité.";
            typeCargaison.parentElement?.appendChild(infoDiv);
        }
        
        updatePrice();
    } else {
        Array.from(typeCargaison.options).forEach(option => {
            option.disabled = false;
            option.style.color = "";
        });
        
        const infoMessage = typeCargaison.parentElement?.querySelector(".info-chimique");
        if (infoMessage) {
            infoMessage.remove();
        }
    }
};

const validateForm = (): boolean => {
    let hasError = false;
    hideAllErrors();

    if (!nomInput.value.trim()) {
        showError(errorNom, "Le nom de l'expéditeur est requis.");
        hasError = true;
    }

    if (!prenomInput.value.trim()) {
        showError(errorPrenom, "Le prénom de l'expéditeur est requis.");
        hasError = true;
    }

    if (!telephoneInput.value.trim()) {
        showError(errorTelephone, "Le téléphone de l'expéditeur est requis.");
        hasError = true;
    }

    if (!adresseInput.value.trim()) {
        showError(errorAdresse, "L'adresse de l'expéditeur est requise.");
        hasError = true;
    }

    if (!destNomInput.value.trim()) {
        showError(errorDestNom, "Le nom du destinataire est requis.");
        hasError = true;
    }

    if (!destPrenomInput.value.trim()) {
        showError(errorDestPrenom, "Le prénom du destinataire est requis.");
        hasError = true;
    }

    if (!destTelephoneInput.value.trim()) {
        showError(errorDestTelephone, "Le téléphone du destinataire est requis.");
        hasError = true;
    }

    if (!destAdresseInput.value.trim()) {
        showError(errorDestAdresse, "L'adresse du destinataire est requise.");
        hasError = true;
    }

    const nombre = parseInt(nombreColis.value);
    if (!nombre || nombre < 1) {
        showError(errorNombre, "Le nombre de colis doit être au moins 1.");
        hasError = true;
    }

    const poids = parseFloat(poidsColis.value);
    if (!poids || poids <= 0) {
        showError(errorPoids, "Le poids doit être supérieur à 0.");
        hasError = true;
    }

    if (!typeCargaison.value) {
        showError(errorTypeCargaison, "Le type de cargaison est requis.");
        hasError = true;
    }

    if (!typeProduit.value.trim()) {
        showError(errorTypeProduit, "Le type de produit est requis.");
        hasError = true;
    }

    if (typeProduit.value === "CHIMIQUE" && typeCargaison.value !== "MARITIME") {
        showError(errorTypeCargaison, "Les produits chimiques ne peuvent être transportés que par voie maritime pour des raisons de sécurité.");
        hasError = true;
    }

    if (!libelleInput.value.trim()) {
        showError(errorLibelle, "La description du contenu est requise.");
        hasError = true;
    }

    // if (!cargaisonDispo.value) {
    //     showError(errorCargaisonDest, "La cargaison de destination est requise.");
    //     hasError = true;
    // }

    if (!dateExpeditionInput.value) {
        showError(errorDateExpedition, "La date d'expédition est requise.");
        hasError = true;
    }

    if (!dateArriveeInput.value) {
        showError(errorDateArrivee, "La date d'arrivée est requise.");
        hasError = true;
    }

    if (typeProduit.value === "CHIMIQUE") {
        const toxicite = parseInt(toxiciteInput.value);
        if (isNaN(toxicite) || toxicite < 0 || toxicite > 10) {
            showError(errorToxicite, "Le degré de toxicité doit être entre 0 et 10.");
            hasError = true;
        }
    }

    if (dateExpeditionInput.value && dateArriveeInput.value) {
        const dateExp = new Date(dateExpeditionInput.value);
        const dateArr = new Date(dateArriveeInput.value);
        
        if (dateArr <= dateExp) {
            showError(errorDateArrivee, "La date d'arrivée doit être postérieure à la date d'expédition.");
            hasError = true;
        }
    }

    return !hasError;
};

const convertToCargaisonType = (typeString: string): CargaisonType => {
    switch (typeString.toUpperCase()) {
        case 'MARITIME':
            return CargaisonType.Maritime;
        case 'AERIENNE':
            return CargaisonType.Aerienne;
        case 'ROUTIERE':
            return CargaisonType.Routiere;
        default:
            return CargaisonType.Maritime; 
    }
};

const calculerPrix = (): number => {
    const poids = parseFloat(poidsColis.value) || 0;
    const nombre = parseInt(nombreColis.value) || 1;
    const typeCargaisonValue = typeCargaison.value;
    const typeProduitValue = typeProduit.value;
    const toxicite = typeProduitValue === "CHIMIQUE" ? parseInt(toxiciteInput.value) || 1 : 1;
    
    const distanceKm = 1000; 
    
    let tarifParKgParKm = 0;
    let autresFrais = 0;
    
    switch (typeProduitValue) {
        case 'ALIMENTAIRE':
            switch (typeCargaisonValue) {
                case 'ROUTIERE':
                    tarifParKgParKm = 100;
                    break;
                case 'MARITIME':
                    tarifParKgParKm = 90;
                    autresFrais = 5000; 
                    break;
                case 'AERIENNE':
                    tarifParKgParKm = 300;
                    break;
            }
            break;
            
        case 'CHIMIQUE':
            if (typeCargaisonValue === 'MARITIME') {
                tarifParKgParKm = 500 * toxicite;
                autresFrais = 10000; 
            }
            break;
            
        case 'MATERIEL':
            switch (typeCargaisonValue) {
                case 'ROUTIERE':
                    tarifParKgParKm = 200;
                    break;
                case 'MARITIME':
                    tarifParKgParKm = 400;
                    break;
                case 'AERIENNE':
                    tarifParKgParKm = 1000;
                    break;
            }
            break;
            
        default:
            switch (typeCargaisonValue) {
                case 'MARITIME':
                    tarifParKgParKm = 90;
                    break;
                case 'AERIENNE':
                    tarifParKgParKm = 300;
                    break;
                case 'ROUTIERE':
                    tarifParKgParKm = 100;
                    break;
            }
    }
    
    const prixCalcule = (poids * tarifParKgParKm * distanceKm * nombre) + autresFrais;
    const prixMinimum = 10000;
    return Math.max(prixCalcule, prixMinimum);
};

const updatePrice = (): void => {
    const prixFinal = calculerPrix();
    const poids = parseFloat(poidsColis.value) || 0;
    const nombre = parseInt(nombreColis.value) || 1;
    const typeCargaisonValue = typeCargaison.value;
    const typeProduitValue = typeProduit.value;
    const toxicite = typeProduitValue === "CHIMIQUE" ? parseInt(toxiciteInput.value) || 1 : 1;
    
    const distanceKm = 1000;
    
    let tarifParKgParKm = 0;
    let autresFrais = 0;
    
    switch (typeProduitValue) {
        case 'ALIMENTAIRE':
            switch (typeCargaisonValue) {
                case 'ROUTIERE':
                    tarifParKgParKm = 100;
                    break;
                case 'MARITIME':
                    tarifParKgParKm = 90;
                    autresFrais = 5000;
                    break;
                case 'AERIENNE':
                    tarifParKgParKm = 300;
                    break;
            }
            break;
            
        case 'CHIMIQUE':
            if (typeCargaisonValue === 'MARITIME') {
                tarifParKgParKm = 500 * toxicite;
                autresFrais = 10000;
            }
            break;
            
        case 'MATERIEL':
            switch (typeCargaisonValue) {
                case 'ROUTIERE':
                    tarifParKgParKm = 200;
                    break;
                case 'MARITIME':
                    tarifParKgParKm = 400;
                    break;
                case 'AERIENNE':
                    tarifParKgParKm = 1000;
                    break;
            }
            break;
            
        default:
            switch (typeCargaisonValue) {
                case 'MARITIME':
                    tarifParKgParKm = 90;
                    break;
                case 'AERIENNE':
                    tarifParKgParKm = 300;
                    break;
                case 'ROUTIERE':
                    tarifParKgParKm = 100;
                    break;
            }
    }
    
    const prixCalcule = (poids * tarifParKgParKm * distanceKm * nombre) + autresFrais;
    const prixMinimum = 10000;
    
    const prixCalculeElement = document.getElementById("prix-calcule");
    const totalElement = document.getElementById("prix-total");
    const detailsElement = document.getElementById("prix-details");
    
    if (prixCalculeElement) prixCalculeElement.textContent = `${prixCalcule.toLocaleString()} FCFA`;
    if (totalElement) totalElement.textContent = `${prixFinal.toLocaleString()} FCFA`;
    
    // Affichage des détails de calcul (optionnel)
    if (detailsElement) {
        let details = `${poids}kg × ${tarifParKgParKm}FCFA/kg/km × ${distanceKm}km × ${nombre} colis`;
        if (autresFrais > 0) {
            details += ` + ${autresFrais}FCFA (frais additionnels)`;
        }
        if (typeProduitValue === "CHIMIQUE") {
            details += ` (toxicité: ${toxicite})`;
        }
        detailsElement.textContent = details;
    }
};

document.addEventListener("DOMContentLoaded", () => {
    console.log("Page chargée - Prêt pour la création de colis");
    
    gererRestrictionProduitsChimiques();
    updatePrice();
    coliscar();
});

typeProduit.addEventListener('change', () => {
    gererRestrictionProduitsChimiques();
    
    const toxiciteContainer = document.getElementById("toxicite-container");
    if (typeProduit.value === "CHIMIQUE") {
        toxiciteContainer?.classList.remove("hidden");
    } else {
        toxiciteContainer?.classList.add("hidden");
        toxiciteInput.value = "0"; 
    }
});

typeCargaison.addEventListener('change', () => {
    if (typeProduit.value === "CHIMIQUE" && typeCargaison.value !== "MARITIME") {
        typeCargaison.value = "MARITIME";
        alert("Les produits chimiques ne peuvent être transportés que par voie maritime pour des raisons de sécurité.");
    }
    updatePrice();
});

form.addEventListener("submit", async (event) => {
    event.preventDefault();

    if (!validateForm()) {
        return;
    }

    const codeColis = genererCodeColis();
    const idColis = genererIdUnique();

    const inputNom = nomInput.value.trim();
    const inputPrenom = prenomInput.value.trim();
    const inputTelephone = telephoneInput.value.trim();
    const inputEmail = emailInput.value.trim();
    const inputAdresse = adresseInput.value.trim();

    const inputDestNom = destNomInput.value.trim();
    const inputDestPrenom = destPrenomInput.value.trim();
    const inputDestTelephone = destTelephoneInput.value.trim();
    const inputDestEmail = destEmailInput.value.trim();
    const inputDestAdresse = destAdresseInput.value.trim();

    const inputNombre = parseInt(nombreColis.value);
    const inputPoids = parseFloat(poidsColis.value);
    const inputTypeCargaison = convertToCargaisonType(typeCargaison.value);
    const inputTypeProduit = typeProduit.value.trim();
    const inputLibelle = libelleInput.value.trim();
    const inputCargaisonDest = cargaisonDispo.value.trim();
    const inputDateExpedition = dateExpeditionInput.value;
    const inputDateArrivee = dateArriveeInput.value;
    const inputToxicite = typeProduit.value === "CHIMIQUE" ? parseInt(toxiciteInput.value) || 0 : 0;

    const prixCalcule = calculerPrix();

    const colis = await getColis();


    try {
        const nouveauColis = {
            id: colis.length + 1,
            code: codeColis,
            libelle: inputLibelle,
            nombre_colis: inputNombre,
            dateExpedition: inputDateExpedition + "T08:00:00Z", // Format ISO avec heure
            dateArrivee: inputDateArrivee + "T18:00:00Z", // Format ISO avec heure
            degreToxicite: inputToxicite,
            poids: inputPoids,
            typeColis: inputTypeProduit,
            typeCargaison: inputTypeCargaison,
            etatColis: "EN_ATTENTE", // État initial
            cargaisonNumero: inputCargaisonDest,
            prix: prixCalcule,
            expediteur: {
                nom: inputNom,
                prenom: inputPrenom,
                telephone: inputTelephone,
                adresse: inputAdresse,
                email: inputEmail
            },
            destinataire: {
                nom: inputDestNom,
                prenom: inputDestPrenom,
                telephone: inputDestTelephone,
                adresse: inputDestAdresse,
                email: inputDestEmail
            }
        };

        console.log("Données du colis à créer:", nouveauColis);

        const colisCreated = await creerColis(nouveauColis);

        if (colisCreated) {
            console.log("Colis créé avec succès :", colisCreated);
            
            // Notification de succès avec plus de détails
            alert(`Colis créé avec succès !
                Code: ${codeColis}
                Expéditeur: ${inputPrenom} ${inputNom}
                Destinataire: ${inputDestPrenom} ${inputDestNom}
                Prix: ${prixCalcule.toLocaleString()} FCFA`);
            
            // Réinitialisation du formulaire
            form.reset();
            nombreColis.value = "1";
            
            // Réinitialiser les dates
            const today = new Date();
            const nextWeek = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000);
            dateExpeditionInput.value = today.toISOString().split('T')[0];
            dateArriveeInput.value = nextWeek.toISOString().split('T')[0];
            
            // Masquer le champ toxicité
            document.getElementById("toxicite-container")?.classList.add("hidden");
            
            // Réinitialiser les restrictions de cargaison
            Array.from(typeCargaison.options).forEach(option => {
                option.disabled = false;
                option.style.color = "";
            });
            
            // Supprimer le message informatif s'il existe
            const infoMessage = typeCargaison.parentElement?.querySelector(".info-chimique");
            if (infoMessage) {
                infoMessage.remove();
            }
            
            // Redirection
            window.location.href = "/tableaubord";
            
        } else {
            throw new Error("Erreur lors de la création du colis");
        }
    } catch (error) {
        console.error("Erreur lors de la création du colis :", error);
        alert("Impossible de créer le colis. Veuillez vérifier les informations saisies et réessayer.");
    }
    
});


// Écouteurs d'événements pour le calcul du prix
[poidsColis, nombreColis, typeCargaison, typeProduit, toxiciteInput].forEach(input => {
    input.addEventListener('input', updatePrice);
    input.addEventListener('change', updatePrice);
});