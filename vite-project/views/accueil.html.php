<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accueil -Jamih</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      body {
        font-family: "Poppins", sans-serif;
      }
    </style>
  </head>
  <body class="bg-gray-50 text-gray-800">
    <header
      class="bg-white shadow-lg py-4 px-6 flex justify-between items-center fixed top-0 w-full z-50 animate-fade-in-down"
    >
      <div class="flex items-center space-x-2">
        <span class="text-3xl text-indigo-600"><i class="fa-solid fa-truck-fast"></i></span>
        <h1 class="text-2xl font-bold text-gray-900">Jamih Express</h1>
      </div>
      <div class="space-x-4">
        <a
          href="/pageConnexion"
          class="text-indigo-600 font-semibold hover:text-indigo-800 transition duration-300"
          >Espace gestionnaire</a>
        <a
          href="/"
          class="bg-indigo-600 text-white font-semibold px-4 py-2 rounded-full hover:bg-indigo-700 transition duration-300 transform hover:scale-105"
          >Suivre colis</a>
      </div>
    </header>

    <section class="bg-purple-600 text-white text-center py-40 px-6 mt-16">
      <div class="flex justify-between items-center">
          <div>
            <h2 class="text-5xl font-extrabold mb-4 animate-fade-in-up">
                Vos expéditions, notre priorité.
              </h2>
              <p class="text-xl max-w-2xl mx-auto opacity-90 animate-fade-in-up animation-delay-300">
                Notre plateforme vous offre une gestion complète et un suivi précis
                de vos envois maritimes, aériens et routiers.
              </p>
             
          </div>
        
          <div class="max-w-xl mx-auto text-center">      
            <p class="text-white mb-8 font-extrabold">
              Entrez votre numéro de colis pour connaître l'état de votre livraison.
            </p>
            <form class="flex flex-col md:flex-row gap-4">
              <input
                type="text"
                placeholder="Ex: BR12345"
                class="flex-grow text-black border-2 border-gray-200 px-6 py-3 rounded-full focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300"
                required/>
              <button
                type="submit"
                class="bg-violet-200 text-violet-600 px-8 py-3 rounded-full font-semibold hover:bg-indigo-700 transition duration-300 transform hover:scale-105">
                Rechercher
              </button>
            </form>
          </div>
      </div>
    </section>

    <section class="bg-gray-50 py-16 px-6">
      <div class="flex justify-center items-center mb-12">
        <img class="w-[25rem] h-[24rem]" src="/images/Messenger-pana.png" alt="">
      </div>

      <div id="resultat" class="max-w-4xl mx-auto bg-white shadow-xl rounded-3xl p-8 border border-gray-200">
            <div class="flex items-center justify-between mb-8">
              <div class="flex items-center space-x-4">
                <div class="bg-indigo-100 p-3 rounded-full">
                  <i class="fa-solid fa-box text-indigo-600 text-xl"></i>
                </div>
                <div>
                  <h3 class="text-2xl font-bold text-gray-900">Colis CL12345</h3>
                  <p class="text-gray-500 text-sm">Numéro de suivi</p>
                </div>
              </div>
              <span class="bg-green-100 text-green-700 rounded-full px-6 py-3 text-sm font-semibold border border-green-200">
                  <i class="fa-solid fa-truck mr-2"></i>En cours
              </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
              <div class="bg-gray-50 p-6 rounded-2xl">
                  <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Expéditeur</h4>
                  <p class="text-gray-900 font-bold text-lg">Moussa Ndiaye</p>
                  <p class="text-gray-600 text-sm flex items-center mt-1">
                    <i class="fa-solid fa-location-dot mr-2 text-indigo-600"></i>
                    Dakar, Sénégal
                  </p>
              </div>
              <div class="bg-gray-50 p-6 rounded-2xl">
                  <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Destinataire</h4>
                  <p class="text-gray-900 font-bold text-lg">Awa Fall</p>
                  <p class="text-gray-600 text-sm flex items-center mt-1">
                    <i class="fa-solid fa-location-dot mr-2 text-indigo-600"></i>
                    Paris, France
                  </p>
              </div>
              <div class="bg-gray-50 p-6 rounded-2xl">
                  <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Poids</h4>
                  <p class="text-gray-900 font-bold text-2xl">12.5 <span class="text-lg text-gray-600">kg</span></p>
              </div>
              <div class="bg-gray-50 p-6 rounded-2xl">
                  <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Type de contenu</h4>
                  <span class="bg-indigo-600 text-white rounded-full px-4 py-2 text-sm font-semibold inline-flex items-center">
                    <i class="fa-solid fa-microchip mr-2"></i>Électronique
                  </span>
              </div>
          </div>

          <!-- ETA Information -->
          <div class="bg-gradient-to-r from-orange-50 to-orange-100 p-6 rounded-2xl border-l-4 border-orange-500">
              <div class="flex items-center space-x-4">
                  <div class="bg-orange-500 p-3 rounded-full">
                    <i class="fa-solid fa-clock text-white text-lg"></i>
                  </div>
                  <div>
                      <p class="text-orange-700 font-semibold text-sm uppercase tracking-wide">Arrivée prévue</p>
                      <p class="text-gray-900 text-2xl font-bold">25 Août 2025</p>
                      <p class="text-gray-600 text-sm mt-1">Dans environ 3 jours</p>
                  </div>
              </div>
          </div>
      </div>

      <!-- Results Section - Not Found (Hidden by default) -->
      <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700 " id="resultatNotFound">
          <div class="text-center">
              <svg class="mx-auto h-16 w-16 text-red-500 mb-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
              </svg>
              <h3 class="text-xl font-bold text-white mb-2">Colis non trouvé</h3>
              <p class="text-gray-300 mb-4">
                  Aucun colis ne correspond au code saisi. Veuillez vérifier le code et réessayer.
              </p>
              <div class="bg-red-600/20 rounded-xl p-4 border border-red-600/30">
                  <p class="text-red-300 text-sm">
                      Si vous pensez qu'il s'agit d'une erreur, contactez notre service client.
                  </p>
              </div>
          </div>
      </div>

    </section>

    <script type="module" src="./dist/services/rechercheColis.js"></script>
  </body>
</html>