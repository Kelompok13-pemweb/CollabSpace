<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Rules\MaxPlainTextLength;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->where('user_id', Auth::id())
            ->withCount('campaigns')
            ->latest('event_date')
            ->paginate(10);

        return view('ormawa.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('ormawa.events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:30000', new MaxPlainTextLength(10000, 'Deskripsi event')],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'organizer' => ['required', 'string', 'max:255'],
            'event_info' => ['nullable', 'string', 'max:30000', new MaxPlainTextLength(10000, 'Informasi event')],
            'status' => ['required', 'in:upcoming,ongoing,finished,cancelled'],
        ]);

        Event::create([
            ...$validated,
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('ormawa.events.index')
            ->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event): View
    {
        $this->authorizeOwner($event);

        return view('ormawa.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $this->authorizeOwner($event);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:30000', new MaxPlainTextLength(10000, 'Deskripsi event')],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'organizer' => ['required', 'string', 'max:255'],
            'event_info' => ['nullable', 'string', 'max:30000', new MaxPlainTextLength(10000, 'Informasi event')],
            'status' => ['required', 'in:upcoming,ongoing,finished,cancelled'],
        ]);

        $event->update($validated);

        return redirect()
            ->route('ormawa.events.index')
            ->with('success', 'Data event berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->authorizeOwner($event);

        if ($event->campaigns()->whereHas('sponsorshipRequests')->exists()) {
            return back()->with('error', 'Event tidak dapat dihapus karena memiliki riwayat sponsorship.');
        }

        $event->delete();

        return redirect()
            ->route('ormawa.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }

    private function authorizeOwner(Event $event): void
    {
        abort_unless((int) $event->user_id === (int) Auth::id(), 403);
    }
}
