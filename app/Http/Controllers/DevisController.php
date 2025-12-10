<?php

namespace App\Http\Controllers;

use App\Models\Devis;
use Illuminate\Http\Request;

class DevisController extends Controller
{
    public function index()
    {
        $devis = Devis::all();
        return view('dashboard.devis.index', compact('devis'));
    }
    
    public function show(Devis $devis)
    {
        return view('dashboard.devis.show', compact('devis')); 
    }

    public function destroy(Devis $devis)
    {
        $devis->delete();
        return redirect()->route('devis.index')->with('status', 'Devis supprimé avec succès');
    }
}
