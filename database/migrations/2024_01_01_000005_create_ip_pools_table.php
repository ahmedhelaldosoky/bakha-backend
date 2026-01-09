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
        Schema::create('ip_pools', function (Blueprint $table) {
            $table->id();
            $table->string('pool_name');
            $table->string('ip_address');
            $table->string('subnet_mask')->default('255.255.255.0');
            $table->string('gateway')->nullable();
            $table->foreignId('nas_id')->nullable()->constrained('nas')->onDelete('set null');
            $table->enum('status', ['available', 'assigned', 'reserved'])->default('available');
            $table->foreignId('subscriber_id')->nullable()->constrained('subscribers')->onDelete('set null');
            $table->timestamp('assigned_at')->nullable();
            $table->timestamps();

            $table->index(['pool_name', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ip_pools');
    }
};
