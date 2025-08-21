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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('student_id');          
            $table->string('course_semester');     
            $table->string('course_year');         
            $table->decimal('total_credit', 5, 2); 
            $table->decimal('per_credit', 8, 2);   
            $table->decimal('enrollment_fee', 10, 2); 
            $table->decimal('waiver', 10, 2)->default(0); 
            $table->decimal('total_paid', 10, 2);  
            $table->date('payment_date');          
            $table->decimal('total_amount', 10, 2); 
            $table->decimal('total_due', 10, 2);   
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
