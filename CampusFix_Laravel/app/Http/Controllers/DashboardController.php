<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $base = Ticket::query();
        if ($user->isReporter()) $base->where('reporter_id', $user->id);
        if ($user->isTechnician()) $base->where('assigned_to', $user->id);

        $total = (clone $base)->count();
        $byStatus = collect(Ticket::STATUSES)->mapWithKeys(function (string $status) use ($base) {
            return [$status => (clone $base)->where('status', $status)->count()];
        });
        $done = ($byStatus['resolved'] ?? 0) + ($byStatus['closed'] ?? 0);
        $completionRate = $total ? round($done * 100 / $total) : 0;
        $recent = (clone $base)->with(['category', 'reporter', 'technician'])->latest()->limit(6)->get();

        $solved = (clone $base)->whereNotNull('resolved_at')->get(['created_at', 'resolved_at']);
        $resolutionHours = $solved->map(fn (Ticket $t) => $t->created_at->diffInMinutes($t->resolved_at) / 60);
        $medianHours = $resolutionHours->isEmpty() ? null : round((float) $resolutionHours->median(), 1);

        return view('dashboard', compact('total', 'byStatus', 'completionRate', 'recent', 'medianHours'));
    }
}
