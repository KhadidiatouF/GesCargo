import { Cargaison } from "../models/Cargaison.js";
import { CargaisonType } from "../models/CargaisonType";
import { Colis } from "../models/Colis";
import { Etat_avancement } from "../models/Etat_avancement";
import { Etat_globale } from "../models/Etat_globale";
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
export async function afficherCargaison() {
    const table = document.getElementById ('listeCargo') as HTMLDivElement; 

    const cargaison : cargaison[] = await getCargaison();

    const getIcone = (typeCargaison: string): string =>{

        switch (typeCargaison) {
            case "AERIENNE":
                return "fa-solid fa-plane text-blue-500";
            case "MARITIME":
                return "fa-solid fa-ship text-purple-500";
            case "ROUTIERE":
                return "fa-solid fa-truck text-green-500";
            default:
                return "fa-solid fa-plane";
        }
    }

    const getColor =(typeAvancement: string): string =>{
        switch (typeAvancement) {
            case "ENCOURS":
                return "bg-blue-100 text-blue-800 ";
            case "ENATTENTE":
                return "bg-orange-100 text-orange-800 ";
            case "RECUPERE":
                return "bg-green-100 text-green-800 ";
            case "PERDU":
                return "bg-red-100 text-red-800 ";
            case "ARCHIVE":
                return "bg-yellow-100 text-yellow-800 ";
            case "ARRIVE":
                return "bg-green-100 text-green-400 ";
            default:
                return "bg-purple-100 text-purple-800 ";
        }
    }

    const getStatut =(typeGlobale: string): string =>{
        switch (typeGlobale) {
            case "FERMER":
                return " bg-red-100 text-red-800";
            case "OUVERT":
                return " bg-green-100 text-green-800";
            default:
                return "bg-gray-100 text-gray-800 ";
        }
    }
    cargaison.forEach(cargo => {
        table.innerHTML +=`
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap font-medium text-blue-600">${cargo.numero}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="flex items-center">
                        <i class="${getIcone(cargo.typeCargaison)} mr-2"></i>
                       ${cargo.typeCargaison}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${cargo.lieu_depart}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${cargo.lieu_arrive}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs font-medium ${getColor(cargo.typeAvancement)} rounded-full">${cargo.typeAvancement}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs font-medium ${getStatut(cargo.typeGlobale)} rounded-full">${cargo.typeGlobale}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button class="text-blue-600 hover:text-blue-900 mr-3">Voir</button>
                    <button class="text-green-600 hover:text-green-900">Modifier</button>
                </td>
            </tr>
                            
        `  
    });
}