import { Cargaison } from "./Cargaison";
import { CargaisonAerienne } from "./CargaisonAerienne";
import { CargaisonMaritime } from "./CargaisonMaritime";
import { CargaisonRoutiere } from "./CargaisonRoutiere";
import { CargaisonType } from "./CargaisonType";
import { Colis } from "./Colis";
import { Etat_avancement } from "./Etat_avancement";
import { Etat_globale } from "./Etat_globale";
import { Personne } from "./Personne";
import { TypePersonne } from "./TypePersonne";

export class Gerant extends Personne  {
    private login: string;
    private mdp: string;
    private cargaisons: Cargaison[] = [];
    private prochainNumero: number = 1;
      
    constructor(login: string, mdp:string, nom: string, prenom: string, telephone: number, adresse: string, email:string, typePersonne: TypePersonne ) {
        super(nom, prenom, telephone, adresse, email, typePersonne)
        this.login =login; 
        this.mdp =mdp; 

    }

    getLogin(): string { return this.login; }
    setLogin(login: string): void { this.login = login; }

    getMdp(): string { return this.mdp; }
    setMdp(mdp: string): void { this.mdp = mdp; }





    creerCargaison(type: CargaisonType, distance: number, lieu_depart: string, 
                   lieu_arrive: string, poids_max: number): Cargaison {
        let cargaison: Cargaison;
        const numero = this.prochainNumero++;

        switch(type) {
            case CargaisonType.Aerienne:
                cargaison = new CargaisonAerienne(type, Etat_avancement.EnAttente, 
                    Etat_globale.Ouvert, distance, lieu_depart, lieu_arrive, 0, poids_max, numero);
                break;
            case CargaisonType.Maritime:
                cargaison = new CargaisonMaritime(type, Etat_avancement.EnAttente, 
                    Etat_globale.Ouvert, distance, lieu_depart, lieu_arrive, 0, poids_max, numero);
                break;
            case CargaisonType.Routiere:
                cargaison = new CargaisonRoutiere(type, Etat_avancement.EnAttente, 
                    Etat_globale.Ouvert, distance, lieu_depart, lieu_arrive, 0, poids_max, numero);
                break;
            default:
                throw new Error("Type de cargaison non supporté");
        }

        this.cargaisons.push(cargaison);
        console.log(`Cargaison ${type} créée avec le numéro ${numero}`);
        return cargaison;
    }

    rechercherCargaisonByCode(numero: number): Cargaison | null {
        return this.cargaisons.find(cargaison => cargaison.getNumero() === numero) || null;
    }

    rechercherCargaisonByLieuDepart(lieu: string): Cargaison[] {
        return this.cargaisons.filter(cargaison => 
            cargaison.getLieu_depart().toLowerCase().includes(lieu.toLowerCase())
        );
    }

    rechercherCargaisonByLieuArrivee(lieu: string): Cargaison[] {
        return this.cargaisons.filter(cargaison => 
            cargaison.getLieu_arrive().toLowerCase().includes(lieu.toLowerCase())
        );
    }

    rechercherCargaisonByType(type: CargaisonType): Cargaison[] {
        return this.cargaisons.filter(cargaison => cargaison.getTypeCargaison() === type);
    }

    rechercherColisByCode(code: string): { cargaison: Cargaison, colis: Colis } | null {
        for (const cargaison of this.cargaisons) {
            const colis = cargaison.trouverColisByCode(code);
            if (colis) {
                return { cargaison, colis };
            }
        }
        return null;
    }

    marquerColisPerdu(code: string): boolean {
        const result = this.rechercherColisByCode(code);
        if (result) {
            // Ici vous pourriez ajouter une propriété état au colis
            console.log(`Colis ${code} marqué comme perdu`);
            return true;
        }
        console.log(`Colis ${code} non trouvé`);
        return false;
    }

    archiverColis(code: string): boolean {
        const result = this.rechercherColisByCode(code);
        if (result) {
            // Logique d'archivage
            console.log(`Colis ${code} archivé`);
            return true;
        }
        console.log(`Colis ${code} non trouvé`);
        return false;
    }

    recupererColis(code: string): boolean {
        const result = this.rechercherColisByCode(code);
        if (result) {
            console.log(`Colis ${code} marqué comme récupéré`);
            return true;
        }
        console.log(`Colis ${code} non trouvé`);
        return false;
    }

    obtenirToutesCargaisons(): Cargaison[] {
        return [...this.cargaisons];
    }

    supprimerCargaison(numero: number): boolean {
        const index = this.cargaisons.findIndex(cargaison => cargaison.getNumero() === numero);
        if (index !== -1) {
            this.cargaisons.splice(index, 1);
            console.log(`Cargaison ${numero} supprimée`);
            return true;
        }
        console.log(`Cargaison ${numero} non trouvée`);
        return false;
    }

    enregistrerColis(){

    }
}

   