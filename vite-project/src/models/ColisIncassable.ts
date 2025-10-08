// ColisMaterielIncassable.ts
import { Colis } from "./Colis.js";
import { CargaisonType } from "./CargaisonType.js";
import { ColisType } from "./ColisType.js";
import { EtatColis } from "./EtatColis.js";

export class ColisIncassable extends Colis {
    constructor(dateExpedition: string, dateArrivee: string, libelle: string, code: string, 
                typeCargaison: CargaisonType, nombre_colis: number, poids: number, etatColis: EtatColis, message: string) {
        super(dateExpedition, dateArrivee, 0, libelle, code, typeCargaison, nombre_colis, poids, ColisType.MaterielIncassable, etatColis, message);
    }

    info(): string {
        return `Colis Matériel Incassable - Libellé: ${this.getLibelle()}, Poids: ${this.getPoids()}kg, Code: ${this.getCode()}`;
    }

    calculerFrais(distance: number): number {
        let fraisBase = 0;
        const poids = this.getPoids();
        
        switch(this.getTypeCargaison()) {
            case CargaisonType.Routiere:
                fraisBase = poids * distance * 200;
                break;
            case CargaisonType.Maritime:
                fraisBase = poids * distance * 400;
                break;
            case CargaisonType.Aerienne:
                fraisBase = poids * distance * 1000;
                break;
        }
        
        return Math.max(fraisBase, 10000);
    }
}