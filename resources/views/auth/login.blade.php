@extends('layouts.master')

@section('title', 'Login - E-Arsip BULOG')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 -m-6"> <!-- Negative margin to counteract master padding if auth check fails there, but cleaner to have separate layout for guest. For now, using master with logic -->
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-bulog-800">E-Arsip Surat</h1>
            <p class="text-gray-500 mt-2">Masuk untuk mengakses sistem</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
                <input type="email" id="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-bulog-500 @error('email') border-red-500 @enderror" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" id="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-bulog-500 @error('password') border-red-500 @enderror" required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-bulog-700 text-white font-bold py-2 px-4 rounded-lg hover:bg-bulog-800 transition duration-300">
                Login
            </button>
        </form>
        
        <div class="mt-6 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} PERUM BULOG. All rights reserved.
        </div>
    </div>
</div>
@endsection
