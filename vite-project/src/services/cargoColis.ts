import { CargaisonType } from "../models/CargaisonType.js";
import { Colis } from "../models/Colis.js";
import { Etat_avancement } from "../models/Etat_avancement.js";
import { Etat_globale } from "../models/Etat_globale.js";
import { getCargaison } from "../server.js";

 
type cargaison ={
    colis: Colis[];
    distance: number;
    numero: number;
    poids_max: number;
    prix: number;
    lieu_depart: string;
    lieu_arrive: string;
    typeCargaison: CargaisonType;
    typeAvancement:Etat_avancement;
    typeGlobale: Etat_globale;
}
export async function coliscar() {
    const colisSelect = document.getElementById('cargodisp') as HTMLSelectElement;
    const cargaisons: cargaison[] = await getCargaison();
    
    const cargaisonsOuvertes = cargaisons.filter(c => c.typeGlobale === 'OUVERT');
    
    // colisSelect.innerHTML = '<option value="">Sélectionner une cargaison</option>';
    
    cargaisonsOuvertes.forEach(cargo => {
        colisSelect.innerHTML += `
            <option value="${cargo.numero}">${cargo.numero} - ${cargo.lieu_depart} → ${cargo.lieu_arrive} (${cargo.typeCargaison})</option>
        `;
    });
}
// export async function coliscar() {

//     const colis = document.getElementById ('cargodisp') as HTMLSelectElement; 
//     const cargaison : cargaison[] = await getCargaison();

//     cargaison.forEach(cargo => {
//         console.log(cargo);
//         const cargoOuvert: Cargaison[] = cargaison.filter((c: Cargaison) => c.typeGlobale === 'OUVERT');
//         const option = document.createElement('option')
//         // option.value= `<option value="">Sélectionner une cargaison</option>`
//         colis.innerHTML +=`
//             <option value="">${cargo.numero} - ${cargo.lieu_depart} → ${cargo.lieu_arrive}  (${cargo.typeCargaison})</option>              
                            
//         `  
//     });

// }
 
