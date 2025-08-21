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
        Schema::create('fee_setups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->year('year'); 
            $table->string('semester',100);
            $table->decimal('total_credit', 5, 2)->comment('Total credit hours');
            $table->decimal('per_credit', 8, 2)->comment('Fee per credit');
            $table->decimal('waiver', 8, 2)->default(0)->comment('Discount amount');
            $table->decimal('enrollment_fee', 8, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_setups');
    }
};
