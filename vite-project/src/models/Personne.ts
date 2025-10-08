import { TypePersonne } from "./TypePersonne";

export abstract class Personne  {
    protected nom: string;
    protected prenom: string;
    protected telephone: number;
    protected adresse: string;
    protected email: string;
    protected typePersonne: TypePersonne;
        
    constructor(nom: string, prenom:string, telephone:number, adresse:string, email:string, typePersonne: TypePersonne) {
        this.nom = nom;
        this.prenom = prenom;
        this.telephone = telephone;
        this.adresse = adresse;
        this.email = email;
        this.typePersonne = typePersonne;

    }


    getNom(): string { return this.nom; }
    setNom(nom: string): void { this.nom = nom; }

    getPrenom(): string { return this.prenom; }
    setPrenom(prenom: string): void { this.prenom = prenom; }
    

    getTelephone(): number { return this.telephone; }
    setTelephone(telephone: number): void { this.telephone = telephone; }
    

    getAdresse(): string { return this.adresse; }
    setAdresse(adresse: string): void { this.adresse = adresse; }
    

    getEmail(): string { return this.email; }
    setEmail(email: string): void { this.email = email; }
    

    getTypePersonnne(): TypePersonne {return this.typePersonne;}
    setTypePersonne(typePersonne: TypePersonne): void {this.typePersonne=typePersonne;}

}