<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    // Formulaire de postulation
    public function create($offer_id)
    {
        $offer = Offer::findOrFail($offer_id);
        return view('offers.postuler', compact('offer'));
    }

    // Sauvegarde de la postulation
    public function store(Request $request, $offer_id)
    {
        $request->validate([
            'cv' => 'required|mimes:pdf|max:2048', // max 2 Mo
        ]);

        // Sauvegarde du fichier dans storage/app/public/cvs
        $cvPath = $request->file('cv')->store('cvs', 'public');

        Application::create([
            'user_id'  => auth()->id(),
            'offer_id' => $offer_id,
            'cv'       => $cvPath, // exemple : "cvs/moncv.pdf"
        ]);

        return redirect()->route('welcome')->with('success', 'Votre candidature a été envoyée avec succès 🎉');
    }

    // Liste pour admin
    public function index()
    {
        $applications = Application::with(['offer', 'user'])->get();
        return view('application.adminapplication', compact('applications'));
    }

    // Téléchargement du CV
    public function downloadCV($id)
    {
        $application = Application::findOrFail($id);

        $path = storage_path('app/public/' . $application->cv);

        if (file_exists($path)) {
            return response()->download($path);
        }

        return redirect()->back()->with('error', 'CV introuvable.');
    }

    // Liste (admin, version triée)
    public function indexx()
    {
        $applications = Application::with(['offer','user'])->latest()->get();
        return view('application.adminapplication', compact('applications'));
    }

    // Détails
    public function show($id)
    {
        $application = Application::with(['offer','user'])->findOrFail($id);
        return view('admin.applications.show', compact('application'));
    }

    // Changer le statut
    public function updateStatus(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        $application->status = $request->status;
        $application->save();

        return redirect()->back()->with('success', 'Statut mis à jour avec succès !');
    }

    // Mes candidatures (utilisateur connecté)
    public function myApplications()
    {
        $applications = auth()->user()
            ->applications()
            ->with('offer')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('application.myapplications', compact('applications'));
    }

    // Edition
    public function edit(Application $application)
    {
        if ($application->user_id !== auth()->id()) {
            abort(403);
        }
        return view('application.edit', compact('application'));
    }

    // Mise à jour
    public function update(Request $request, Application $application)
    {
        if ($application->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'cv' => 'nullable|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('cv')) {
            // Supprimer l’ancien CV si existe
            if ($application->cv && Storage::disk('public')->exists($application->cv)) {
                Storage::disk('public')->delete($application->cv);
            }

            // Sauvegarde du nouveau CV
            $cvPath = $request->file('cv')->store('cvs', 'public');
            $application->cv = $cvPath;
        }

        $application->save();

        return redirect()->route('applications.my')->with('success', 'Votre candidature a été mise à jour.');
    }

    // Suppression
    public function destroy(Application $application)
    {
        if ($application->user_id !== auth()->id()) {
            abort(403);
        }

        if ($application->cv && Storage::disk('public')->exists($application->cv)) {
            Storage::disk('public')->delete($application->cv);
        }

        $application->delete();

        return redirect()->route('applications.my')->with('success', 'Votre candidature a été supprimée.');
    }
}
