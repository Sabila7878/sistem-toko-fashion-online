@extends('layouts.auth')

@section('content')
    <div class="bg-white shadow-xl rounded-2xl px-8 py-10">
        <h2 class="text-center text-3xl font-extrabold text-pink-600 mb-6 tracking-wide">Login Admin</h2>

        @if (session('status'))
            <div class="mb-4 text-sm text-green-600 bg-green-100 border border-green-300 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600 bg-red-100 border border-red-300 px-4 py-2 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="admin@example.com"
                       class="w-full px-4 py-2 border border-pink-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input id="password" type="password" name="password" required
                       placeholder="••••••••"
                       class="w-full px-4 py-2 border border-pink-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400">
            </div>

            <div>
                <button type="submit"
                        class="w-full bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500 hover:from-pink-600 hover:to-indigo-600 text-white py-2 rounded-lg font-semibold shadow-md transition duration-300">
                    Login
                </button>
            </div>
        </form>
    </div>
@endsection
