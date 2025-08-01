<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('packet_details', function (Blueprint $table) {
            $table->unsignedInteger('height')->change();
            $table->unsignedInteger('width')->change();
            $table->unsignedInteger('length')->change();
            $table->unsignedInteger('weight')->change(); // kalau perlu
            $table->unsignedBigInteger('total_price')->change(); // untuk harga besar
        });
    }

    public function down(): void
    {
        Schema::table('packet_details', function (Blueprint $table) {
            // kamu bisa ganti ke sebelumnya, misalnya:
            $table->smallInteger('height')->change();
            $table->smallInteger('width')->change();
            $table->smallInteger('length')->change();
            $table->integer('weight')->change();
            $table->integer('total_price')->change();
        });
    }

};
