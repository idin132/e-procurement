@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white shadow-2xl rounded-lg overflow-hidden border-t-4 border-blue-600 mt-10">
    <div class="p-8">
        <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">Silakan Login</h2>

        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Email Address</label>
                <input type="email" name="email"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="email@example.com" required>
            </div>
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Password</label>
                <input type="password" name="password"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="••••••••" required>
            </div>
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg transition duration-300">
                Sign In
            </button>
        </form>
        <p class="text-center text-sm text-gray-600 mt-4">
            belum punya akun? <a href="{{ url('/register') }}" class="text-green-600 font-bold hover:underline">Daftar di
                sini</a>
        </p>
    </div>
</div>
@endsection