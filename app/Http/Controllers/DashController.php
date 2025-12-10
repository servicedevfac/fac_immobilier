<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Devis;
use App\Models\Location;
use App\Models\Vente;
use Illuminate\Http\Request;

class DashController extends Controller
{
    public function index()
    {
        // Récupérer le nombre total d'articles
        $totalArticles = Article::count();
        $totalDevis = Devis::count();
        $proprieteLocation = Location::count();
        $proprieteVente = Vente::count();
        $derniersdevis = Devis::orderBy('created_at', 'desc')->take(5)->get();
        
        return view('dashboard.dashboard', compact('derniersdevis', 'totalArticles', 'totalDevis', 'proprieteLocation', 'proprieteVente'));
    }
}
