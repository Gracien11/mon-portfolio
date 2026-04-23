<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Affiche la liste des projets sur la page d'accueil (Front-end).
     */
    public function index()
    {
        $projects = Project::all();
        return view('welcome', compact('projects'));
    }

    /**
     * NOUVEAU : Affiche la page de gestion des projets (Back-end/Admin).
     */
    public function adminIndex()
    {
        // On récupère les projets pour les afficher dans le tableau d'administration
        $projets = Project::all();
        return view('admin.projects', compact('projets'));
    }

    /**
     * Enregistre un nouveau projet (CREATE).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'nullable|string',
            'lien_github' => 'nullable|url',
        ]);

        Project::create($validated);

        return redirect()->back()->with('success', 'Projet ajouté avec succès !');
    }

    /**
     * Supprime un projet (DELETE).
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->back()->with('success', 'Projet supprimé !');
    }

    // Tu peux garder les fonctions show, edit et update si tu prévois
    // de faire des pages de modification séparées plus tard.
    public function show(string $id)
    {
        $project = Project::findOrFail($id);
        return view('projects.show', compact('project'));
    }

    public function edit(string $id)
    {
        $project = Project::findOrFail($id);
        return view('projects.edit', compact('project'));
    }

   public function update(Request $request, string $id)
{
    // 1. On trouve le projet par son ID
    $project = Project::findOrFail($id);

    // 2. On valide toutes les données (Titre, Description, Image et GitHub)
    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'required',
        'image' => 'nullable|string',
        'lien_github' => 'nullable|url',
    ]);

    // 3. On met à jour la base de données
    $project->update($validated);

    // 4. On redirige avec le message de confirmation
    return redirect()->back()->with('success', 'Le projet a été modifié avec succès !');
}
}
