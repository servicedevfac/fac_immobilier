<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Location extends Model
{
    protected $fillable = [
        'typebien', 'lienmaps', 'imglocation', 'prixlocation', 'superficie', 
        'nbrepieces', 'localisation', 'plusieursimgs', 'lienvideo', 'content', 'slug'
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($location) {
            // Générer un slug de base à partir du titre
            $slug = Str::slug($location->localisation);

            // Vérifier si le slug existe déjà et ajouter un suffixe si nécessaire
            $count = Location::where('slug', 'like', $slug.'%')->count();
            if ($count > 0) {
                // Ajouter un suffixe comme un numéro (par exemple, "slug-2")
                $slug = $slug.'-'.$count+1;
            }

            $location->slug = $slug;
        });
    }
}
