<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Status;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketReportController extends Controller
{
    public function index()
    {
        $statuses = Status::all();
        $categories = Category::all();

        return view('tickets.reports', compact('statuses', 'categories'));
    }

    public function data(Request $request)
    {
        $period = $request->get('period', 'all');
        $base = Ticket::query();

        if ($period === 'week') {
            $base->where('created_at', '>=', now()->subWeek());
        } elseif ($period === 'month') {
            $base->where('created_at', '>=', now()->subMonth());
        }

        if ($request->filled('status_filter')) {
            $base->whereHas('status', fn ($q) => $q->where('name', $request->status_filter));
        }
        if ($request->filled('category_filter')) {
            $base->whereHas('category', fn ($q) => $q->where('name', $request->category_filter));
        }

        $tickets = (clone $base)->with('status', 'category', 'creator', 'handler')
            ->latest()
            ->get()
            ->map(fn ($t) => [
                'id'         => $t->id,
                'title'      => $t->title,
                'status'     => $t->status->label ?? $t->status->name,
                'category'   => $t->category->label ?? $t->category->name,
                'creator'    => $t->creator?->displayName() ?? $t->creator?->matricule,
                'handler'    => $t->handler?->displayName() ?? $t->handler?->matricule ?? '—',
                'created_at' => $t->created_at->format('d/m/Y H:i'),
            ]);

        $staffRaw = (clone $base)
            ->whereNotNull('handled_by')
            ->join('users', 'tickets.handled_by', '=', 'users.id')
            ->join('statuses', 'tickets.status_id', '=', 'statuses.id')
            ->selectRaw('
                users.id, users.name, users.matricule,
                count(*) as total,
                sum(case when statuses.name = "resolved" then 1 else 0 end) as resolved,
                sum(case when statuses.name in ("active", "ongoing") then 1 else 0 end) as pending,
                max(tickets.updated_at) as last_activity_raw
            ')
            ->groupBy('users.id', 'users.name', 'users.matricule')
            ->get();

        $staff = $staffRaw->map(fn ($s) => [
            'id'            => $s->id,
            'name'          => $s->name,
            'matricule'     => $s->matricule,
            'total'         => $s->total,
            'resolved'      => $s->resolved,
            'pending'       => $s->pending,
            'last_activity' => $s->last_activity_raw ? \Carbon\Carbon::parse($s->last_activity_raw)->diffForHumans() : '—',
        ]);

        $teamTotal = $staffRaw->sum('total');
        $teamResolved = $staffRaw->sum('resolved');
        $teamLastActivityRaw = $staffRaw->max('last_activity_raw');

        $summary = [
            'total'            => $teamTotal,
            'resolved'         => $teamResolved,
            'pending'          => $staffRaw->sum('pending'),
            'resolution_rate'  => $teamTotal > 0 ? round($teamResolved / $teamTotal * 100, 1) : 0,
            'last_activity'    => $teamLastActivityRaw ? \Carbon\Carbon::parse($teamLastActivityRaw)->diffForHumans() : '—',
        ];

        return response()->json(['tickets' => $tickets, 'staff' => $staff, 'summary' => $summary]);
    }
}