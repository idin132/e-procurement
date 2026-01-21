@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md border border-gray-200">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-2">Buat Paket Tender Baru</h2>
    
    <form action="{{ url('/panitia/tender') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block font-medium text-gray-700">Nama Proyek/Tender</label>
            <input type="text" name="title" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
        </div>
        
        <div>
            <label class="block font-medium text-gray-700">Pagu Anggaran (Rp)</label>
            <input type="number" name="pagu_budget" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" placeholder="Contoh: 500000000" required>
        </div>

        <div>
            <label class="block font-medium text-gray-700">Deadline Pengiriman Dokumen</label>
            <input type="datetime-local" name="deadline" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
        </div>

        <div>
            <label class="block font-medium text-gray-700">Deskripsi Pekerjaan & Syarat</label>
            <textarea name="description" rows="5" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required></textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded font-bold transition">Publikasikan Tender</button>
            <a href="{{ url('/dashboard-panitia') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded font-bold transition text-center">Batal</a>
        </div>
    </form>
</div>
@endsection