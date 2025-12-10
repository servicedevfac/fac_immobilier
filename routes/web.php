<?php

use App\Http\Controllers\ArticleController;

use App\Http\Controllers\CategorieController;
use App\Http\Controllers\DashController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;

//****** Home *******//
Route::get('/', [HomeController::class, 'accueil'])->name('accueil');
Route::get('/a-propos', [HomeController::class, 'apropos'])->name('apropos');
Route::get('/offres', [HomeController::class, 'offres'])->name('offres');
Route::get('/offres/details-offres-vente/{slug}', [HomeController::class, 'detailsoffresvente'])->name('detailsoffresvente');
Route::get('/offres/details-offres-location/{slug}', [HomeController::class, 'detailsoffreslocation'])->name('detailsoffreslocation');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/conseils', [HomeController::class, 'conseils'])->name('conseils');
Route::get('/conseils/{slug}', [HomeController::class, 'conseilshow'])->name('conseils.show');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact_store', [HomeController::class, 'store_contact'])->name('contact.store');


//****** Dashboard *******//

Route::get('/dashboard', [DashController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('/dashboard')->middleware('auth')->group(function () {

    // Categories //
    Route::resource('categories', CategorieController::class);

    // Articles //
    Route::resource('articles', ArticleController::class);
    Route::post('articles/{id}/toggle', [ArticleController::class, 'togglePublication'])->name('articles.toggle');
    Route::post('/articles/{article}/upload-image', [ArticleController::class, 'uploadImage'])->name('articles.uploadImage');
    Route::delete('images/{image}', [ArticleController::class, 'destroy_photo'])->name('images.destroy');
    

    Route::group(['middleware' => ['role:superadmin|admin']], function() {

        // Devis //
        Route::get('devis', [DevisController::class, 'index'])->name('devis.index');
        Route::get('devis/{devis}', [DevisController::class, 'show'])->name('devis.show');
        Route::delete('devis/{devis}', [DevisController::class, 'destroy'])->name('devis.destroy');

        //Vente
        Route::resource('ventes', VenteController::class);

        //Location
        Route::resource('locations', LocationController::class);

        // Utilisateurs //
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::get('users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::get('users/{userId}/delete', [UserController::class, 'destroy'])->name('users.destroy');

    });

    Route::group(['middleware' => ['role:superadmin']], function() {
    
        // Roles //
        Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::get('roles/{roleId}/delete', [RoleController::class, 'destroy'])->name('roles.destroy');
        Route::get('roles/{roleId}/give-permissions', [RoleController::class, 'addPermissionToRole'])->name('roles.addPermissionToRole');
        Route::put('roles/{roleId}/give-permissions', [RoleController::class, 'givePermissionToRole'])->name('roles.givePermissionToRole');


        // Permissions //
        Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::get('permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
        Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store');
        Route::get('permissions/{permission}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
        Route::put('permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update');
        Route::get('permissions/{permissionId}/delete', [PermissionController::class, 'destroy'])->name('permissions.destroy');
    });

    

    // Profile //
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
