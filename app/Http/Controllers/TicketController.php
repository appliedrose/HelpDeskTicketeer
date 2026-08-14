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
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = ($user->isAdmin() || $user->isStaff())
            ? Ticket::query()
            : Ticket::where('created_by', $user->id);

        if ($request->filled('status')) {
            $query->whereHas('status', fn ($q) => $q->where('name', $request->status));
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->whereIn('name', (array) $request->category));
        }

        $tickets = $query->with('category', 'status', 'creator', 'handler')->latest()->get();
        $statuses = Status::all();
        $categories = Category::all();

        if ($request->boolean('ajax')) {
            return view('tickets.partials._list', compact('tickets', 'statuses'));
        }

        return view('tickets.index', compact('tickets', 'statuses', 'categories'));
    }
    /**
     * Shows stats to the admin
     */
    public function dashboard(){

        return(view('tickets.dashboard'));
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
            'email'    => 'nullable|email',
            'content'  => 'required',
            'misc'     => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf,doc,docx|max:5120',
            'category_id' => [
                'required',
                Rule::exists('categories','id')->where('is_active',true)
            ],
        ]);

        if ($request->hasFile('misc')){
            $validated['misc'] = $request->file('misc')->store('tickets', 'public');
        }
        $validated['status_id']  = Status::where('name','active')->value('id');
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
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isStaff() && 
            $ticket->created_by !== $user->id) { abort(403); }
            
        $ticket->load('replies.user', 'category', 'status', 'creator');
        return view('tickets.show', compact('ticket'));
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


    // Changes the ticket status to cancelled
    public function cancel(Ticket $ticket)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isStaff() && $ticket->created_by !== $user->id) {
            abort(403);
        }
        $ticket->update(['status_id' => status_id('cancelled')]);

        return redirect()->back()->with('success', 'Ticket annulé.');
    }

    //fills out the handled_by field
    public function takeCharge(Ticket $ticket)
    {
        $ticket->update([
            'handled_by' => auth()->id(),
            'status_id'  => status_id('ongoing')
        ]);
        return redirect()->back()->with('success', 'Ticket pris en charge.');
    }
    // frees handled_by field
    public function release(Ticket $ticket)
    {
        $ticket->update([
            'handled_by' => null, "status_id" => status_id('active'),
        ]);
        return redirect()->back()->with('success', 'Ticket relâché.');
    }

    //changes the status
    public function markStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status_id' => ['required', Rule::exists('statuses', 'id')],
        ]);
        $ticket->update(['status_id' => $validated['status_id']]);

        return redirect()->back()->with('success', 'Statut mis à jour.');
    }

    
}
