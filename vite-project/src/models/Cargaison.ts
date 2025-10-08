import { Colis } from './Colis.js';
import { CargaisonType } from './CargaisonType.js';
import { Etat_avancement } from './Etat_avancement.js';
import { Etat_globale } from './Etat_globale.js';
import { ColisChimique } from './ColisChimique.js';
import { ColisAlimentaire } from './ColisAlimentaire.js';
import { ColisFragile } from './ColisFragile.js';
import { ColisIncassable } from './ColisIncassable.js';



export abstract  class Cargaison {
    protected colis: Colis[] = [];
    protected distance: number;
    protected numero: number;
    protected poids_max: number;
    protected prix: number;
    protected lieu_depart: string;
    protected lieu_arrive: string;
    protected typeCargaison: CargaisonType;
    protected typeAvancement:Etat_avancement;
    protected typeGlobale: Etat_globale;

        
    constructor(typeCargaison: CargaisonType, typeAvancement: Etat_avancement, typeGlobale: Etat_globale, distance: number, lieu_depart:string, lieu_arrive:string, prix:number, poids_max:number, numero:number  ) {
        
        this.typeCargaison = typeCargaison;
        this.typeAvancement = typeAvancement;
        this.typeGlobale = typeGlobale;
        this.distance = distance;
        this.lieu_arrive = lieu_arrive;
        this.lieu_depart = lieu_depart;
        this.prix = prix;
        this.poids_max = poids_max;
        this.numero = numero;

    }
    
    getDistance(): number { return this.distance; }
    getTypeCargaison(): CargaisonType { return this.typeCargaison; }
    setTypeCargaison(typeCargaison: CargaisonType): void { this.typeCargaison = typeCargaison; }

    getTypeAvancement(): Etat_avancement { return this.typeAvancement; }
    setTypeAvancement(typeAvancement: Etat_avancement): void { this.typeAvancement = typeAvancement; }

    getTypeGlobale(): Etat_globale { return this.typeGlobale; }
    setTypeGlobale(typeGlobale: Etat_globale): void { this.typeGlobale = typeGlobale; }


    getNumero(): number { return this.numero; }
    setNumero(numero: number): void { this.numero = numero; }

    getPoids_max(): number { return this.poids_max; }
    setPoids_max(poids_max: number): void { this.poids_max = poids_max; }

    getPrix(): number { return this.prix; }
    setPrix(prix: number): void { this.prix = prix; }

    getLieu_depart(): string { return this.lieu_depart; }
    setLieu_depart(lieu_depart: string): void { this.lieu_depart = lieu_depart; }

    getLieu_arrive(): string { return this.lieu_arrive; }
    setLieu_arrive(lieu_arrive: string): void { this.lieu_arrive = lieu_arrive; }

    

    getColis(): Colis[] { return [...this.colis]; }
    setDistance(distance: number): void { this.distance = distance; }


   
    ajouterColis(colis: Colis): boolean {
        // Vérifier si la cargaison est ouverte
        if (this.typeGlobale === Etat_globale.Fermer) {
            console.log("Impossible d'ajouter un colis : La cargaison est fermée");
            return false;
        }

        // Vérifier si la cargaison n'est pas pleine (max 10 produits)
        if (this.colis.length >= 10) {
            console.log("Impossible d'ajouter un colis : La cargaison est pleine (maximum 10 produits)");
            return false;
        }

        // Vérifier la compatibilité du type de transport
        if (!this.verifierCompatibiliteColis(colis)) {
            console.log(`Impossible d'ajouter un colis : Type de transport incompatible`);
            return false;
        }

        // Ajouter le colis
        this.colis.push(colis);
        
        // Recalculer le prix total
        this.calculerPrixTotal();
        
        console.log(`Colis ajouté avec succès. Nouveau montant total: ${this.prix} fr`);
        return true;
    }

    private verifierCompatibiliteColis(colis: Colis): boolean {
        // Vérifier que le type de cargaison correspond
        return colis.getTypeCargaison() === this.typeCargaison;
    }

    calculerFraisColis(colis: Colis): number {
        if (colis instanceof ColisAlimentaire || 
            colis instanceof ColisChimique || 
            colis instanceof ColisFragile || 
            colis instanceof ColisIncassable) {
            return colis.calculerFrais(this.distance);
        }
        return 10000; // Prix minimum
    }

    calculerPrixTotal(): number {
        this.prix = 0;
        for (const colis of this.colis) {
            this.prix += this.calculerFraisColis(colis);
        }
        return this.prix;
    }

    nbColis(): number {
        return this.colis.length;
    }

    fermerCargaison(): boolean {
        if (this.typeAvancement === Etat_avancement.EnAttente) {
            this.typeGlobale = Etat_globale.Fermer;
            console.log(`Cargaison ${this.numero} fermée avec succès`);
            return true;
        }
        console.log("Impossible de fermer la cargaison : elle n'est pas en attente");
        return false;
    }

    rouvrirCargaison(): boolean {
        if (this.typeGlobale === Etat_globale.Fermer && this.typeAvancement === Etat_avancement.EnAttente) {
            this.typeGlobale = Etat_globale.Ouvert;
            console.log(`Cargaison ${this.numero} rouverte avec succès`);
            return true;
        }
        console.log("Impossible de rouvrir la cargaison : conditions non remplies");
        return false;
    }

    trouverColisByCode(code: string): Colis | null {
        return this.colis.find(colis => colis.getCode() === code) || null;
    }

    supprimerColis(code: string): boolean {
        if (this.typeGlobale === Etat_globale.Fermer) {
            console.log("Impossible de supprimer : La cargaison est fermée");
            return false;
        }

        const index = this.colis.findIndex(colis => colis.getCode() === code);
        if (index !== -1) {
            this.colis.splice(index, 1);
            this.calculerPrixTotal();
            console.log("Colis supprimé avec succès");
            return true;
        }
        
        console.log("Colis non trouvé");
        return false;
    }
}