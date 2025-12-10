<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locations = Location::all();
        return view('dashboard.locations.index', compact('locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.locations.create');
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
            'imglocation' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'prixlocation' => 'required|numeric',
            'superficie' => 'required|numeric',
            'mesure_superficie' => 'required|string|in:m²,ha',
            'nbrepieces' => 'nullable|string',
            'localisation' => 'required|string|max:255',
            'plusieursimgs' => 'nullable|array',
            'plusieursimgs.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'lienvideo' => 'nullable|url',
            'documents' => 'array', // S'assurer que les documents sont un tableau
            'documents.*' => 'in:ACD,ADU',
            'content' => 'required|string',
        ]);

        // Sauvegarde de l'image principale
        if ($request->hasFile('imglocation')) {
            $file = $request->file('imglocation');
            $extension = $file->getClientOriginalExtension();
            $imagenameone = uniqid() . '.' . $extension;
            $file->move('uploads/locations/', $imagenameone);
        }

        $plusieursimgsPaths = [];
        if ($request->hasFile('plusieursimgs')) {
            foreach ($request->file('plusieursimgs') as $image) {
                // Récupère l'extension du fichier
                $extension = $image->getClientOriginalExtension();
                // Crée un nom unique pour l'image avec uniqid()
                $imagename = uniqid('img_', true) . '.' . $extension;

                // Déplace le fichier téléchargé vers un répertoire spécifique
                $image->move('uploads/locations/', $imagename);

                // Ajoute le chemin du fichier à la liste des chemins
                $plusieursimgsPaths[] = $imagename;
            }
        }

        $documents = $request->input('documents');

        // Création de la location
        $location = new Location();
        $location->typebien = $request->typebien;
        $location->lienmaps = $request->lienmap;
        $location->imglocation = $imagenameone;
        $location->prixlocation = $request->prixlocation;
        $location->superficie = $request->superficie . ' ' . $request->mesure_superficie;
        $location->nbrepieces = $request->nbrepieces;
        $location->localisation = $request->localisation;
        $location->plusieursimgs = json_encode($plusieursimgsPaths);  // Stocker les chemins des images dans un tableau JSON
        $location->lienvideo = $request->lienvideo;
        $location->documents = json_encode($documents);
        $location->content = $request->content;

        // Sauvegarder la location dans la base de données
        $location->save();

        // Retourner à la page avec un message de succès
        return redirect()->route('locations.index')->with('status', 'Location enregistrée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Location $location)
    {
        return view('dashboard.locations.show', compact('location'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Location $location)
    {
        return view('dashboard.locations.edit', compact('location'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Location $location)
    {
        // Validation des données du formulaire
        $request->validate([
            'typebien' => 'required|string',
            'lienmap' => 'nullable|url|max:255',
            'imglocation' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'prixlocation' => 'required|numeric',
            'superficie' => 'required|numeric',
            'mesure_superficie' => 'required|string|in:m²,ha',
            'nbrepieces' => 'nullable|string',
            'localisation' => 'required|string|max:255',
            'plusieursimgs' => 'nullable|array',
            'plusieursimgs.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'lienvideo' => 'nullable|url',
            // 'documents' => 'nullable|array', // S'assurer que les documents sont un tableau
            // 'documents.*' => 'in:ACD,ADU, Approbation',
            'content' => 'required|string',
        ]);

        // Mise à jour de l'image principale si un nouveau fichier est fourni
        if ($request->hasFile('imglocation')) {
            // Supprimer l'ancienne image si elle existe
            if ($location->imglocation && file_exists(public_path('uploads/locations/' . $location->imglocation))) {
                unlink(public_path('uploads/locations/' . $location->imglocation));
            }

            // Sauvegarde de la nouvelle image principale
            $file = $request->file('imglocation');
            $extension = $file->getClientOriginalExtension();
            $imagenameone = uniqid() . '.' . $extension;
            $file->move('uploads/locations/', $imagenameone);
            $location->imglocation = $imagenameone;  // Met à jour le chemin de l'image
        }

        // Mise à jour des images multiples
        $plusieursimgsPaths = [];
        if ($request->hasFile('plusieursimgs')) {
            if ($location->plusieursimgs) {
                $oldImages = json_decode($location->plusieursimgs);  // Récupère les anciens chemins d'images
                foreach ($oldImages as $oldImage) {
                    if (file_exists(public_path('uploads/locations/' . $oldImage))) {
                        unlink(public_path('uploads/locations/' . $oldImage));  // Suppression de chaque image existante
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
                $image->move('uploads/locations', $imagename);

                // Ajoute le chemin du fichier à la liste des chemins
                $plusieursimgsPaths[] = $imagename;
            }
        }

        // Récupère les documents s'ils existent
        $documents = $request->input('documents', []);

        // Mise à jour des champs de la location
        $location->typebien = $request->typebien;
        $location->lienmaps = $request->lienmap;
        $location->prixlocation = $request->prixlocation;
        $location->superficie = $request->superficie . ' ' . $request->mesure_superficie;
        $location->nbrepieces = $request->nbrepieces;
        $location->localisation = $request->localisation;
        $location->lienvideo = $request->lienvideo;
        $location->documents = json_encode($documents);  // Mise à jour des documents
        $location->content = $request->content;

        // Si de nouvelles images multiples ont été envoyées, met à jour le champ
        if (!empty($plusieursimgsPaths)) {
            $location->plusieursimgs = json_encode($plusieursimgsPaths);  // Stocke les chemins des nouvelles images
        }

        // Sauvegarder les modifications dans la base de données
        $location->save();

        // Retourner à la page avec un message de succès
        return redirect()->route('locations.index')->with('status', 'location mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Location $location)
    {
        // Supprimer l'image principale si elle existe
        if ($location->imglocation && file_exists(public_path('uploads/locations/' .$location->imglocation))) {
            unlink(public_path('uploads/locations/' .$location->imglocation)); // Supprimer l'image principale du système de fichiers
        }

        // Supprimer les images multiples si elles existent
        if ($location->plusieursimgs) {
            $images = json_decode($location->plusieursimgs, true);
            foreach ($images as $image) {
                if (file_exists(public_path('uploads/locations/' .$image))) {
                    unlink(public_path('uploads/locations/' .$image)); // Supprimer chaque image multiple du système de fichiers
                }
            }
        }

        $location->delete();

        // Rediriger vers la liste des produits avec un message de succès
        return redirect()->route('locations.index')->with('status', 'Biens immobilier supprimé avec succès');
    }
}
