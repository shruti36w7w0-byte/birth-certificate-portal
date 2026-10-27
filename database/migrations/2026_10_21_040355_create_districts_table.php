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
    Schema::create('districts', function (Blueprint $table) {
        $table->id('district_id');
        $table->string('district_name');

        $table->foreignId('state_id')
            ->constrained('states', 'state_id')
            ->cascadeOnDelete();

        $table->timestamps();

        $table->unique(['state_id', 'district_name']);
    });
}

public function down(): void
{
    Schema::dropIfExists('districts');
}

};
