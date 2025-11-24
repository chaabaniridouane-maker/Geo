@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-md bg-white shadow rounded p-6">
    <h2 class="text-xl font-semibold mb-4">Register</h2>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm text-slate-700">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded border border-slate-200 px-3 py-2" required>
            @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>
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
        <div>
            <label class="block text-sm text-slate-700">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full rounded border border-slate-200 px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm text-slate-700">Role</label>
            <select name="role" class="w-full rounded border border-slate-200 px-3 py-2">
                <option value="admin">Admin</option>
                <option value="moderator">Moderator</option>
                <option value="viewer">Viewer</option>
            </select>
        </div>
        <button class="w-full bg-indigo-600 text-white py-2 rounded">Create account</button>
    </form>
</div>
@endsection
