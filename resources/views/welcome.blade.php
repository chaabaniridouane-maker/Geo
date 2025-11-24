@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-2xl font-bold mb-4">Welcome to Geo-Localization Manager</h1>
    <p class="text-slate-600 mb-4">Manage locations, visualize them on the map, and monitor participation statistics.</p>
    <div class="flex space-x-2">
        <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">Create Account</a>
        <a href="{{ route('login') }}" class="px-4 py-2 border border-indigo-600 text-indigo-600 rounded">Login</a>
    </div>
</div>
@endsection
