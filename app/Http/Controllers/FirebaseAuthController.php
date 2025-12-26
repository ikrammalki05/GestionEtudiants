<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class FirebaseAuthController extends Controller
{
    public function loginWithFirebase(Request $request)
    {
        // 1. Récupération des infos envoyées par le formulaire caché
        $email = $request->input('email');
        $name = $request->input('name');
        $googleId = $request->input('google_id');
        
        // Sécurité de base
        if (!$email) {
            return redirect()->route('login')->with('error', 'Erreur lors de la connexion Google.');
        }
        
        // 2. On cherche si cet utilisateur existe déjà (par son email)
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            // 3. S'il n'existe pas, on le CRÉE automatiquement
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'google_id' => $googleId, 
                'password' => Hash::make(Str::random(24)), 
            ]);
        }
        
        // 4. On authentifie l'utilisateur dans la session Laravel
        Auth::login($user);
        
        // 5. REDIRECTION EXACTE : vers la liste des étudiants
        // On utilise 'students.index' car vous avez un StudentController
        return redirect()->route('students.index');
    }
}