@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm">Name</label>
        <input type="text" name="name" value="{{ old('name', $location->name ?? '') }}" class="w-full rounded border px-3 py-2" required>
        @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm">Type</label>
        <input type="text" name="type" value="{{ old('type', $location->type ?? '') }}" class="w-full rounded border px-3 py-2" required>
    </div>
    <div>
        <label class="block text-sm">Address</label>
        <input type="text" name="address" value="{{ old('address', $location->address ?? '') }}" class="w-full rounded border px-3 py-2" required>
    </div>
    <div class="grid grid-cols-2 gap-2">
        <div>
            <label class="block text-sm">Latitude</label>
            <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $location->latitude ?? '') }}" class="w-full rounded border px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm">Longitude</label>
            <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $location->longitude ?? '') }}" class="w-full rounded border px-3 py-2" required>
        </div>
    </div>
    <div>
        <label class="block text-sm">Participation rate (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="participation_rate" value="{{ old('participation_rate', $location->participation_rate ?? '') }}" class="w-full rounded border px-3 py-2" required>
    </div>
    <div>
        <label class="block text-sm">Voting rate (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="voting_rate" value="{{ old('voting_rate', $location->voting_rate ?? '') }}" class="w-full rounded border px-3 py-2" required>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm">Additional metadata (JSON)</label>
        <textarea name="metadata" class="w-full rounded border px-3 py-2" rows="3">{{ old('metadata', isset($location->metadata) ? json_encode($location->metadata) : '') }}</textarea>
    </div>
</div>
<div id="map" class="my-4 h-64 w-full rounded"></div>
<p class="text-sm text-slate-500">Click on the map to set latitude and longitude.</p>
<button class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded">Save</button>

<script>
    const defaultLat = Number(document.getElementById('latitude').value) || 37.7749;
    const defaultLng = Number(document.getElementById('longitude').value) || -122.4194;

    const map = L.map('map').setView([defaultLat, defaultLng], 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([defaultLat, defaultLng]).addTo(map);

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        document.getElementById('latitude').value = e.latlng.lat.toFixed(6);
        document.getElementById('longitude').value = e.latlng.lng.toFixed(6);
    });
</script>
