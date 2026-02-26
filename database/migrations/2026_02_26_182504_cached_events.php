<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cached_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ical_source_id')
                  ->constrained()
                  ->onDelete('cascade');    // deletes events when source is removed
            $table->string('uid')->nullable();              // iCal UID field
            $table->string('summary')->nullable();          // Raw SUMMARY from iCal
            $table->string('guest_name')->nullable();       // Parsed guest name
            $table->date('start_date');                     // Check-in date
            $table->date('end_date');                       // Check-out date
            $table->text('description')->nullable();        // Raw DESCRIPTION from iCal
            $table->string('status')->default('CONFIRMED'); // CONFIRMED | TENTATIVE | CANCELLED
            $table->timestamps();

            $table->index(['start_date', 'end_date']);      // Fast date range queries
            $table->index('ical_source_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cached_events');
    }
};
