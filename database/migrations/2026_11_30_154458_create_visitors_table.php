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
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('url', 255)->index();
            $table->string('device', 20)->default('desktop');
            $table->string('referer', 255)->nullable();

            // Field LOKASI baru:
            $table->string('city', 100)->nullable();      // Contoh: Jakarta, Bandung, Surabaya
            $table->string('region', 100)->nullable();    // Contoh: Jawa Barat, DKI Jakarta
            $table->string('country', 100)->nullable();   // Contoh: Indonesia

            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['created_at', 'session_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
