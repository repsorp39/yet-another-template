<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CandidatController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $req)
    {
        $codefil = $req->query("codefil");
        $candidats = Candidat::whereCodefil($codefil)->get();
        $filieres = Filiere::all();
        return view('candidats.index', compact("candidats", "filieres"));
    }

    public function create(): View
    {
        $filieres = Filiere::all();
        return view('candidats.create', compact("filieres"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'min:3', 'max:255'],
            'prenom' => ['required', 'string', 'min:3', 'max:255'],
            'datenais' => ['required', 'date'],
            'ville' => ['required', 'string', 'min:3', 'max:255'],
            'sexe' => ['required'],
            'codefil' => ['required', 'exists:filieres,codefil']
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'La localisation est obligatoire.',
        ]);

        $candidat = Candidat::create($validated);

        return redirect()
            ->route('candidat.index', $candidat)
            ->with('success', 'L\'element a ete cree avec succes.');
    }

    public function rechercher(Request $request)
    {
        $motCle = $request->input('recherche');
        $marches = Candidat::where('nom', 'like', '%' . $motCle . '%')->get();
        return view('candidats.index', compact('candidats'));
    }

    public function upload(Request $req)
    {
        $req->validate([
            'file' => 'required|file|mimes:jpg,png,pdf|max:2048'
        ]);
        $file = $req->file('file');

        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('uploads', $filename, 'public');
        $file_url = "http://localhost:8000/storage/uploads/" . $filename;
        // redirect($file_url);
        return back()->with('success', "File uploaded successfully!' --> $file_url");
    }
}
