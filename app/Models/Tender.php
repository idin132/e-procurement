<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tender extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'pagu_budget', 'deadline', 'status', 'created_by'];

    // Relasi: Satu Tender memiliki banyak Penawaran (Bids)
    public function bids()
    {
        return $this->hasMany(Bid::class);
    }
}