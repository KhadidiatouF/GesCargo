export class Param{
    static readonly PRIX_MINIMUM = 10000;
    static readonly MAX_COLIS_PAR_CARGAISON = 10;
    static readonly MAX_POIDS_COLIS = 1000;
    static readonly DELAI_ARCHIVAGE_JOURS = 30;
    
    // Tarifs par km par kg
    static readonly TARIFS = {
        alimentaire: {
            routiere: 100,
            maritime: 90,
            aerienne: 300
        },
        chimique: {
            maritime: 500 // par degré de toxicité
        },
        materiel: {
            routiere: 200,
            maritime: 400,
            aerienne: 1000
        }
    };

    // Frais supplémentaires
    static readonly FRAIS_SUPPLEMENTAIRES = {
        changement_maritime: 5000,
        entretien_chimique: 10000
    };
}