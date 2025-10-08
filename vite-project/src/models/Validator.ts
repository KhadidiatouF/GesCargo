import { CargaisonType } from "./CargaisonType";


export class UtilsValidation {
    static validerEmail(email: string): boolean {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    static validerTelephone(telephone: string): boolean {
        const regex = /^[0-9]{8,15}$/;
        return regex.test(telephone);
    }

    static validerPoids(poids: number): boolean {
        return poids > 0 && poids <= 1000; // max 1 tonne
    }

    static validerDistance(distance: number): boolean {
        return distance > 0 && distance <= 50000; // max 50000 km
    }

    static genererCodeColis(): string {
        const timestamp = Date.now().toString().slice(-6);
        const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
        return `COL${timestamp}${random}`;
    }

    static calculerDateArrivee(dateDepart: Date, typeCargaison: CargaisonType, distance: number): Date {
        const dateArrivee = new Date(dateDepart);
        let joursTransport = 0;

        switch(typeCargaison) {
            case CargaisonType.Aerienne:
                joursTransport = Math.ceil(distance / 10000); // ~10000km/jour
                break;
            case CargaisonType.Maritime:
                joursTransport = Math.ceil(distance / 500); // ~500km/jour
                break;
            case CargaisonType.Routiere:
                joursTransport = Math.ceil(distance / 800); // ~800km/jour
                break;
        }

        dateArrivee.setDate(dateArrivee.getDate() + joursTransport);
        return dateArrivee;
    }
}