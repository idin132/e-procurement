<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Ini adalah bagian paling sensitif di mana keamanan data sangat diutamakan.

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tender_id')->constrained('tenders')->onDelete('cascade');
            $table->foreignId('vendor_id')->constrained('users')->onDelete('cascade');

            // Harga penawaran dibuat tipe TEXT karena akan di-ENKRIPSI di level aplikasi
            $table->text('offered_price');

            $table->string('document_path'); // Path file proposal

            // Kolom penting untuk keamanan: Hash dari file yang diupload (SHA-256)
            // Digunakan untuk membuktikan file tidak diubah oleh siapapun di server
            $table->string('document_hash');

            $table->enum('status', ['submitted', 'winner', 'rejected'])->default('submitted');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
