<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CategorieController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return[
            new Middleware('permission:view categories', ['only' => ['index']]),
            new Middleware('permission:create categories', ['only' => ['create']]),
            new Middleware('permission:show categories', ['only' => ['show']]),
            new Middleware('permission:edit categories', ['only' => ['edit']]),
            new Middleware('permission:delete categories', ['only' => ['destroy']]),
        ];
    }
    
    public function index()
    {
        $categories = Category::all();
        return view('dashboard.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|unique:categories,titre|max:255',
        ]);

        // Générer le slug automatiquement à partir du titre
        $slug = Str::slug($request->titre);

        // Vérifier si le slug existe déjà dans la base de données
        // Si c'est le cas, ajouter un suffixe pour rendre le slug unique
        $existingCategory = Category::where('slug', $slug)->first();
        if ($existingCategory) {
            $slug = $slug . '-' . time();  // Ajouter un suffixe unique basé sur le timestamp
        }

        $categorie = new Category();
        $categorie->titre = $request->titre;
        $categorie->slug = $slug;
        $categorie->description = $request->description;
        $categorie->save();

        return redirect()->route('categories.index')->with('status','Categorie a été crée avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('dashboard.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('dashboard.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Category $category)
    {
        // Validation des données envoyées par le formulaire
        $request->validate([
            'titre' => 'required|max:255|unique:categories,titre,' . $category->id,  // Unique, sauf pour la catégorie en cours
        ]);

        // Générer le slug à partir du titre
        $slug = Str::slug($request->titre);

        // Vérifier si le slug existe déjà dans la base de données
        $existingCategory = Category::where('slug', $slug)->where('id', '!=', $category->id)->first();  // Exclure la catégorie actuelle
        if ($existingCategory) {
            $slug = $slug . '-' . time();  // Ajouter un suffixe unique basé sur le timestamp
        }

        // Mettre à jour les informations de la catégorie
        $category->titre = $request->titre;
        $category->slug = $slug;
        $category->description = $request->description;
        $category->save();

        // Retourner à la page d'index avec un message de succès
        return redirect()->route('categories.index')->with('status', 'Categorie mise à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->deleted_by = Auth::id();  // Vous pouvez aussi utiliser Auth::id() pour l'ID de l'utilisateur
        $category->save();

        $category->delete();
        return redirect()->route('categories.index')->with('status', 'Categorie supprimé avec succès');
    }

}