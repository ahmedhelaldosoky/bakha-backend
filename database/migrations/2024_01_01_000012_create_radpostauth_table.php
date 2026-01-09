<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * RADIUS Post-Authentication Logging
     */
    public function up(): void
    {
        Schema::create('radpostauth', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('username', 64)->index();
            $table->string('pass', 64);
            $table->string('reply', 32);
            $table->timestamp('authdate')->useCurrent()->index();
            $table->string('nasipaddress', 15)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('radpostauth');
    }
};
