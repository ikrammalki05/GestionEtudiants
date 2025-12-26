<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion - ENSAT</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes pulse-slow {
            0%, 100% { opacity: 0.2; }
            50% { opacity: 0.3; }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-pulse-slow { animation: pulse-slow 4s ease-in-out infinite; }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 flex items-center justify-center p-4 relative overflow-hidden">
        
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse-slow"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse-slow" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-pink-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse-slow" style="animation-delay: 4s;"></div>
        </div>

        <div class="relative w-full max-w-md animate-float">
            <div class="backdrop-blur-xl bg-white/10 rounded-3xl shadow-2xl border border-white/20 p-8 space-y-8">
                
                <div class="text-center space-y-2">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl mb-4 shadow-lg transform hover:scale-110 transition-transform duration-300">
                        <span class="text-white text-2xl font-bold">EN</span>
                    </div>
                    <h1 class="text-3xl font-bold text-white">Connexion</h1>
                    <p class="text-purple-200">Accédez à votre espace ENSAT</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <div class="space-y-2">
                        <label for="email" class="text-sm font-medium text-purple-100 block">Adresse email</label>
                        <div class="relative group">
                            <input type="email" id="email" name="email" required placeholder="exemple@ensat.ma"
                                class="w-full pl-4 pr-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-purple-300/50 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all backdrop-blur-sm">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="text-sm font-medium text-purple-100 block">Mot de passe</label>
                        <input type="password" id="password" name="password" required placeholder="••••••••"
                            class="w-full pl-4 pr-12 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-purple-300/50 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all backdrop-blur-sm">
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-purple-500 to-pink-500 text-white font-semibold py-3 px-6 rounded-xl hover:scale-[1.02] transition-all shadow-lg">
                        Se connecter →
                    </button>
                </form>

                <div class="relative flex py-2 items-center">
                    <div class="flex-grow border-t border-white/10"></div>
                    <span class="flex-shrink mx-4 text-purple-300/50 text-xs uppercase">ou</span>
                    <div class="flex-grow border-t border-white/10"></div>
                </div>

                <button type="button" onclick="loginWithGoogle()" class="w-full flex items-center justify-center gap-3 bg-white text-gray-800 font-medium py-3 px-6 rounded-xl hover:bg-gray-100 transform hover:scale-[1.02] transition-all duration-300 shadow-xl">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" width="20" alt="Google">
                    Continuer avec Google
                </button>

                <div class="text-center">
                    <p class="text-purple-200 text-sm">
                        Pas encore de compte ? 
                        <a href="{{ route('register') }}" class="text-white font-semibold hover:text-purple-300 transition-colors">S'inscrire</a>
                    </p>
                </div>

                <div class="text-center pt-4 border-t border-white/10">
                    <p class="text-purple-300/70 text-xs">© ENSAT – Laravel 12</p>
                </div>
            </div>
        </div>
    </div>

    <form id="firebase-login-form" action="{{ route('firebase.login') }}" method="POST" style="display: none;">
    @csrf <input type="hidden" name="email" id="fb-email">
    <input type="hidden" name="name" id="fb-name">
    <input type="hidden" name="google_id" id="fb-id">
</form>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
        import { getAuth, GoogleAuthProvider, signInWithPopup } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

        // Correction ici : une seule déclaration de firebaseConfig
        const firebaseConfig = {
            apiKey: "AIzaSyCNW6i5MZxT1CGVVaWkf_An3k6H4hwbonI", // Assurez-vous de mettre votre vraie clé ici sans les étoiles
            authDomain: "ensat-app-4b931.firebaseapp.com",
            projectId: "ensat-app-4b931",
            storageBucket: "ensat-app-4b931.firebasestorage.app",
            messagingSenderId: "10115351412",
            appId: "1:10115351412:web:003c20968eb7e269f86221",
            measurementId: "G-FZEERPMZE6"
        };

        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const provider = new GoogleAuthProvider();

        window.loginWithGoogle = function() {
            console.log("Clic détecté sur Google Login"); // Pour tester si la fonction se lance
            
            signInWithPopup(auth, provider)
                .then((result) => {
                    console.log("Utilisateur connecté :", result.user.email);
                    document.getElementById('fb-email').value = result.user.email;
                    document.getElementById('fb-name').value = result.user.displayName;
                    document.getElementById('fb-id').value = result.user.uid;
                    document.getElementById('firebase-login-form').submit();
                }).catch((error) => {
                    console.error("Erreur Google Auth:", error.code, error.message);
                    alert("Erreur Firebase : " + error.message);
                });
        }
    </script>
</body>
</html>