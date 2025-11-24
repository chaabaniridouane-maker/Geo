@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Edit location</h1>
<form method="POST" action="{{ route('locations.update', $location) }}" class="bg-white p-4 rounded shadow">
    @method('PUT')
    @include('locations.form', ['location' => $location])
</form>
@endsection
