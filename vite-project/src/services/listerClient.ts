import { TypePersonne } from "../models/TypePersonne.js";
import { getCargaison, getClient, getDestinataire } from "../server.js";

type personne ={
    nom: string;
    prenom: string;
    telephone: number;
    adresse: string;
    email: string;
    typePersonne: TypePersonne;
}
export async function afficherClient() {
    const table = document.getElementById ('listeClient') as HTMLDivElement; 

    const clients : personne[] = await getClient();
    const destinataires : personne[] = await getDestinataire();
    const personnes: personne[] = [...clients, ...destinataires];



    const getType = (typePersonne: string): string =>{

        switch (typePersonne) {
            case "CLIENT":
                return "bg-green-100 text-green-800";
            case "DESTINATAIRE":
                return "bg-blue-100 text-blue-800";
            default:
                return "fa-solid fa-plane";
        }
    }

 
    personnes.forEach(client => {
        const initial =  client.prenom.charAt(0).toUpperCase() + client.nom.charAt(0).toUpperCase() ;
        table.innerHTML +=`
                   <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                            <span class="text-white font-medium">${initial}</span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">${client.prenom} ${client.nom}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getType(client.typePersonne)} ">
                                    ${client.typePersonne}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${client.email}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${client.telephone}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">15/01/2024</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-orange-600 hover:text-orange-900 mr-4">Voir</a>
                                <a href="#" class="text-green-600 hover:text-green-900">Modifier</a>
                            </td>
                        </tr>
                            
        `  
    });
}


document.addEventListener("DOMContentLoaded", () => {
    console.log("Page chargée - Prêt pour la création de colis");
    
    afficherClient()
});