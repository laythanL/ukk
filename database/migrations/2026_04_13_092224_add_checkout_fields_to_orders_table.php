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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('nama_pembeli')->nullable()->after('user_id');
            $table->string('email')->nullable()->after('nama_pembeli');
            $table->text('alamat')->nullable()->after('email');
            $table->string('metode_pembayaran')->nullable()->after('alamat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['nama_pembeli', 'email', 'alamat', 'metode_pembayaran']);
        });
    }
};
