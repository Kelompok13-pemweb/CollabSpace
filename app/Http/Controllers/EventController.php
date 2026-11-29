<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Support\RichText;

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
            'description' => ['nullable', 'string', 'max:30000', function ($attribute, $value, $fail) { if (RichText::plainLength($value) > 10000) $fail('Deskripsi event maksimal 10.000 karakter.'); }],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'organizer' => ['required', 'string', 'max:255'],
            'event_info' => ['nullable', 'string', 'max:30000', function ($attribute, $value, $fail) { if (RichText::plainLength($value) > 10000) $fail('Informasi event maksimal 10.000 karakter.'); }],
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
            'description' => ['nullable', 'string', 'max:30000', function ($attribute, $value, $fail) { if (RichText::plainLength($value) > 10000) $fail('Deskripsi event maksimal 10.000 karakter.'); }],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'organizer' => ['required', 'string', 'max:255'],
            'event_info' => ['nullable', 'string', 'max:30000', function ($attribute, $value, $fail) { if (RichText::plainLength($value) > 10000) $fail('Informasi event maksimal 10.000 karakter.'); }],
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
