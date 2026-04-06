<?php

namespace App\Http\Controllers;

use App\Models\Marche;
use Illuminate\Http\Request;
use Illuminate\View\View;


class MarcheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $marches = Marche::all();
        return view('marches.index', compact("marches"));
    }

    public function create(): View
    {
        return view('marches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'min:3', 'max:255'],
            'localisation' => ['required', 'string', 'min:3', 'max:255'],

        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'localisation.required' => 'La localisation est obligatoire.',
        ]);

        $marche = Marche::create($validated);

        return redirect()
            ->route('marches.index', $marche)
            ->with('success', 'L\'element a ete cree avec succes.');
    }

    public function show(Marche $marche): View
    {
        // $marche->load('vendeur');

        return view('marches.show', compact('marche'));
    }

    public function delete(Request $req, int $marche)
    {
        Marche::destroy($marche);
        return back()->with("success", "Marché supprimé avec succès");
    }

    public function editForm(Marche $marche)
    {
        return view("marches.edit", compact("marche"));
    }

    public function edit(Request $request, int $marcheId)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'min:3', 'max:255'],
            'localisation' => ['required', 'string', 'min:3', 'max:255'],

        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'localisation.required' => 'La localisation est obligatoire.',
        ]);

        Marche::find($marcheId)->update($validated);

        return redirect(route("marches.index"))->with("success", "Marcher éditer avec succès.");
    }

    public function rechercher(Request $request)
    {
        $motCle = $request->input('recherche');
        $marches = Marche::where('nom', 'like', '%' . $motCle . '%')->get();
        return view('marches.index', compact('marches'));
    }
}
