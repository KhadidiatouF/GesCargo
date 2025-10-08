import { Personne } from "./Personne.js";
import { TypePersonne } from "./TypePersonne.js";

export class Destinataire extends Personne  {
   
    constructor(nom: string, prenom: string, telephone: number, adresse: string, email:string, typePersonne:TypePersonne) {
        super(nom, prenom, telephone, adresse, email, typePersonne)
    }

    
}