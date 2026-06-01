<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        return view('front.home');
    }

    public function presentation()
    {
        return view('front.presentation');
    }

    public function actualites()
    {
        // Ici on simulera la récupération d'articles
        return view('front.actualites');
    }

    public function rapports()
    {
        // Consultation des rapports environnementaux
        return view('front.rapports');
    }

    public function contact()
    {
        return view('front.contact');
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Logique d'envoi d'email qui évidemment n'existe pas hehe, mentons à l'utilisateur

        $msg = ['dans les limbes.', 'dans le nether.', 'dans les backrooms.', 'nulle part.', 'à personne.'];
        $cle = array_rand($msg);
        $rep = $msg[$cle];
        return redirect()->route('contact')->with('success', 'Votre demande a bien été envoyée '.$rep);
    }
}
