<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ical_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');                         // e.g. "Beach House – Airbnb"
            $table->string('platform');                     // airbnb | vrbo | booking | other
            $table->string('unit_name');                    // e.g. "Beach House" (used for overlap detection)
            $table->text('ical_url');                       // The iCal .ics URL
            $table->string('color', 7)->default('#3b82f6'); // Hex color for calendar display
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ical_sources');
    }
};
