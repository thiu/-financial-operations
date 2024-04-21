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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('birthday');
            $table->enum('maritial_status', ['Solteiro', 'Casado', 'Divorciado', 'Viúvo'])->default('Solteiro');
            $table->date('admission_date');
            $table->string('rg')->unique();
            $table->string('cpf')->unique();
            $table->decimal('salary', 10,2);
            $table->decimal('additional', 10,2)->default(0);
            $table->enum('contract', ['CLT', 'PJ'])->default('CLT');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('cellphone')->nullable();
            $table->string('address');
            $table->foreignId('city_id')->constrained();
            $table->foreignId('company_id')->constrained();
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->foreign('manager_id')->references('id')->on('employees');
            $table->foreignId('department_id')->constrained();
            $table->boolean('is_manager')->default(0);
            $table->boolean('surcharge')->default(0);
            $table->boolean('trust_position')->default(0);
            $table->string('emergency_contact')->nullable();
            $table->string('emergency_telephone')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
