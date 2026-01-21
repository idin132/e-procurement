@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
        <h3 class="text-gray-500 text-sm font-bold uppercase">Total Tender</h3>
        <p class="text-3xl font-bold">{{ \App\Models\Tender::where('created_by', Auth::id())->count() }}</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
        <h3 class="text-gray-500 text-sm font-bold uppercase">Tender Aktif</h3>
        <p class="text-3xl font-bold">{{ \App\Models\Tender::where('created_by', Auth::id())->where('status', 'open')->count() }}</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-purple-500">
        <h3 class="text-gray-500 text-sm font-bold uppercase">Akses Terakhir</h3>
        <p class="text-lg font-semibold text-gray-700">{{ date('d M Y, H:i') }}</p>
    </div>
</div>

<div class="mt-8">
    <a href="{{ url('/panitia/tender/create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold shadow-lg hover:bg-blue-700 transition">
        Kelola Semua Tender Sekarang &rarr;
    </a>
</div>
@endsection