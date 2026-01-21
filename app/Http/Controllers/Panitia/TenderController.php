<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tender;
use App\Models\Bid;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class TenderController extends Controller
{
    public function index()
    {
        $tenders = Tender::where('created_by', Auth::id())->get();
        return view('panitia.tender.index', compact('tenders'));
    }

    public function create()
    {
        return view('panitia.tender.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'pagu_budget' => 'required|numeric|min:0',
            'deadline' => 'required|date|after:today',
            'description' => 'required',
        ]);

        Tender::create([
            'title' => $request->title,
            'description' => $request->description,
            'pagu_budget' => $request->pagu_budget,
            'deadline' => $request->deadline,
            'created_by' => Auth::id(),
            'status' => 'open'
        ]);

        return redirect('/dashboard-panitia')->with('success', 'Tender berhasil dipublikasikan!');
    }

    public function evaluate($id)
    {
        // Ambil tender beserta semua penawaran yang masuk
        $tender = Tender::with('bids.vendor')->findOrFail($id);

        // Kita olah datanya sebelum dikirim ke view
        foreach ($tender->bids as $bid) {
            try {
                // KEAMANAN: DEKRIPSI HARGA
                $bid->real_price = Crypt::decryptString($bid->offered_price);

                // KEAMANAN: VERIFIKASI INTEGRITAS FILE
                $currentFileHash = hash_file('sha256', storage_path('app/' . $bid->document_path));
                $bid->is_authentic = ($currentFileHash === $bid->document_hash);
            } catch (\Exception $e) {
                $bid->real_price = "DATA ERROR/TAMPERED";
                $bid->is_authentic = false;
            }
        }

        return view('panitia.tender.evaluate', compact('tender'));
    }

    public function setWinner($tender_id, $bid_id)
    {
        // Update pemenang di tabel bids
        Bid::where('tender_id', $tender_id)->update(['status' => 'rejected']);
        Bid::where('id', $bid_id)->update(['status' => 'winner']);

        // Tutup tender
        Tender::where('id', $tender_id)->update(['status' => 'closed']);

        return redirect()->back()->with('success', 'Pemenang telah ditetapkan dan tender resmi ditutup.');
    }
}