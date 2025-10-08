// ColisChimique.ts
import { Colis } from "./Colis.js";
import { CargaisonType } from "./CargaisonType.js";
import { ColisType } from "./ColisType.js";
import { EtatColis } from "./EtatColis.js";

export class ColisChimique extends Colis {
    constructor(dateExpedition: string, dateArrivee: string, degreToxicite: number, 
                libelle: string, code: string, nombre_colis: number, poids: number, etatColis:EtatColis, message: string) {
        // Les produits chimiques ne peuvent être que maritimes
        super(dateExpedition, dateArrivee, degreToxicite, libelle, code, CargaisonType.Maritime, nombre_colis, poids, ColisType.Chimique, etatColis, message);
    }

    info(): string {
        return `Colis Chimique - Libellé: ${this.getLibelle()}, Poids: ${this.getPoids()}kg, Degré toxicité: ${this.getDegre()}, Code: ${this.getCode()}`;
    }

    calculerFrais(distance: number): number {
        // Les produits chimiques : maritime-> 500fr/kg pour chaque degré + 10000fr entretien
        const fraisBase = (this.getPoids() * this.getDegre() * 500) + 10000;
        return Math.max(fraisBase, 10000);
    }

    // Override pour forcer le type maritime
    setTypeAvancement(typeCargaison: CargaisonType): void {
        if (typeCargaison !== CargaisonType.Maritime) {
            throw new Error("Les produits chimiques doivent toujours être transportés par voie maritime");
        }
        super.setTypeAvancement(typeCargaison);
    }
}
