// const BASE_URL = "https://jsonback.onrender.com/utilisateurs";
// const BASE_URL1 = "https://jsonback.onrender.com/groupes";

const BASE_URL = "http://localhost:3000/gestionnaires";
const BASE_URL1 = "http://localhost:3000/cargaisons";
const BASE_URL2 = "http://localhost:3000/colis";
const BASE_URL3 = "http://localhost:3000/clients";
const BASE_URL4 = "http://localhost:3000/destinataires";



export async function getUser() {
  const res = await fetch(BASE_URL)
  return await res.json();
}


export async function getCargaison() {
  const res = await fetch(BASE_URL1)
  return await res.json();
}


export async function getColis() {
  const res = await fetch(BASE_URL2)
  return await res.json();
}


export async function getClient() {
  const res = await fetch(BASE_URL3)
  return await res.json();
}


export async function getDestinataire() {
  const res = await fetch(BASE_URL4)
  return await res.json();
}


export async function connexionGerant(login: string, mdp: string) {
  const res = await fetch(`${BASE_URL}?login=${login}&mdp=${mdp}`);
  const gestionnaires = await res.json();
  return gestionnaires.length > 0 ? gestionnaires[0] : null;
  
}


export async function creerCargaison(cargaison: object) {
  const res = await fetch(BASE_URL1, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(cargaison)
  });

  if (!res.ok) return false;
  return await res.json();
}


export async function creerColis(colis: object) {
  const res = await fetch(BASE_URL2, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(colis)
  });

  if (!res.ok) return false;
  return await res.json();
}
