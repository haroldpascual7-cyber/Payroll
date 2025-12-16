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
        Schema::table('payrolls', function (Blueprint $table) {
            $table->string('cost_center')->nullable()->after('payroll_run_id');
            $table->string('currency_code')->default('PHP')->after('cost_center');
            $table->decimal('fx_rate', 10, 4)->default(1)->after('currency_code');
            $table->decimal('gross_base', 12, 2)->default(0)->after('fx_rate');
            $table->decimal('net_base', 12, 2)->default(0)->after('gross_base');
            $table->decimal('penalty_amount', 10, 2)->default(0)->after('net_base');
            $table->decimal('partial_paid_amount', 10, 2)->default(0)->after('penalty_amount');
            $table->decimal('balance_amount', 10, 2)->default(0)->after('partial_paid_amount');
            $table->timestamp('processed_at')->nullable()->after('status');
            $table->boolean('is_locked')->default(false)->after('processed_at');
        });

        Schema::table('payroll_cycles', function (Blueprint $table) {
            $table->unsignedSmallInteger('sla_days')->default(0)->after('is_paused');
            $table->decimal('penalty_rate', 5, 2)->default(0)->after('sla_days'); // percentage
        });

        Schema::create('payroll_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['debit', 'credit']);
            $table->decimal('amount', 10, 2);
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('payroll_rate_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->date('effective_date');
            $table->decimal('base_salary', 10, 2)->nullable();
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('payroll_partial_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->timestamp('paid_at')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_partial_payments');
        Schema::dropIfExists('payroll_rate_changes');
        Schema::dropIfExists('payroll_adjustments');

        Schema::table('payroll_cycles', function (Blueprint $table) {
            $table->dropColumn(['sla_days', 'penalty_rate']);
        });

        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn([
                'cost_center',
                'currency_code',
                'fx_rate',
                'gross_base',
                'net_base',
                'penalty_amount',
                'partial_paid_amount',
                'balance_amount',
                'processed_at',
                'is_locked',
            ]);
        });
    }
};


