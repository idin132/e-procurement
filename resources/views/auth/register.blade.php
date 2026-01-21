@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white shadow-2xl rounded-lg overflow-hidden border-t-4 border-green-600 mt-10">
    <div class="p-8">
        <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">Pendaftaran Vendor Baru</h2>
        
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm font-bold">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-gray-700 font-semibold mb-1">Nama Perusahaan/Vendor</label>
                <input type="text" name="name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none" placeholder="PT. Nama Vendor" value="{{ old('name') }}" required>
            </div>
            <div>
                <label class="block text-gray-700 font-semibold mb-1">Email Resmi</label>
                <input type="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none" placeholder="vendor@example.com" value="{{ old('email') }}" required>
            </div>
            <div>
                <label class="block text-gray-700 font-semibold mb-1">Password</label>
                <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none" placeholder="Min. 8 Karakter" required>
            </div>
            <div>
                <label class="block text-gray-700 font-semibold mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none" placeholder="Ulangi Password" required>
            </div>
            
            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded-lg transition duration-300">
                Daftar Sekarang
            </button>

            <p class="text-center text-sm text-gray-600 mt-4">
                Sudah punya akun? <a href="{{ url('/login') }}" class="text-green-600 font-bold hover:underline">Login di sini</a>
            </p>
        </form>
    </div>
</div>
@endsection