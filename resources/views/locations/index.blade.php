@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-semibold">Locations</h1>
    <a href="{{ route('locations.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">Add location</a>
</div>

<form method="GET" class="mb-4 grid grid-cols-1 md:grid-cols-3 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name/address/type" class="rounded border border-slate-200 px-3 py-2">
    <select name="type" class="rounded border border-slate-200 px-3 py-2">
        <option value="">All types</option>
        <option value="Office">Office</option>
        <option value="School">School</option>
        <option value="Polling Center">Polling Center</option>
        <option value="Community Hall">Community Hall</option>
    </select>
    <button class="px-4 py-2 bg-slate-800 text-white rounded">Filter</button>
</form>

<div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-2 text-left">Name</th>
                <th class="px-4 py-2 text-left">Type</th>
                <th class="px-4 py-2 text-left">Participation</th>
                <th class="px-4 py-2 text-left">Voting</th>
                <th class="px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($locations as $location)
            <tr class="border-b">
                <td class="px-4 py-2">{{ $location->name }}</td>
                <td class="px-4 py-2">{{ $location->type }}</td>
                <td class="px-4 py-2">{{ $location->participation_rate }}%</td>
                <td class="px-4 py-2">{{ $location->voting_rate }}%</td>
                <td class="px-4 py-2 space-x-2">
                    <a class="text-indigo-600" href="{{ route('locations.show', $location) }}">View</a>
                    <a class="text-amber-600" href="{{ route('locations.edit', $location) }}">Edit</a>
                    <form action="{{ route('locations.destroy', $location) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Delete this location?')" class="text-red-600">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $locations->withQueryString()->links() }}</div>
@endsection
