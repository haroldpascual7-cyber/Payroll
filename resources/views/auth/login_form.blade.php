@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div class="max-w-md mx-auto bg-white shadow rounded-lg p-6">
    <h2 class="text-2xl font-bold mb-4">Sign in to your account</h2>
    <form method="POST" action="{{ url('/login') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 block w-full rounded-md border-gray-200 shadow-sm">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password" required class="mt-1 block w-full rounded-md border-gray-200 shadow-sm">
        </div>

        <div class="mb-4 flex items-center justify-between">
            <label class="inline-flex items-center text-sm">
                <input type="checkbox" name="remember" class="mr-2"> Remember me
            </label>
            <a href="#" class="text-sm text-blue-600">Forgot password?</a>
        </div>

        <div>
            <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md">Sign In</button>
        </div>
    </form>

    <p class="mt-4 text-sm text-gray-600">Don't have an account? <a href="{{ route('register') }}" class="text-blue-600">Get started</a></p>
</div>
@endsection
