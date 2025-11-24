@extends('layouts.app')

@section('content')
<div class="bg-white p-4 rounded shadow">
    <h1 class="text-2xl font-semibold mb-2">{{ $location->name }}</h1>
    <p class="text-slate-600 mb-2">{{ $location->address }}</p>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">
        <div><span class="text-sm text-slate-500">Type</span><p class="font-semibold">{{ $location->type }}</p></div>
        <div><span class="text-sm text-slate-500">Participation</span><p class="font-semibold">{{ $location->participation_rate }}%</p></div>
        <div><span class="text-sm text-slate-500">Voting</span><p class="font-semibold">{{ $location->voting_rate }}%</p></div>
        <div><span class="text-sm text-slate-500">Latitude</span><p class="font-semibold">{{ $location->latitude }}</p></div>
        <div><span class="text-sm text-slate-500">Longitude</span><p class="font-semibold">{{ $location->longitude }}</p></div>
    </div>
    <div id="map" class="h-72 w-full rounded mb-4"></div>
    <pre class="bg-slate-100 p-3 rounded text-xs">{{ json_encode($location->metadata, JSON_PRETTY_PRINT) }}</pre>
</div>

<script>
    const map = L.map('map').setView([{{ $location->latitude }}, {{ $location->longitude }}], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    L.marker([{{ $location->latitude }}, {{ $location->longitude }}]).addTo(map)
        .bindPopup(`{{ $location->name }}`);
</script>
@endsection
