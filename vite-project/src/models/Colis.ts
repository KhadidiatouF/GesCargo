import { CargaisonType } from "./CargaisonType.js";
import { ColisType } from "./ColisType.js";
import { EtatColis } from "./EtatColis.js";

export abstract class Colis{
    protected libelle: string;
    protected code: string;
    protected nombre_colis: number;
    protected dateExpedition: string;
    protected dateArrivee: string;
    protected degreToxicite: number;
    protected poids: number;
    protected typeColis: ColisType;
    protected typeCargaison: CargaisonType;
    protected etatColis: EtatColis;
    protected message: string;


       
    constructor(dateExpedition: string, dateArrivee: string, degreToxicite: number, libelle:string , code: string,typeCargaison: CargaisonType, nombre_colis: number, poids: number, typeColis: ColisType, etatColis: EtatColis, message: string ) {
        this.libelle = libelle;
        this.dateExpedition = dateExpedition;
        this.dateArrivee = dateArrivee;
        this.degreToxicite = degreToxicite;
        this.code = code;
        this.typeCargaison = typeCargaison;
        this.nombre_colis = nombre_colis;
        this.poids = poids;
        this.typeColis = typeColis;
        this.etatColis = etatColis;
        this.message = message;
    }

    getDateExpedition(): string { return this.dateExpedition; }
    setDateExpedition(dateExpedition: string): void { this.dateExpedition = dateExpedition; }

    getDateArrivee(): string { return this.dateArrivee; }
    setDateArrivee(dateArrivee: string): void { this.dateArrivee = dateArrivee; }

    getDegre(): number { return this.degreToxicite; }
    setDegre(degreToxicite: number): void { this.degreToxicite = degreToxicite; }

    getCode(): string { return this.code; }
    setCode(code: string): void { this.code = code; }

    getLibelle(): string { return this.libelle; }
    setLibelle(libelle: string): void { this.libelle = libelle; }

    getTypeCargaison(): CargaisonType { return this.typeCargaison; }
    setTypeAvancement(typeCargaison: CargaisonType): void { this.typeCargaison = typeCargaison; }

    getNombre(): number { return this.nombre_colis; }
    setNombre(nombre_colis: number): void { this.nombre_colis = nombre_colis; }

    getPoids(): number { return this.poids; }
    setPoids(poids: number): void { this.poids = poids; }
     
    getTypeColis(): ColisType { return this.typeColis; }
    setTypeColis(typeColis: ColisType): void { this.typeColis = typeColis; }

    getEtatColis(): EtatColis { return this.etatColis; }
    setEtatColis(etatColis: EtatColis): void { this.etatColis = etatColis; }

    getMessage(): string { return this.message; }
    setMessage(message: string): void { this.message = message; }

    abstract info(): string;

}