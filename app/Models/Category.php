<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['titre', 'slug', 'description'];
    
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($category) {
            $category->articles()->each(function ($article) {
                $article->delete(); // Soft delete des modules liés
            });
        });
    }

	public function articles()
    {
        return $this->hasMany(Article::class)->withTrashed(); 
    }
}
