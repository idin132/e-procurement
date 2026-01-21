<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tender;
use App\Models\Bid;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt; // Untuk Enkripsi
use Illuminate\Support\Facades\Storage;

class BidController extends Controller
{
    public function create($tender_id)
    {
        $tender = Tender::findOrFail($tender_id);
        return view('vendor.bid.create', compact('tender'));
    }

    public function store(Request $request, $tender_id)
    {
        $request->validate([
            'offered_price' => 'required|numeric',
            'document' => 'required|mimes:pdf,zip|max:5000', // Batasi tipe file
        ]);

        // 1. KEAMANAN: ENKRIPSI HARGA
        // Harga dienkripsi agar admin database tidak bisa melihat sebelum waktunya
        $encryptedPrice = Crypt::encryptString($request->offered_price);

        // 2. SIMPAN FILE
        $file = $request->file('document');
        $path = $file->store('bids');

        // 3. KEAMANAN: HASHING FILE (SHA-256)
        // Kita hitung sidik jari digital file untuk menjamin INTEGRITAS
        $fileHash = hash_file('sha256', storage_path('app/' . $path));

        Bid::create([
            'tender_id' => $tender_id,
            'vendor_id' => Auth::id(),
            'offered_price' => $encryptedPrice,
            'document_path' => $path,
            'document_hash' => $fileHash,
            'status' => 'submitted'
        ]);

        return redirect('/dashboard-vendor')->with('success', 'Penawaran berhasil dikirim dengan aman!');
    }
}