<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleImage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\File;

class ArticleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return[
            new Middleware('permission:view articles', ['only' => ['index']]),
            new Middleware('permission:create articles', ['only' => ['create']]),
            new Middleware('permission:show articles', ['only' => ['show']]),
            new Middleware('permission:edit articles', ['only' => ['edit']]),
            new Middleware('permission:delete articles', ['only' => ['destroy']]),
        ];
    }

    public function index()
    {
        $articles = Article::all();
        return view('dashboard.articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    
    public function create()
    {
        $categories = Category::all();
        return view('dashboard.articles.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'imgarticle' => 'required|mimes:jpeg,jpg,png|max:2048',
            'id_category' => 'required',
            'content' => 'required|string',
        ]);

        if($request->has('imgarticle'))
        {
            $file = $request->file('imgarticle');
            $extension = $file->getClientOriginalExtension();

            $imagename = "articles_".time().'.'.$extension;
            $file->move('uploads/articles/', $imagename);
        }


        $article = new Article();
        $article->titre = $request->titre;
        $article->slug = Str::slug($request->get('titre'),'-');
        $article->contenu = $request->content;
        $article->image = $imagename; 
        $article->statut = true;  // L'article est par défaut inactif
        $article->user_id = Auth::id();  // Associer l'article à l'utilisateur authentifié
        $article->category_id = $request->id_category;
        $article->save();

        return redirect()->route('articles.index')->with('message', 'L\'article bien été enregistré');
    }

    /**
     * Display the specified resource.
     */

    public function show(Article $article)
    {
        $articleImages = ArticleImage::where('article_id', $article->id)->get();

        return view('dashboard.articles.show', compact('article','articleImages'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(Article $article)
    {
        $categories = Category::all();
        return view('dashboard.articles.edit', compact('article', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'imgarticle' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'id_category' => 'required|exists:categories,id',
            'content' => 'required|string',
        ]);

        // Si une nouvelle image est téléchargée
        if ($request->has('imgarticle')) {
            $image = $request->file('imgarticle');
            $extension = $image->getClientOriginalExtension();

            $imagename = "articles_".time().'.'.$extension;
            $image->move('uploads/articles/', $imagename);

        } else {
            // Si aucune image n'est téléchargée, garder l'ancienne image
            $imagename = $article->image;
        }

        $article->titre = $request->titre;
        $article->slug = Str::slug($request->get('titre'),'-');
        $article->contenu = $request->content;
        $article->image = $imagename; 
        $article->category_id = $request->id_category;
        $article->user_id = Auth::id();
        $article->save();
    
        return redirect()->route('articles.index')->with('status', 'Article mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $article->deleted_by = Auth::id();  // Vous pouvez aussi utiliser Auth::id() pour l'ID de l'utilisateur
        $article->save();

        $article->delete();

        // Rediriger vers la liste des produits avec un message de succès
        return redirect()->route('articles.index')->with('success', 'Article supprimé avec succès');
    }

    public function togglePublication($id)
    {
        $article = Article::findOrFail($id);

        // Bascule l'état de publication
        $article->statut = !$article->statut;
        $article->save();

        return redirect()->route('articles.index')->with('success', $article->statut ? 'Article publié avec succès!' : 'Article dépublié avec succès!');
    }

    public function uploadImage(Request $request, Article $article)
    {
        $request->validate([
            'image' => 'required|array|min:1|max:10',
            'image.*' => 'mimes:jpg,jpeg,png|max:2048',
        ]);

        $articleimage = new ArticleImage();
        $articleimage->article_id = $article->id;
        
        if ($request->hasFile('image')) {
            $imageNames = [];
            foreach ($request->file('image') as $image) {
                $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

                $image->move(public_path('uploads/articles/photos'), $imageName); 
                $imageNames[] = $imageName;
            }

            // Enregistrement des images sous forme de chaîne (JSON)
            $articleimage->filename = json_encode($imageNames);
        }

        $articleimage->save();

        return back()->with('success', 'Image ajoutée avec succès');
    }

    public function destroy_photo($id)
    {
        // Récupérer l'image à supprimer
        $image = ArticleImage::findOrFail($id);

        // Supprimer l'image du disque
        $imagePath = public_path('uploads/articles/photos/' . $image->filename);
        if (File::exists($imagePath)) {
            unlink($imagePath); // Supprimer le fichier physique
        }

        // Supprimer l'entrée de l'image dans la base de données
        $image->delete();

        // Rediriger avec un message de succès
        return redirect()->back()->with('success', 'Image supprimée avec succès.');
    }


}