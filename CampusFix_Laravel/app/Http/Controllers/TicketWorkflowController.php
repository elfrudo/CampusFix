<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TicketWorkflowController extends Controller
{
    public function assign(Request $request, Ticket $ticket): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless(in_array($ticket->status, ['open','in_progress'], true), 422);
        $data = $request->validate([
            'assigned_to' => ['nullable', Rule::exists('users','id')->where('role','technician')],
        ]);
        $id = $data['assigned_to'] ?? null;
        if ((string) ($ticket->assigned_to ?? '') === (string) ($id ?? '')) return back();
        $tech = $id ? User::findOrFail($id) : null;
        DB::transaction(function () use ($ticket, $request, $id, $tech) {
            $ticket->update(['assigned_to' => $id]);
            $ticket->updates()->create([
                'user_id' => $request->user()->id, 'event' => 'assigned',
                'old_status' => $ticket->status, 'new_status' => $ticket->status,
                'note' => $tech ? 'Ditugaskan kepada '.$tech->name.'.' : 'Penugasan teknisi dicabut.',
            ]);
        });
        return back()->with('success', __('ui.assignment_updated'));
    }

    public function status(Request $request, Ticket $ticket): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || ($user->isTechnician() && $ticket->assigned_to === $user->id), 403);
        $data = $request->validate([
            'status' => ['required', Rule::in(Ticket::STATUSES)],
            'note' => ['nullable','string','max:1500'],
        ]);
        $next = $data['status'];
        $allowed = [
            'open' => ['in_progress', 'cancelled'],
            'in_progress' => ['resolved'],
            'resolved' => ['closed'],
            'closed' => [], 'cancelled' => [],
        ];
        abort_unless(in_array($next, $allowed[$ticket->status] ?? [], true), 422);
        if ($user->isTechnician()) {
            abort_unless(($ticket->status === 'open' && $next === 'in_progress') || ($ticket->status === 'in_progress' && $next === 'resolved'), 403);
        }
        if ($next === 'closed' || $next === 'cancelled') abort_unless($user->isAdmin(), 403);
        if ($next === 'in_progress') abort_unless($ticket->assigned_to !== null, 422);
        if ($next === 'resolved') {
            $request->validate(['note' => ['required','string','min:5','max:1500']]);
        }

        DB::transaction(function () use ($ticket, $request, $next, $data) {
            $previous = $ticket->status;
            $changes = ['status' => $next];
            if ($next === 'resolved') $changes['resolved_at'] = now();
            $ticket->update($changes);
            $ticket->updates()->create([
                'user_id' => $request->user()->id, 'event' => 'status',
                'old_status' => $previous, 'new_status' => $next,
                'note' => $data['note'] ?? null,
            ]);
        });
        return back()->with('success', __('ui.status_updated'));
    }

    public function cancel(Request $request, Ticket $ticket): RedirectResponse
    {
        abort_unless($request->user()->isReporter() && $ticket->reporter_id === $request->user()->id && $ticket->status === 'open', 403);
        DB::transaction(function () use ($ticket, $request) {
            $ticket->update(['status' => 'cancelled']);
            $ticket->updates()->create([
                'user_id' => $request->user()->id, 'event' => 'status',
                'old_status' => 'open', 'new_status' => 'cancelled', 'note' => 'Dibatalkan oleh pelapor.',
            ]);
        });
        return back()->with('success', __('ui.status_updated'));
    }
}
