<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="./style/style.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'custom-blue': {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="h-screen bg-white p-[10rem]  rounded-lg shadow-lg flex items-center justify-center overflow-hidden">
    <!-- <div class="flex bg-white rounded-lg shadow-lg overflow-hidden  max-w-9xl w-full h-[100vh] "> -->


 <div class="flex bg-gray-50 rounded-lg overflow-hidden  max-w-9xl w-full ">

        <div class="w-full bg-gray-50 flex items-center justify-center p-[10rem]">
            <img src="./images/free.png" alt="Illustration" class="max-w-full"> 
        </div>

        <div class="w-full p-[4rem] flex flex-col justify-center">

          <div class="bg-white rounded-3xl p-8 shadow-2xl border border-white/20  h-[40rem] flex items-center justify-center">
                <div class="max-w-sm mx-auto">
                   <div class="flex space-x-4 justify-center items-start mt-[-5rem] text-4xl">
                        <span><i class="fa-solid fa-plane-arrival animate-color-wave-1 text-purple-600"></i></span>
                        <span><i class="fa-solid fa-truck animate-color-wave-2 text-purple-600"></i></span>
                        <span><i class="fa-solid fa-ship animate-color-wave-3 text-purple-600"></i></span>
                    </div>

                    <h2 class="text-4xl font-bold text-purple-600 mb-8 mt-6 text-center">Connexion</h2>
                    
                    <form id="loginForm" class="space-y-6 ">
                        <div>
                            <label class="block text-purple-600 text-sm font-extrabold mb-2">
                                Login
                            </label>
                            <input 
                                id="login" 
                                type="text" 
                                placeholder="Entrez votre login"
                                class="w-[25rem] px-4 py-3 bg-white/10 border  border-purple-600 rounded-xl text-black placeholder-black/70 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all duration-300"
                            >
                            <small class="errorLogin text-red-600 text-[10px] font-extrabold text-base hidden">Error message</small>

                        </div>

                        <div>
                            <label  class="block text-purple-600 text-sm font-extrabold mb-2">
                                Mot de passe
                            </label>
                            <input 
                                id="mdp"
                                
                                type="password" 
                                placeholder="Entrez votre mot de passe"
                                class="w-[25rem] px-4 py-3 bg-white/10 border border-purple-600  rounded-xl text-black placeholder-black/70 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all duration-300"
                            >
                            <small class="errorMdp text-red-600 text-[10px] font-extrabold text-base  hidden">Error message</small>

                            <div class="text-right mt-2">
                                <a href="#" class="text-white text-sm hover:text-white transition-colors">
                                </a>
                            </div>
                        </div>

                        <button 
                            type="submit"
                            class="submit w-[25rem] bg-purple-900  hover:from-violet-900 hover:to-violet-900 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg"
                        >
                            Se connecter
                        </button>

                        <div class="relative my-6"></div>
                    </form>
                </div>
            </div>

             
        </div>
   
        <!-- <div id="errorMessage" style="display:none;"></div> -->

    </div>

    <!-- <div class="w-full max-w-6xl mx-auto relative z-10">
        <div class="flex justify-center gap-x-20  items-center">
        
            <div class="bg-purple-600  rounded-3xl p-8 shadow-2xl border border-white/20 w-1/2 h-[40rem] flex items-center justify-center">
                <div class="max-w-sm mx-auto">
                   <div class="flex space-x-4 justify-center items-start mt-[-5rem] text-4xl">
                        <span><i class="fa-solid fa-plane-arrival animate-color-wave-1 text-white"></i></span>
                        <span><i class="fa-solid fa-truck animate-color-wave-2 text-white"></i></span>
                        <span><i class="fa-solid fa-ship animate-color-wave-3 text-white"></i></span>
                    </div>

                    <h2 class="text-4xl font-bold text-white mb-8 mt-6 text-center">Connexion</h2>
                    
                    <form id="loginForm" class="space-y-6 ">
                        <div>
                            <label class="block text-white text-sm font-extrabold mb-2">
                                Login
                            </label>
                            <input 
                                id="login" 
                                type="text" 
                                placeholder="Entrez votre login"
                                class="w-[25rem] px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-purple-300 placeholder-blue-200/70 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all duration-300"
                            >
                        </div>

                        <div>
                            <label  class="block text-white text-sm font-extrabold mb-2">
                                Mot de passe
                            </label>
                            <input 
                                id="mdp"
                                type="password" 
                                placeholder="Entrez votre mot de passe"
                                class="w-[25rem] px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-purple-300 placeholder-blue-200/70 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all duration-300"
                            >
                            <div class="text-right mt-2">
                                <a href="#" class="text-white text-sm hover:text-white transition-colors">
                                </a>
                            </div>
                        </div>

                        <button 
                            type="submit"
                            class="w-[25rem] bg-purple-900  hover:from-violet-900 hover:to-violet-900 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg"
                        >
                            Se connecter
                        </button>

                        <div class="relative my-6"></div>
                    </form>
                </div>
            </div>
        </div>
    </div> -->

   <script type="module" src="./dist/models/Login.js"></script>


</body>
</html>