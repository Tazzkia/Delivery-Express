<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('packet_details', function (Blueprint $table) {
            $table->unsignedBigInteger('total_price')->change();
        });
    }

    public function down(): void
    {
        Schema::table('packet_details', function (Blueprint $table) {
            $table->integer('total_price')->change();
        });
    }
};
