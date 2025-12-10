<?php

namespace App\Http\Controllers;

use App\Models\Vente;
use Illuminate\Http\Request;

class VenteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ventes = Vente::all();
        return view('dashboard.ventes.index', compact('ventes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.ventes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'typebien' => 'required|string',
            'lienmap' => 'nullable|url|max:255',
            'imgvente' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'prixvente' => 'required|numeric',
            'superficie' => 'required|numeric',
            'mesure_superficie' => 'required|string|in:m²,ha',
            'nbrepieces' => 'nullable|string',
            'localisation' => 'required|string|max:255',
            'plusieursimgs' => 'nullable|array',
            'plusieursimgs.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'lienvideo' => 'nullable|url',
            // 'documents' => 'nullable|array', // S'assurer que les documents sont un tableau
            // 'documents.*' => 'in:ACD,ADU,Approbation',
            'content' => 'required|string',
        ]);

        // $documents = $request->input('documents');

        // dd(json_encode($documents));

        // Sauvegarde de l'image principale
        if ($request->hasFile('imgvente')) {
            $file = $request->file('imgvente');
            $extension = $file->getClientOriginalExtension();
            $imagenameone = uniqid() . '.' . $extension;
            $file->move('uploads/ventes/', $imagenameone);

        }

        $plusieursimgsPaths = [];
        if ($request->hasFile('plusieursimgs')) {
            foreach ($request->file('plusieursimgs') as $image) {
                // Récupère l'extension du fichier
                $extension = $image->getClientOriginalExtension();
                // Crée un nom unique pour l'image avec uniqid()
                $imagename = uniqid('img_', true) . '.' . $extension;

                // Déplace le fichier téléchargé vers un répertoire spécifique
                $image->move('uploads/ventes', $imagename);

                // Ajoute le chemin du fichier à la liste des chemins
                $plusieursimgsPaths[] = $imagename;
            }
        }

        $documents = $request->input('documents');

        // Création de la vente
        $vente = new Vente();
        $vente->typebien = $request->typebien;
        $vente->lienmaps = $request->lienmap;
        $vente->imgvente = $imagenameone;
        $vente->prixvente = $request->prixvente;
        // $vente->superficie = $request->superficie;
        $vente->superficie = $request->superficie . ' ' . $request->mesure_superficie;
        $vente->nbrepieces = $request->nbrepieces;
        $vente->localisation = $request->localisation;
        $vente->plusieursimgs = json_encode($plusieursimgsPaths);  // Stocker les chemins des images dans un tableau JSON
        $vente->lienvideo = $request->lienvideo;
        $vente->documents = json_encode($documents);
        $vente->content = $request->content;
        
        // Sauvegarder la vente dans la base de données
        $vente->save();

        // Retourner à la page avec un message de succès
        return redirect()->route('ventes.index')->with('success', 'Vente ajoutée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vente $vente)
    {
        return view('dashboard.ventes.show', compact('vente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vente $vente)
    {
        return view('dashboard.ventes.edit', compact('vente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vente $vente)
    {
        // Validation des données du formulaire
        $request->validate([
            'typebien' => 'required|string',
            'lienmap' => 'nullable|url|max:255',
            'imgvente' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'prixvente' => 'required|numeric',
            'superficie' => 'required|numeric',
            'mesure_superficie' => 'required|string|in:m²,ha',
            'nbrepieces' => 'nullable|string',
            'localisation' => 'required|string|max:255',
            'plusieursimgs' => 'nullable|array',
            'plusieursimgs.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'lienvideo' => 'nullable|url',
        //     // 'documents' => 'nullable|array',
        //     // 'documents' => 'nullable|array', // S'assurer que les documents sont un tableau
        //     // 'documents.*' => 'in:acd,adu',
            'content' => 'required|string',
        ]);

        // dd($request->all()); 

        //Mise à jour de l'image principale si un nouveau fichier est fourni
        if ($request->hasFile('imgvente')) {
            // Supprimer l'ancienne image si elle existe
            if ($vente->imgvente && file_exists(public_path('uploads/ventes/' . $vente->imgvente))) {
                unlink(public_path('uploads/ventes/' . $vente->imgvente));
            }

            // Sauvegarde de la nouvelle image principale
            $file = $request->file('imgvente');
            $extension = $file->getClientOriginalExtension();
            $imagenameone = uniqid() . '.' . $extension;
            $file->move('uploads/ventes/', $imagenameone);
            $vente->imgvente = $imagenameone;  // Met à jour le chemin de l'image
        }

        // // Mise à jour des images multiples

        if ($request->hasFile('plusieursimgs')) {

            // Supprimer les anciennes images multiples si elles existent
            if ($vente->plusieursimgs) {
                $oldImages = json_decode($vente->plusieursimgs);  // Récupère les anciens chemins d'images
                foreach ($oldImages as $oldImage) {
                    if (file_exists(public_path('uploads/ventes/' . $oldImage))) {
                        unlink(public_path('uploads/ventes/' . $oldImage));  // Suppression de chaque image existante
                    }
                }
            }

            // Nouveau tableau pour les chemins des images téléchargées
            $plusieursimgsPaths = [];

            foreach ($request->file('plusieursimgs') as $image) {
                // Récupère l'extension du fichier
                $extension = $image->getClientOriginalExtension();
                // Crée un nom unique pour l'image avec uniqid()
                $imagename = uniqid('img_', true) . '.' . $extension;

                // Déplace le fichier téléchargé vers un répertoire spécifique
                $image->move('uploads/ventes', $imagename);

                // Ajoute le chemin du fichier à la liste des chemins
                $plusieursimgsPaths[] = $imagename;
            }
        }

        // Récupère les documents s'ils existent
        $documents = $request->input('documents', []);

        // Mise à jour des champs de la vente
        $vente->typebien = $request->typebien;
        $vente->lienmaps = $request->lienmap;
        $vente->prixvente = $request->prixvente;
        $vente->superficie = $request->superficie . ' ' . $request->mesure_superficie;
        $vente->nbrepieces = $request->nbrepieces;
        $vente->localisation = $request->localisation;
        $vente->lienvideo = $request->lienvideo;
        $vente->documents = json_encode($documents);  // Mise à jour des documents
        $vente->content = $request->content;

        //Si de nouvelles images multiples ont été envoyées, met à jour le champ
        if (!empty($plusieursimgsPaths)) {
            $vente->plusieursimgs = json_encode($plusieursimgsPaths);  // Stocke les chemins des nouvelles images
        }

        // Sauvegarder les modifications dans la base de données
        $vente->save();

        // Retourner à la page avec un message de succès
        return redirect()->route('ventes.index')->with('success', 'Vente mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vente $vente)
    {
        // Supprimer l'image principale si elle existe
        if ($vente->imgvente && file_exists(public_path('uploads/ventes/' .$vente->imgvente))) {
            unlink(public_path('uploads/ventes/' .$vente->imgvente)); // Supprimer l'image principale du système de fichiers
        }

        // Supprimer les images multiples si elles existent
        if ($vente->plusieursimgs) {
            $images = json_decode($vente->plusieursimgs, true);
            foreach ($images as $image) {
                if (file_exists(public_path('uploads/ventes/' . $image))) {
                    unlink(public_path('uploads/ventes/' . $image)); // Supprimer chaque image multiple du système de fichiers
                }
            }
        }

        $vente->delete();

        // Rediriger vers la liste des produits avec un message de succès
        return redirect()->route('ventes.index')->with('success', 'Biens immobilier supprimé avec succès');
    }
}
