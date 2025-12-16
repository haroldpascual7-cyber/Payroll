<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('earning_template_employee', function (Blueprint $table) {
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('earning_template_id')->constrained('earning_templates')->onDelete('cascade');
            $table->decimal('amount_override', 12, 2)->nullable();
            $table->timestamps();
            $table->primary(['employee_id', 'earning_template_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('earning_template_employee');
    }
};
