@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-4 shadow rounded">
        <p class="text-sm text-slate-500">Total locations</p>
        <p class="text-3xl font-bold">{{ $totalLocations }}</p>
    </div>
    <div class="bg-white p-4 shadow rounded">
        <p class="text-sm text-slate-500">Avg participation</p>
        <p class="text-3xl font-bold">{{ $avgParticipation }}%</p>
    </div>
    <div class="bg-white p-4 shadow rounded">
        <p class="text-sm text-slate-500">Avg voting</p>
        <p class="text-3xl font-bold">{{ $avgVoting }}%</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="bg-white p-4 shadow rounded">
        <h3 class="text-lg font-semibold mb-2">Participation & Voting</h3>
        <canvas id="locationChart"></canvas>
    </div>
    <div class="bg-white p-4 shadow rounded">
        <h3 class="text-lg font-semibold mb-2">Locations Map</h3>
        <div id="map" class="h-80 w-full rounded"></div>
    </div>
</div>

<script>
    const chartData = @json($chartData);
    const locations = @json($locations);

    new Chart(document.getElementById('locationChart'), {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [
                {
                    label: 'Participation %',
                    data: chartData.participation,
                    backgroundColor: 'rgba(79, 70, 229, 0.5)',
                    borderColor: 'rgb(79, 70, 229)',
                    borderWidth: 1,
                },
                {
                    label: 'Voting %',
                    data: chartData.voting,
                    backgroundColor: 'rgba(16, 185, 129, 0.5)',
                    borderColor: 'rgb(16, 185, 129)',
                    borderWidth: 1,
                },
            ]
        },
    });

    const map = L.map('map').setView([37.7749, -122.4194], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    locations.forEach((location) => {
        const marker = L.marker([location.latitude, location.longitude]).addTo(map);
        marker.bindPopup(`
            <div class="space-y-1">
                <p class="font-semibold">${location.name}</p>
                <p class="text-sm">Participation: ${location.participation_rate}%</p>
                <p class="text-sm">Voting: ${location.voting_rate}%</p>
                <a href="/locations/${location.id}" class="text-indigo-600 text-sm">Details</a>
            </div>
        `);
    });
</script>
@endsection
