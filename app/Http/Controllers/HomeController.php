<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleImage;
use App\Models\Category;
use App\Models\Devis;
use App\Models\Location;
use App\Models\Vente;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function accueil()
    {
        // $activeBanners = Banner::where('status', 1)->get();
        $articlesRecents = Article::where('statut', true)->latest()->take(3)->get();
        // $bienimmobiliers = Vente::all();
        $bienimmobiliers = Vente::latest()->take(3)->get();
        return view('home.accueil', compact('articlesRecents', 'bienimmobiliers'));
    }

    public function apropos()
    {
        return view('home.apropos');
    }

    public function offres()
    {
        $biensventes = Vente::all();
        $bienslocations = Location::all();
        return view('home.offres', compact('biensventes', 'bienslocations'));
    }

    public function detailsoffresvente($slug)
    {
        $bienvente = Vente::latest()->take(3)->get();
         // Récupérer la vente par son slug
        $vente = Vente::where('slug', $slug)->firstOrFail();
        return view('home.offres.details-vente', compact('vente', 'bienvente'));
    }

    public function detailsoffreslocation($slug)
    {
        $bienlocation = Location::latest()->take(3)->get();

        $location = Location::where('slug', $slug)->firstOrFail();
        return view('home.offres.details-location', compact('location', 'bienlocation'));
    }

    public function services()
    {
        return view('home.services');
    }

    public function conseils()
    {
        $conseils = Article::latest()->get();
        return view('home.conseils', compact('conseils'));
    }

    public function conseilshow($slug)
    {
        $articlesRecents = Article::where('statut', true)->latest()->take(3)->get(); 

        // Récupérer l'article par son slug
        $article = Article::where('slug', $slug)->firstOrFail();

        $categories = Category::all();

        $articleImages = ArticleImage::where('article_id', $article->id)->get();

        $images = [];
        foreach ($articleImages as $articleImage) {
            // Décoder le champ 'filename' pour chaque image (si plusieurs images sont stockées sous forme JSON)
            $decodedImages = json_decode($articleImage->filename, true);
            // Ajouter les images à votre tableau d'images
            $images = array_merge($images, $decodedImages);
        }

        // Retourner la vue avec l'article
        return view('home.conseilshow', compact('article', 'images', 'categories', 'articlesRecents'));
    }

    public function contact()
    {
        return view('home.contact');
    }

    public function store_contact(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:15',
            'centreinteret' => 'required|string|max:255',
            'besoin' => 'required|string',
        ]);

        $devis = new Devis();
        $devis->nom = $request->nom;
        $devis->prenom = $request->prenom;
        $devis->email = $request->email;
        $devis->telephone = $request->telephone;
        $devis->centreinteret = $request->centreinteret;
        $devis->besoin = $request->besoin;
        $devis->save();

        return redirect()->back()->with('status','Devis enregistrée avec succès');
    }

}
