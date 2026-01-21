@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-blue-600">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Paket Tender</h2>
        <a href="{{ url('/panitia/tender/create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition">
            + Buat Tender Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-700 uppercase text-sm">
                    <th class="p-4 border">Nama Proyek</th>
                    <th class="p-4 border">Pagu Budget</th>
                    <th class="p-4 border">Deadline</th>
                    <th class="p-4 border text-center">Status</th>
                    <th class="p-4 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600">
                @forelse($tenders as $tender)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 border font-medium">{{ $tender->title }}</td>
                    <td class="p-4 border">Rp {{ number_format($tender->pagu_budget, 0, ',', '.') }}</td>
                    <td class="p-4 border">{{ date('d M Y, H:i', strtotime($tender->deadline)) }}</td>
                    <td class="p-4 border text-center">
                        <span class="px-2 py-1 rounded-full text-xs font-bold {{ $tender->status == 'open' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ strtoupper($tender->status) }}
                        </span>
                    </td>
                    <td class="p-4 border text-center">
                        <a href="{{ url('/panitia/tender/'.$tender->id.'/evaluate') }}" class="text-blue-600 hover:underline font-semibold">
                            Lihat Penawaran (Bids)
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-400 italic">Belum ada tender yang dibuat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection