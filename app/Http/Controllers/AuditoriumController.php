<?php

namespace App\Http\Controllers;

use App\Models\Auditorium;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuditoriumController extends Controller
{
    public function index()
    {
        $auditoriums = Auditorium::withCount('bookings')->orderBy('name')->paginate(10);

        return view('auditoriums.index', compact('auditoriums'));
    }

    public function create()
    {
        return view('auditoriums.create');
    }

    public function store(Request $request)
    {
        Auditorium::create($this->validated($request));

        return redirect()->route('auditoriums.index')->with('success', 'Auditorium added successfully.');
    }

    public function edit(Auditorium $auditorium)
    {
        return view('auditoriums.edit', compact('auditorium'));
    }

    public function update(Request $request, Auditorium $auditorium)
    {
        $auditorium->update($this->validated($request, $auditorium));

        return redirect()->route('auditoriums.index')->with('success', 'Auditorium updated successfully.');
    }

    public function destroy(Auditorium $auditorium)
    {
        if ($auditorium->bookings()->exists()) {
            return back()->with('error', 'This auditorium has bookings and cannot be deleted.');
        }
        $auditorium->delete();

        return redirect()->route('auditoriums.index')->with('success', 'Auditorium deleted successfully.');
    }

    private function validated(Request $request, ?Auditorium $auditorium = null): array
    {
        return $request->validate([
            'name'           => ['required', 'string', 'max:100', Rule::unique('auditoriums', 'name')->ignore($auditorium)],
            'capacity'       => 'required|integer|min:1|max:5000',
            'location'       => 'nullable|string|max:150',
            'price_per_hour' => 'required|numeric|min:0',
            'description'    => 'nullable|string|max:500',
        ]);
    }
}
