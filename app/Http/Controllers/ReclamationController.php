<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reclamation;
class ReclamationController extends Controller
{
  // Afficher la liste des réclamations de l'étudiant
    public function index()
    {
        $reclamations = auth()->user()->reclamations()->latest()->paginate(10);
        return view('reclamation.index', compact('reclamations'));
    }

    // Formulaire création réclamation
    public function create()
    {
        return view('reclamation.create');
    }

    // Stocker la réclamation
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        auth()->user()->reclamations()->create([
            'title' => $request->title,
            'message' => $request->message,
        ]);

        return redirect()->route('reclamations.index')->with('success', 'Réclamation envoyée avec succès.');
    }

    // Supprimer une réclamation
    public function destroy(Reclamation $reclamation)
    {
        if ($reclamation->user_id !== auth()->id()) {
            abort(403);
        }

        $reclamation->delete();

        return redirect()->route('reclamations.index')->with('success', 'Réclamation supprimée.');
    } 
    
    
    // Affiche le formulaire d'édition
public function edit(Reclamation $reclamation)
{
    // Vérifier que l'utilisateur est bien le propriétaire
   
    return view('reclamation.edit', compact('reclamation'));
}

// Met à jour la réclamation
public function update(Request $request, Reclamation $reclamation)
{
    

    $request->validate([
        'title' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    $reclamation->update([
        'title' => $request->title,
        'message' => $request->message,
    ]);

    return redirect()->route('reclamations.index')->with('success', 'Réclamation modifiée avec succès !');
}



// Liste toutes les réclamations
    public function indexx()
    {
        $reclamations = Reclamation::orderBy('created_at', 'desc')->paginate(10);
        return view('reclamation.listereclamations', compact('reclamations'));
    }

    // Mettre à jour le statut (accepter/refuser)
    public function updateStatus(Request $request, $id)
{ 
    $request->validate([
    'status' => 'required|in:EN_ATTENTE,ACCEPTEE,REFUSE',
]);


    $reclamation = Reclamation::findOrFail($id);
    $reclamation->status = $request->status;
    $reclamation->save();

    return redirect()->route('reclamationss.index')->with('success', 'Statut de la réclamation mis à jour.');
}

}
