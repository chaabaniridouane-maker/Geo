<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationApiController extends Controller
{
    public function index()
    {
        return Location::paginate(25);
    }

    public function store(Request $request)
    {
        $data = $this->validateLocation($request);
        $location = Location::create($data);
        return response()->json($location, 201);
    }

    public function update(Request $request, Location $location)
    {
        $data = $this->validateLocation($request);
        $location->update($data);
        return response()->json($location);
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return response()->json(['message' => 'Deleted']);
    }

    protected function validateLocation(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'type' => ['required', 'string', 'max:100'],
            'participation_rate' => ['required', 'numeric', 'between:0,100'],
            'voting_rate' => ['required', 'numeric', 'between:0,100'],
            'metadata' => ['nullable'],
        ]);
    }
}
