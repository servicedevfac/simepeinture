<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Produit;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function accueil()
    {
        $recentsProducts = Produit::latest()->take(6)->get();
        return view('home.accueil', compact('recentsProducts'));
    }

    public function apropos()
    {
        return view('home.apropos');
    }

    public function produit()
    {
        $produits = Produit::all();
        return view('home.produit', compact('produits'));
    }

    public function produitshow($slug)
    {
        // Récupérer l'article par son slug
        $produits = Produit::where('slug', $slug)->firstOrFail();

        return view('home.produit-description', compact('produits'));
    }

    public function contact()
    {
        return view('home.contact');
    }

    public function description(){
        return view('home.productDescription');
    }

    public function contact_store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'mail' => 'required|email|max:255',
            'contact' => 'required|regex:/^\+[0-9]{1,4}[0-9]{9}$/', // Format du numéro de téléphone +2250101010101
            'objet' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $contact = new Message();
        $contact->nom = $request->nom;
        $contact->prenom = $request->prenom;
        $contact->email = $request->mail;
        $contact->telephone = $request->contact;
        $contact->objet = $request->objet;
        $contact->contenu = $request->message;
        $contact->save();

        return redirect()->back()->with('success', 'Votre Message a été pris en compte !');
    }
}
