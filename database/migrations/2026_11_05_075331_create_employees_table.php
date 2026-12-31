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
            $table->string('empname');
            $table->enum('gender', ['male', 'female']);
            $table->integer('age');
            $table->date('dob');
            $table->string('position');
            $table->decimal('salary', 20, 2);
            $table->integer('phonenumber')->unique();
            $table->string('email')->unique()->nullable();
            $table->integer('managerid')->nullable();
            $table->foreignId('departmentid')->constrained('departments')->cascadeOnDelete();
            $table->timestamps();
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
