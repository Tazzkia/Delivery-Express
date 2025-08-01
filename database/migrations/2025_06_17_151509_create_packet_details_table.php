<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePacketDetailsTable extends Migration
{
    public function up(): void
    {
        Schema::create('packet_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pickup_id')->constrained()->onDelete('cascade');
            $table->string('item_type');
            $table->string('item_name');
            $table->decimal('weight', 6, 2);
            $table->decimal('height', 6, 2)->nullable();
            $table->decimal('width', 6, 2)->nullable();
            $table->decimal('length', 6, 2)->nullable();
            $table->decimal('amount', 12, 2);
            $table->enum('service_type', ['REGULER', 'DOCUMENT', 'NEXTDAY', 'SAMEDAY']);
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packet_details');
    }
}
