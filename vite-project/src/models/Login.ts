

import { connexionGerant } from "../server.js";
import { setUser } from "../userStore.js";

const login = document.getElementById('login') as HTMLInputElement;
const mdp = document.getElementById('mdp') as HTMLInputElement;
const button = document.querySelector('.submit') as HTMLButtonElement;
const form = document.getElementById('loginForm') as HTMLFormElement;
const errorLogin = document.querySelector(".errorLogin") as HTMLElement;
const errorMdp = document.querySelector(".errorMdp") as HTMLElement;

button.addEventListener("click", async (event) => {
    event.preventDefault(); 

    const input1 = login.value.trim();
    const input2 = mdp.value.trim();

    errorLogin.classList.add("hidden");
    errorMdp.classList.add("hidden");

    let hasError = false;

    if (!input1) {
        errorLogin.textContent = "Le login est requis.";
        errorLogin.classList.remove("hidden");
        hasError = true;
    }

    if (!input2) {
        errorMdp.textContent = "Le mot de passe est requis.";
        errorMdp.classList.remove("hidden");
        hasError = true;
    }

    if (hasError) return;

    try {
        const user = await connexionGerant(input1, input2);
        if (user) {
            console.log("Résultat connexion", user);
            setUser(user);
            window.location.href = "/tableaubord";
        } else {
            console.log('Login ou mot de passe incorrect !');
            errorLogin.textContent = "Login ou mot de passe incorrect";
            errorLogin.classList.remove("hidden");
        }
    } catch (error) {
        console.error('Erreur lors de la connexion:', error);
        errorLogin.textContent = "Erreur de connexion au serveur";
        errorLogin.classList.remove("hidden");
    }
});