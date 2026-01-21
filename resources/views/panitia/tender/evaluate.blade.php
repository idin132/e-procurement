@extends('layouts.app')

@section('content')
<div class="bg-white p-8 rounded-lg shadow-lg border-t-4 border-purple-600">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Evaluasi Penawaran: {{ $tender->title }}</h2>
        <p class="text-gray-500 italic font-mono">Pagu: Rp {{ number_format($tender->pagu_budget, 0, ',', '.') }}</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="p-3 text-left">Nama Vendor</th>
                    <th class="p-3 text-left">Harga (Decrypted)</th>
                    <th class="p-3 text-center">Integritas Dokumen</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tender->bids as $bid)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 font-semibold">{{ $bid->vendor->name }}</td>
                    <td class="p-3 text-blue-700 font-bold">
                        Rp {{ number_format($bid->real_price, 0, ',', '.') }}
                    </td>
                    <td class="p-3 text-center">
                        @if($bid->is_authentic)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">✅ VALID (Hash Match)</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">❌ CORRUPTED/ALTERED</span>
                        @endif
                    </td>
                    <td class="p-3 text-center">
                        @if($tender->status == 'open')
                            <form action="{{ url('/panitia/tender/'.$tender->id.'/winner/'.$bid->id) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Pilih vendor ini sebagai pemenang?')" class="bg-purple-600 text-white px-4 py-1 rounded hover:bg-purple-700 font-bold text-sm">
                                    Pilih Pemenang
                                </button>
                            </form>
                        @elseif($bid->status == 'winner')
                            <span class="bg-yellow-400 text-black px-4 py-1 rounded font-bold">👑 PEMENANG</span>
                        @else
                            <span class="text-gray-400 italic">Tender Selesai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-10 text-center text-gray-400">Belum ada penawaran masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection