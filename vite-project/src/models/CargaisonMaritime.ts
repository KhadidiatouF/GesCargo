import { Cargaison } from "./Cargaison.js";
import { CargaisonType } from "./CargaisonType.js";
import { Etat_avancement } from "./Etat_avancement.js";
import { Etat_globale } from "./Etat_globale.js";


export  class CargaisonMaritime extends Cargaison{
  
    constructor(typeCargaison: CargaisonType, typeAvancement: Etat_avancement, typeGlobale: Etat_globale, distance: number, lieu_depart:string, lieu_arrive:string, prix:number, poids_max:number, numero:number  ) {
        
        super(typeCargaison,typeAvancement,typeGlobale,distance,lieu_arrive,lieu_depart,prix,poids_max,numero)

    }
    
   
}