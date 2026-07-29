<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Status;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::all();
        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories =  Category::where('is_active', true)->get();
        $statuses =  Status::where('is_active', true)->get();
        return view('tickets.create', compact('statuses','categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'    => 'required',
            'content'  => 'required',
            'email'    => 'nullable|email|required_without:phone',
            'phone'    => 'nullable|string|max:20|required_without:email',
            'misc'     => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf,doc,docx|max:5120',
            'category' => [
                'required',
                Rule::exists('categories','name')->where('is_active',true)
            ],
            'status'   => [
                'required',
                Rule::exists('statuses','name')->where('is_active',true)
            ]
        ]);

        $validated['created_by'] = auth()->id();
        
        Ticket::create($validated);
        return redirect()->route('tickets.index')->with('success',
        'Le ticket est soumis avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $statuses =  Status::where('is_active', true)->get();
        $categories =  Category::where('is_active', true)->get();
        $ticket = Ticket::findOrFail($id);
        return view('tickets.edit', comapct('ticket','statuses','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required',
            'content' => 'required',
            'category' => [
                'required',
                Rule::exists('categories','name')->where('is_active',true)
            ],
            'status'   => [
                'required',
                Rule::exists('statuses','name')->where('is_active',true)
            ]
        ]);
        $ticket = Ticket::findOrFail($id);
        $ticket->update($validated);

        return redirect()->route('tickets.index')->with('success',
        'Le ticket a été mis à jour avec succes!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $ticket=Ticket::findOrFail($id);
        $ticket->delete();

        return redirect()->route('tickets.index')->with('success',
        'Le ticket a été supprimée avec succes!');
    }
}
