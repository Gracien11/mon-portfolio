<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'sujet' => 'required|string|max:255',
            'message' => 'required',
        ]);

        Message::create($validated);

        return redirect()->back()->with('success', 'Message envoyé avec succès !');
    }
    public function index()
        {
            // On récupère tous les messages du plus récent au plus ancien
            $messages = Message::orderBy('created_at', 'desc')->get();

            // On les envoie à une nouvelle vue qu'on va créer
            return view('admin.messages', compact('messages'));
        }

        public function destroy($id)
{
    // On cherche le message par son ID et on le supprime
    $message = Message::findOrFail($id);
    $message->delete();

    // On revient sur la page avec un message de confirmation
    return redirect()->back()->with('success', 'Le message a été supprimé avec succès !');
}
}
