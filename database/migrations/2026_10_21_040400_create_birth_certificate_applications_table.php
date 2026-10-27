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
    Schema::create('birth_certificate_applications', function (Blueprint $table) {
        $table->id('application_id');

        $table->string('application_number')->unique();

        $table->foreignId('user_id')
            ->constrained('users')
            ->cascadeOnDelete();

        $table->string('baby_name');
        $table->string('gender');
        $table->date('dob');
        $table->string('mother_name');
        $table->string('father_name');
        $table->string('hospital_name');

        $table->string('lane');

        $table->foreignId('state_id')
            ->constrained('states', 'state_id');

        $table->foreignId('district_id')
            ->constrained('districts', 'district_id');

        $table->string('pin', 6);

        $table->timestamp('applied_on')->useCurrent();
        $table->timestamp('approved_on')->nullable();

        $table->string('application_status')
            ->default('PENDING');

        $table->text('rejection_reason')->nullable();

        $table->foreignId('reviewed_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('birth_certificate_applications');
}

};
