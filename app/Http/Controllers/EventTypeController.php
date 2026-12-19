<?php

namespace App\Http\Controllers;

use App\Models\EventType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventTypeController extends Controller
{
    public function index(Request $request)
    {
        $eventTypes = EventType::withCount('bookings')
            ->when($request->q, fn ($query, $q) => $query->where('name', 'like', "%$q%"))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('event_types.index', compact('eventTypes'));
    }

    public function create()
    {
        return view('event_types.create');
    }

    public function store(Request $request)
    {
        EventType::create($this->validated($request));

        return redirect()->route('event-types.index')->with('success', 'Event type added successfully.');
    }

    public function edit(EventType $event_type)
    {
        return view('event_types.edit', ['eventType' => $event_type]);
    }

    public function update(Request $request, EventType $event_type)
    {
        $event_type->update($this->validated($request, $event_type));

        return redirect()->route('event-types.index')->with('success', 'Event type updated successfully.');
    }

    public function destroy(EventType $event_type)
    {
        if ($event_type->bookings()->exists()) {
            return back()->with('error', 'This event type is used in bookings and cannot be deleted.');
        }
        $event_type->delete();

        return redirect()->route('event-types.index')->with('success', 'Event type deleted successfully.');
    }

    private function validated(Request $request, ?EventType $eventType = null): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:100', Rule::unique('event_types', 'name')->ignore($eventType)],
            'description' => 'nullable|string|max:255',
        ]);
    }
}
