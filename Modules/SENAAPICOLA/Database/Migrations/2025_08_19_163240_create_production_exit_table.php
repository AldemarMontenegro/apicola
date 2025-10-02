<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('production_exit', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->integer('quantity');
            $table->string('product', 100);
            $table->string('action')->default('exit'); // acción fija en 'exit'
            $table->string('destination_or_origin')->nullable(); // lugar de destino
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_exit');
    }
};
