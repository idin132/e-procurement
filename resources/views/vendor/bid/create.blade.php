@extends('layouts.app')

@section('content')

@if ($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
        <p class="font-bold">Terjadi Kesalahan:</p>
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-lg border-t-4 border-green-500">
    <h2 class="text-xl font-bold mb-2">Kirim Penawaran</h2>
    <p class="text-gray-600 mb-6 font-semibold">Proyek: {{ $tender->title }}</p>

    <form action="{{ url('/vendor/tender/' . $tender->id . '/bid') }}" method="POST" enctype="multipart/form-data"
        class="space-y-4">
        @csrf
        <div>
            <label class="block font-medium">Harga Penawaran Anda (Rp)</label>
            <input type="number" name="offered_price"
                class="w-full border p-2 rounded focus:ring-2 focus:ring-green-400" required>
            <p class="text-xs text-gray-500 mt-1">*Harga akan dienkripsi secara otomatis oleh sistem.</p>
        </div>

        <div>
            <label class="block font-medium">Dokumen Proposal (PDF/ZIP)</label>
            <input type="file" name="document" class="w-full border p-2 rounded bg-gray-50" required>
            <p class="text-xs text-gray-500 mt-1">*Sistem akan mencatat hash SHA-256 untuk menjamin integritas file.</p>
        </div>

        <button type="submit"
            class="w-full bg-green-600 text-white font-bold py-2 rounded hover:bg-green-700 transition">Kirim Penawaran
            Aman</button>
    </form>
</div>
@endsection