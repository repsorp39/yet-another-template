<?php

namespace App\Http\Controllers;

use App\Models\Vendeur;
use App\Models\Marche;
use Illuminate\Http\Request;
use Illuminate\View\View;


class VendeurController extends Controller
{

    /**
     * Show the form for creating a new resource.
     */
        public function create(): View
    {
        $marches = Marche::all();
        return view('vendeurs.create',compact('marches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'min:3', 'max:255'],
            'prenom' => ['required', 'string', 'min:3', 'max:255'],
            'marche_id' => ['required', 'exists:marches,id'],
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'marche_id.required' => 'Le marche associe est obligatoire.',
            'marche_id.exists' => 'Le marché selectionne est introuvable.',
        ]);

        Vendeur::create($validated);

        return redirect()
            ->route('marches.index')
            ->with('success', 'L\'element a ete cree avec succes.');
    }
}
