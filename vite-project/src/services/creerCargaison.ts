import { Cargaison } from "../models/Cargaison.js";
import { Etat_avancement } from "../models/Etat_avancement.js";
import { Etat_globale } from "../models/Etat_globale.js";
import { creerCargaison, getCargaison } from "../server.js";
import { setUser } from "../userStore.js";

function genererCodeCargaison(): string {
    const date = new Date();
    const yyyymmdd = date.toISOString().slice(0, 10).replace(/-/g, ""); 
    const random = Math.random().toString(36).substring(2, 7).toUpperCase();
    return `CG-${yyyymmdd}-${random}`;
}

// Récupération du formulaire et des inputs
const form = document.querySelector("form") as HTMLFormElement;
const code = document.getElementById("code") as HTMLInputElement;
const type = document.getElementById("type") as HTMLSelectElement;
const lieuD = document.getElementById("lieuD") as HTMLInputElement;
const lieuA = document.getElementById("lieuA") as HTMLInputElement;
const dateDepart = document.getElementById("datee") as HTMLInputElement;
const dateArrivee = document.getElementById("date") as HTMLInputElement;
const poids = document.getElementById("poids") as HTMLInputElement;
const distance = document.getElementById("number") as HTMLInputElement;

const errorType = document.createElement("div");
errorType.classList.add("text-red-500", "hidden");
type.parentElement?.appendChild(errorType);

const errorLieu = document.createElement("div");
errorLieu.classList.add("text-red-500", "hidden");
lieuD.parentElement?.appendChild(errorLieu);

document.addEventListener("DOMContentLoaded", () => {
    code.value = genererCodeCargaison();
});

form.addEventListener("submit", async (event) => {
    event.preventDefault();

    const inputCode = code.value.trim();
    const inputType = type.value.trim();
    const inputLieuD = lieuD.value.trim();
    const inputLieuA = lieuA.value.trim();
    const inputDateDepart = dateDepart.value.trim();
    const inputDateArrivee = dateArrivee.value.trim();
    const inputPoids = poids.value.trim();
    const inputDistance = distance.value.trim();

    let hasError = false;
    errorType.classList.add("hidden");
    errorLieu.classList.add("hidden");

    if (!inputType) {
        errorType.textContent = "Le type de cargaison est requis.";
        errorType.classList.remove("hidden");
        hasError = true;
    }
    if (!inputLieuD || !inputLieuA) {
        errorLieu.textContent = "Les lieux de départ et d'arrivée sont requis.";
        errorLieu.classList.remove("hidden");
        hasError = true;
    }
    if (hasError) return;

    const cargaisons = await getCargaison();

    try {
        const cargaison = await creerCargaison({
            id: cargaisons.length + 1,
            numero: inputCode,
            typeCargaison: inputType,
            lieu_depart: inputLieuD,
            lieu_arrive: inputLieuA,
            dateDepart: inputDateDepart,
            typeAvancement: Etat_avancement.EnCours,
            dateArrivee: inputDateArrivee,
            typeGlobale: Etat_globale.Ouvert,
            poidsMax: parseFloat(inputPoids),
            distance: parseFloat(inputDistance),
        });

        if (cargaison) {
            console.log("Cargaison créée :", cargaison);
            setUser(cargaison);
            window.location.href = "/tableaubord";
        } else {
            alert("Erreur lors de la création de la cargaison.");
        }
    } catch (error) {
        console.error("Erreur API :", error);
        alert("Impossible de créer la cargaison.");
    }
});
