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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('client_id');
            $table->foreignId('company_id');
            $table->foreignId('department_id');
            $table->string('number')->nullable();
            $table->text('scope')->nullable();
            $table->date('start_at')->nullable();
            $table->date('expire_at')->nullable();
            $table->date('signed_at')->nullable();
            $table->string('contact')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->text('observation')->nullable();
            $table->string('file')->nullable();
            $table->enum('type', ['client', 'employee'])->default('client');
            $table->timestamps();
            $table->softDeletes();
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
