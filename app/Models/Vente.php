<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = [
        'typebien', 'lienmaps', 'imgvente', 'prixvente', 'superficie', 
        'nbrepieces', 'localisation', 'plusieursimgs', 'lienvideo', 'content', 'slug'
    ];


    public static function boot()
    {
        parent::boot();

        static::creating(function ($vente) {
            // Générer un slug de base à partir du titre
            // $slug = Str::slug($vente->titre);
            $slug = Str::slug($vente->localisation);

            // Vérifier si le slug existe déjà et ajouter un suffixe si nécessaire
            $count = Vente::where('slug', 'like', $slug.'%')->count();
            if ($count > 0) {
                // Ajouter un suffixe comme un numéro (par exemple, "slug-2")
                $slug = $slug.'-'.$count+1;
            }

            $vente->slug = $slug;
        });
    }
}
