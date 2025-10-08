import { Colis } from "./Colis";
import { Etat_avancement } from "./Etat_avancement";
import { EtatColis } from "./EtatColis";
import { Gerant } from "./Gerant";

interface InfoSuivi {
    code: string;
    etatColis: EtatColis;
    dateExpedition: string;
    dateArrivee: string;
    lieu_depart: string;
    lieu_arrive: string;
    message: string;
}

export class ServiceSuivi {
    private gestionnaire: Gerant;

    constructor(gestionnaire: Gerant) {
        this.gestionnaire = gestionnaire;
    }



suivreColis(code: string): InfoSuivi {
    const result = this.gestionnaire.rechercherColisByCode(code);
    
    if (!result) {
        return {
            code,
            etatColis: EtatColis.Annule,
            dateExpedition: "",
            dateArrivee: "",
            lieu_depart: "",
            lieu_arrive: "",
            message: "Code non trouvé ou colis annulé"
        };
    }

    const { cargaison, colis } = result;

    return {
        code: colis.getCode(),
        etatColis: this.mapperEtatAvancement(cargaison.getTypeAvancement()),
        dateExpedition: colis.getDateExpedition(),
        dateArrivee: colis.getDateArrivee(),
        lieu_depart: cargaison.getLieu_depart(),
        lieu_arrive: cargaison.getLieu_arrive(),
        message: this.genererMessageSuivi(cargaison.getTypeAvancement())
    };
}


    private mapperEtatAvancement(etat: Etat_avancement): EtatColis {
        switch(etat) {
            case Etat_avancement.EnAttente:
                return EtatColis.EnAttente;
            case Etat_avancement.EnCours:
                return EtatColis.EnCours;
            case Etat_avancement.Arrive:
                return EtatColis.Arrive;
            case Etat_avancement.Recupere:
                return EtatColis.Recupere;
            case Etat_avancement.Perdu:
                return EtatColis.Perdu;
            case Etat_avancement.Archive:
                return EtatColis.Archive;
            default:
                return EtatColis.EnAttente;
        }
    }

    private genererMessageSuivi(etat: Etat_avancement): string {
        switch(etat) {
            case Etat_avancement.EnAttente:
                return "Votre colis est en attente d'expédition";
            case Etat_avancement.EnCours:
                return "Votre colis est en cours de transport";
            case Etat_avancement.Arrive:
                return "Votre colis est arrivé à destination";
            case Etat_avancement.Recupere:
                return "Votre colis a été récupéré";
            case Etat_avancement.Perdu:
                return "Votre colis a été signalé comme perdu";
            case Etat_avancement.Archive:
                return "Votre colis a été archivé";
            default:
                return "État inconnu";
        }
    }
}

