<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_kembali', function (Blueprint $table) {
            $table->dropColumn('denda');
        });
    }

    public function down(): void
    {
        Schema::table('detail_kembali', function (Blueprint $table) {
            $table->decimal('denda', 10, 2)->default(0);
        });
    }
};