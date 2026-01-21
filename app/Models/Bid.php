<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bid extends Model
{
    use HasFactory;

    protected $fillable = ['tender_id', 'vendor_id', 'offered_price', 'document_path', 'document_hash', 'status'];

    // Relasi: Satu Penawaran dimiliki oleh satu Tender
    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }

    // Relasi: Satu Penawaran dimiliki oleh satu User (Vendor)
    public function vendor()
    {
        // Kita spesifikasikan 'vendor_id' karena nama kolomnya bukan user_id
        return $this->belongsTo(User::class, 'vendor_id');
    }
}