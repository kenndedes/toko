<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Role column sudah ada di base migration, tidak perlu ditambah lagi
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak ada yang di-drop
    }
};
