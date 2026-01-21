@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-green-600">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 font-mono">PANEL PENAWARAN VENDOR</h2>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 italic">
            {{ session('success') }}
        </div>
    @endif

    <h3 class="text-lg font-semibold mb-4 text-gray-700">Tender Tersedia yang Bisa Diikuti:</h3>
    
    <div class="space-y-4">
        @forelse($tenders as $tender)
        <div class="border rounded-lg p-4 flex justify-between items-center hover:border-green-400 transition">
            <div>
                <h4 class="text-xl font-bold text-blue-800">{{ $tender->title }}</h4>
                <p class="text-sm text-gray-500 italic">Deadline: {{ date('d M Y, H:i', strtotime($tender->deadline)) }}</p>
                <p class="text-green-700 font-bold mt-1">Pagu: Rp {{ number_format($tender->pagu_budget, 0, ',', '.') }}</p>
            </div>
            <div>
                <a href="{{ url('/vendor/tender/'.$tender->id.'/bid') }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded font-bold shadow transition">
                    Kirim Penawaran
                </a>
            </div>
        </div>
        @empty
        <div class="text-center p-10 border-2 border-dashed rounded-lg text-gray-400">
            Belum ada tender terbuka saat ini.
        </div>
        @endforelse
    </div>
</div>
@endsection