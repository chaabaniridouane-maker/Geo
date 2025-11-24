<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Location::query();

        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('type', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%");
        }

        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        $locations = $query->paginate(10);

        return view('locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateLocation($request);
        Location::create($data);
        return redirect()->route('locations.index')->with('status', 'Location created successfully');
    }

    public function edit(Location $location): View
    {
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $data = $this->validateLocation($request);
        $location->update($data);
        return redirect()->route('locations.index')->with('status', 'Location updated successfully');
    }

    public function destroy(Location $location): RedirectResponse
    {
        $location->delete();
        return redirect()->route('locations.index')->with('status', 'Location deleted');
    }

    public function show(Location $location): View
    {
        return view('locations.show', compact('location'));
    }

    protected function validateLocation(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'type' => ['required', 'string', 'max:100'],
            'participation_rate' => ['required', 'numeric', 'between:0,100'],
            'voting_rate' => ['required', 'numeric', 'between:0,100'],
            'metadata' => ['nullable'],
        ]);

        if (isset($data['metadata']) && is_string($data['metadata'])) {
            $decoded = json_decode($data['metadata'], true);
            $data['metadata'] = $decoded ?: [];
        }

        return $data;
    }
}
