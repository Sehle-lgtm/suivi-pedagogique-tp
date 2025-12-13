<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnseignantController extends Controller
{
    // Afficher la liste des enseignants
  public function index()
{
    $enseignants = Enseignant::withCount('etudiants')->latest()->get();
    return view('professeur', compact('enseignants')); // ← Changez ici
}

    // Afficher le formulaire de création
    public function create()
    {
        return view('enseignants.create');
    }

    // Enregistrer un nouvel enseignant
    public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|string|max:20|unique:enseignants',
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'specialite' => 'required|string|max:100',
            'date_embauche' => 'required|date',
        ]);

        Enseignant::create($validated);

        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant créé avec succès !');
    }

    // Afficher un enseignant spécifique
    public function show($id)
    {
        $enseignant = Enseignant::with('etudiants')->findOrFail($id);
        return view('enseignants.show', compact('enseignant'));
    }

    // Afficher le formulaire d'édition
    public function edit($id)
    {
        $enseignant = Enseignant::findOrFail($id);
        return view('enseignants.edit', compact('enseignant'));
    }

    // Mettre à jour un enseignant
    public function update(Request $request, $id)
    {
        $enseignant = Enseignant::findOrFail($id);

        $validated = $request->validate([
            'matricule' => 'required|string|max:20|unique:enseignants,matricule,' . $id,
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'specialite' => 'required|string|max:100',
            'date_embauche' => 'required|date',
        ]);

        $enseignant->update($validated);

        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant mis à jour avec succès !');
    }

    // Supprimer un enseignant
    public function destroy($id)
    {
        $enseignant = Enseignant::findOrFail($id);
        $enseignant->delete();

        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant supprimé avec succès !');
    }

    // Afficher les étudiants d'un enseignant
    public function etudiants($id)
    {
        $enseignant = Enseignant::with('etudiants')->findOrFail($id);
        return view('enseignants.etudiants', compact('enseignant'));
    }

    // Rechercher des enseignants
    public function search(Request $request)
    {
        $query = $request->get('q');
        $enseignants = Enseignant::where('nom', 'LIKE', "%{$query}%")
            ->orWhere('prenom', 'LIKE', "%{$query}%")
            ->orWhere('matricule', 'LIKE', "%{$query}%")
            ->orWhere('specialite', 'LIKE', "%{$query}%")
            ->get();

        return view('enseignants.search', compact('enseignants', 'query'));
    }

    // Enseignants sans étudiants
    public function sansEtudiants()
    {
        $enseignants = Enseignant::doesntHave('etudiants')->get();
        return view('enseignants.sans-etudiants', compact('enseignants'));
    }

    // Statistiques
    public function statistiques()
    {
        $stats = [
            'total' => Enseignant::count(),
            'par_specialite' => Enseignant::select('specialite', DB::raw('COUNT(*) as total'))
                ->groupBy('specialite')
                ->get(),
            'avec_etudiants' => Enseignant::has('etudiants')->count(),
            'sans_etudiants' => Enseignant::doesntHave('etudiants')->count(),
        ];

        return view('enseignants.statistiques', compact('stats'));
    }

    // API Methods
    public function apiIndex()
    {
        return response()->json(Enseignant::all());
    }

    public function apiShow($id)
    {
        return response()->json(Enseignant::with('etudiants')->findOrFail($id));
    }

    public function apiStats()
    {
        return response()->json([
            'total' => Enseignant::count(),
            'par_specialite' => Enseignant::select('specialite', DB::raw('COUNT(*) as total'))
                ->groupBy('specialite')
                ->get(),
        ]);
    }
}
