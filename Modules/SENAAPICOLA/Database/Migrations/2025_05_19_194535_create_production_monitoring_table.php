<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('production_monitoring', function (Blueprint $table) {
    $table->id();
    $table->date('date');
    $table->foreignId('apiary_id')->constrained('apiaries')->onDelete('cascade');
    $table->integer('quantity');
    $table->string('product', 100);
    $table->string('action')->default('entry'); // acción fija en 'entry'
    $table->string('destination_or_origin')->nullable(); // nuevo campo
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('production_monitoring');
    }
};
