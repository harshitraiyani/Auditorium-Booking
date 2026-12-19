<?php

namespace App\Http\Controllers;

use App\Models\Auditorium;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuditoriumController extends Controller
{
    public function index(Request $request)
    {
        $auditoriums = Auditorium::withCount('bookings')
            ->when($request->q, fn ($query, $q) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%$q%")->orWhere('location', 'like', "%$q%");
            }))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('auditoriums.index', compact('auditoriums'));
    }

    public function create()
    {
        return view('auditoriums.create');
    }

    public function store(Request $request)
    {
        Auditorium::create($this->handleImage($request, $this->validated($request)));

        return redirect()->route('auditoriums.index')->with('success', 'Auditorium added successfully.');
    }

    public function edit(Auditorium $auditorium)
    {
        return view('auditoriums.edit', compact('auditorium'));
    }

    public function update(Request $request, Auditorium $auditorium)
    {
        $auditorium->update($this->handleImage($request, $this->validated($request, $auditorium), $auditorium));

        return redirect()->route('auditoriums.index')->with('success', 'Auditorium updated successfully.');
    }

    public function destroy(Auditorium $auditorium)
    {
        if ($auditorium->bookings()->exists()) {
            return back()->with('error', 'This auditorium has bookings and cannot be deleted.');
        }
        $this->deleteImage($auditorium);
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
            'facilities'     => 'nullable|string|max:255',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image'   => 'nullable|boolean',
        ]);
    }

    // Saves the uploaded photo in public/uploads/auditoriums (no storage:link needed)
    private function handleImage(Request $request, array $data, ?Auditorium $auditorium = null): array
    {
        unset($data['image'], $data['remove_image']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = Str::random(20) . '.' . $file->extension();
            $dir = public_path('uploads/auditoriums');
            File::ensureDirectoryExists($dir);
            $file->move($dir, $name);

            if ($auditorium) {
                $this->deleteImage($auditorium);
            }
            $data['image'] = $name;
        } elseif ($auditorium && $request->boolean('remove_image')) {
            $this->deleteImage($auditorium);
            $data['image'] = null;
        }

        return $data;
    }

    private function deleteImage(Auditorium $auditorium): void
    {
        if ($auditorium->image) {
            File::delete(public_path('uploads/auditoriums/' . $auditorium->image));
        }
    }
}
