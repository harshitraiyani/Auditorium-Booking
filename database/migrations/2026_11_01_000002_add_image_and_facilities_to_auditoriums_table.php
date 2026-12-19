<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('auditoriums', function (Blueprint $table) {
            $table->string('image')->nullable();        // file name inside public/uploads/auditoriums
            $table->string('facilities')->nullable();   // comma separated, e.g. "AC, Projector, Parking"
        });
    }

    public function down(): void
    {
        Schema::table('auditoriums', function (Blueprint $table) {
            $table->dropColumn(['image', 'facilities']);
        });
    }
};
