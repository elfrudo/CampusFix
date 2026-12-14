<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable','string','max:120'],
            'status' => ['nullable',Rule::in(Ticket::STATUSES)],
            'priority' => ['nullable',Rule::in(Ticket::PRIORITIES)],
            'category_id' => ['nullable','integer','exists:categories,id'],
        ]);
        $user = $request->user();
        $query = Ticket::query()->with(['reporter','category','technician']);
        if ($user->isReporter()) $query->where('reporter_id', $user->id);
        if ($user->isTechnician()) $query->where('assigned_to', $user->id);
        if (filled($filters['q'] ?? null)) {
            $term = $filters['q'];
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', '%'.$term.'%')->orWhere('location','like','%'.$term.'%');
            });
        }
        foreach (['status','priority','category_id'] as $key) {
            if (filled($filters[$key] ?? null)) $query->where($key, $filters[$key]);
        }
        $tickets = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        return view('tickets.index', compact('tickets', 'categories', 'filters'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('tickets.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedTicket($request);
        $ticket = DB::transaction(function () use ($request, $data) {
            $ticket = Ticket::create($data + ['reporter_id' => $request->user()->id, 'status' => 'open']);
            $ticket->updates()->create([
                'user_id' => $request->user()->id, 'event' => 'created',
                'old_status' => null, 'new_status' => 'open', 'note' => 'Tiket dibuat.',
            ]);
            return $ticket;
        });
        return redirect()->route('tickets.show', $ticket)->with('success', __('ui.ticket_created'));
    }

    public function show(Request $request, Ticket $ticket): View
    {
        abort_unless($ticket->canView($request->user()), 403);
        $ticket->load(['category','reporter','technician','updates.actor']);
        $technicians = $request->user()->isAdmin() ? \App\Models\User::where('role','technician')->orderBy('name')->get() : collect();
        return view('tickets.show', compact('ticket', 'technicians'));
    }

    public function edit(Request $request, Ticket $ticket): View
    {
        abort_unless($ticket->canEdit($request->user()), 403);
        $categories = Category::where('is_active', true)->orWhere('id', $ticket->category_id)->orderBy('name')->get();
        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        abort_unless($ticket->canEdit($request->user()), 403);
        $data = $this->validatedTicket($request, $ticket);
        DB::transaction(function () use ($ticket, $request, $data) {
            $ticket->update($data);
            $ticket->updates()->create([
                'user_id' => $request->user()->id, 'event' => 'edited',
                'old_status' => $ticket->status, 'new_status' => $ticket->status,
                'note' => 'Informasi laporan diperbarui.',
            ]);
        });
        return redirect()->route('tickets.show', $ticket)->with('success', __('ui.ticket_updated'));
    }

    public function destroy(Request $request, Ticket $ticket): RedirectResponse
    {
        // Role restriction is also enforced at route level.
        abort_unless($request->user()->isAdmin(), 403);
        $ticket->delete(); // Soft delete: preserves the audit trail.
        return redirect()->route('tickets.index')->with('success', __('ui.ticket_deleted'));
    }

    private function validatedTicket(Request $request, ?Ticket $existing = null): array
    {
        return $request->validate([
            'title' => ['required','string','min:5','max:160'],
            'category_id' => ['required','integer', Rule::exists('categories','id')->where(function ($query) use ($existing) {
                $query->where('is_active', true);
                if ($existing) $query->orWhere('id', $existing->category_id);
            })],
            'location' => ['required','string','max:160'],
            'description' => ['required','string','min:10','max:5000'],
            'priority' => ['required',Rule::in(Ticket::PRIORITIES)],
        ]);
    }
}
