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
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('site_id')->constrained();
            $table->foreignId('assigned_to')->nullable()->constrained('collaborators')->nullOnDelete();
            $table->string('type');
            $table->string('brand');
            $table->string('model');
            $table->string('serial_number')->unique();
            $table->string('status')->default('Activo');
            $table->string('location');
            $table->date('purchase_date')->nullable();
            $table->string('processor')->nullable();
            $table->string('ram')->nullable();
            $table->string('storage')->nullable();
            $table->string('os')->nullable();
            $table->string('peripheral_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};

