<?php

namespace App\Http\Controllers;
use App\Models\Ticket;

use Illuminate\Http\Request;

class TicketReplyController extends Controller
{
    public function store(Request $request, Ticket $ticket){
        $validated = $request->validate([
             'content' => 'required|string' ,
             'misc'    => 'nullable|file|max:5120'
        ]);
        if ($request->hasFile('misc')){
            $validated['misc']= $request->file('misc')->store('replies','public');
        }
        $ticket->replies()->create([
            'user_id' => auth()->id(),
            'content' => $validated['content'],
            'misc'    => $validated['misc'] ?? null,
        ]);
        return redirect()->route('tickets.show', $ticket)->with('success', 
            'Réponse envoyée!');
    }
}
