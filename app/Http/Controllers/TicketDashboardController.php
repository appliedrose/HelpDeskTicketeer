<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Models\Category;
use App\Models\Status;
use Illuminate\Http\Request;

class TicketDashboardController extends Controller
{
    public function index()
    {
        $statuses = Status::all();
        $categories = Category::all();

        $staffMembers = auth()->user()->isAdmin()
            ? User::whereHas('role', fn ($q) => $q->whereIn('name', ['staff', 'admin']))->get(['id', 'name', 'matricule'])
            : collect();

        return view('tickets.dashboard', compact('statuses', 'categories', 'staffMembers'));
    }

    public function stats(Request $request)
    {
        $user = auth()->user();
        $period = $request->get('period', 'all');

        $base = Ticket::query();

        if ($period === 'week') {
            $base->where('created_at', '>=', now()->subWeek());
        } elseif ($period === 'month') {
            $base->where('created_at', '>=', now()->subMonth());
        }

        // Determine whose tickets we're scoped to
        $viewingStaffId = null;
        if ($user->isAdmin() && $request->filled('staff_id')) {
            $viewingStaffId = $request->staff_id;
            $base->where('handled_by', $viewingStaffId);
        } elseif ($user->isStaff()) {
            $base->where('handled_by', $user->id);
        }
        // admin with no staff_id => no scoping, global

        // Drill-down filters from the status/category tabs
        if ($request->filled('status_filter')) {
            $base->whereHas('status', fn ($q) => $q->where('name', $request->status_filter));
        }
        if ($request->filled('category_filter')) {
            $base->whereHas('category', fn ($q) => $q->where('name', $request->category_filter));
        }

        $byStatus = (clone $base)
            ->join('statuses', 'tickets.status_id', '=', 'statuses.id')
            ->selectRaw('statuses.name, statuses.label, statuses.color, count(*) as total')
            ->groupBy('statuses.name', 'statuses.label', 'statuses.color')
            ->get();

        $byCategory = (clone $base)
            ->join('categories', 'tickets.category_id', '=', 'categories.id')
            ->selectRaw('categories.name, categories.label, categories.color, count(*) as total')
            ->groupBy('categories.name', 'categories.label', 'categories.color')
            ->get();

        $payload = [
            'total'       => (clone $base)->count(),
            'unassigned'  => (clone $base)->whereNull('handled_by')->count(),
            'by_status'   => $byStatus,
            'by_category' => $byCategory,
        ];

        // Only show the staff breakdown on the true global view (admin, no drill-down into one person)
        if ($user->isAdmin() && ! $viewingStaffId) {
            $payload['by_staff'] = (clone $base)
                ->whereNotNull('handled_by')
                ->join('users', 'tickets.handled_by', '=', 'users.id')
                ->selectRaw('users.id, users.name, users.matricule, count(*) as total')
                ->groupBy('users.id', 'users.name', 'users.matricule')
                ->get();
        }

        return response()->json($payload);
    }
}