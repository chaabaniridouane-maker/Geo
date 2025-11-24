@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Create location</h1>
<form method="POST" action="{{ route('locations.store') }}" class="bg-white p-4 rounded shadow">
    @include('locations.form')
</form>
@endsection
