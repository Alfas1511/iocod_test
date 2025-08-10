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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('merchant_name');
            $table->decimal('requested_amount', 15, 2);
            $table->unsignedInteger('lead_score');
            $table->enum('status', ['new', 'assigned', 'funded'])->default('new');
            $table->unsignedBigInteger('assigned_investor_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
