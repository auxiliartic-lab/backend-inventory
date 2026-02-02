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
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('equipment_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('title');
            $table->text('description');
            $table->enum('severity', ['Moderate', 'Severe', 'TotalLoss']);
            $table->enum('status', ['Open', 'Closed'])->default('Open');
            $table->string('technician')->nullable();
            $table->text('resolution_details')->nullable();
            $table->date('resolution_date')->nullable();
            $table->enum('delivery_status', ['Pending', 'Delivered'])->nullable();
            $table->json('attachments')->nullable();
            $table->timestamps();
        });

        Schema::create('equipment_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained()->cascadeOnDelete();
            $table->dateTime('date');
            $table->string('action_type');
            $table->text('description');
            $table->string('user')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment_histories');
        Schema::dropIfExists('maintenance_records');
    }
};

