@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-md bg-white shadow rounded p-6">
    <h2 class="text-xl font-semibold mb-4">Login</h2>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded border border-slate-200 px-3 py-2" required>
            @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm text-slate-700">Password</label>
            <input type="password" name="password" class="w-full rounded border border-slate-200 px-3 py-2" required>
            @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center space-x-2 text-sm">
            <input type="checkbox" name="remember" class="rounded">
            <span>Remember me</span>
        </label>
        <button class="w-full bg-indigo-600 text-white py-2 rounded">Login</button>
    </form>
</div>
@endsection
