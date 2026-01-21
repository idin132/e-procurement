<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tempat panitia memasukkan data lelang atau pengadaan.

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tenders', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Nama proyek
            $table->text('description'); // Detail teknis
            $table->decimal('pagu_budget', 15, 2); // Anggaran maksimal
            $table->dateTime('deadline'); // Batas waktu pengiriman bid
            $table->enum('status', ['open', 'evaluation', 'closed'])->default('open');
            $table->foreignId('created_by')->constrained('users'); // Panitia yang membuat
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
