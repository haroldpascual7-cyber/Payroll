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
        Schema::create('payroll_cycles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('frequency', ['weekly', 'biweekly', 'monthly']);
            $table->string('group_type')->nullable(); // e.g., department or location
            $table->string('group_value')->nullable();
            $table->unsignedTinyInteger('run_day_of_month')->nullable();
            $table->unsignedTinyInteger('run_day_of_week')->nullable(); // 0 (Sun) - 6 (Sat)
            $table->date('next_run_date')->nullable();
            $table->date('last_run_date')->nullable();
            $table->boolean('is_paused')->default(false);
            $table->timestamps();
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('payroll_cycle_id')->nullable()->after('employment_status')->constrained('payroll_cycles')->nullOnDelete();
            $table->decimal('pto_balance', 8, 2)->default(0)->after('payroll_cycle_id');
        });

        Schema::create('payroll_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_cycle_id')->nullable()->constrained()->nullOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->dateTime('scheduled_for')->nullable();
            $table->enum('status', ['scheduled', 'processing', 'completed', 'failed', 'paused'])->default('scheduled');
            $table->decimal('gross_total', 12, 2)->default(0);
            $table->decimal('net_total', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('earning_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('calculation_type', ['fixed', 'per_hour', 'multiplier'])->default('fixed');
            $table->decimal('value', 10, 2)->default(0);
            $table->enum('frequency', ['per_run', 'monthly', 'annual'])->default('per_run');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('employee_earning_template', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('earning_template_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount_override', 10, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('deduction_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('rule_type', ['tax', 'benefit', 'custom'])->default('custom');
            $table->decimal('min_amount', 10, 2)->nullable();
            $table->decimal('max_amount', 10, 2)->nullable();
            $table->decimal('rate', 5, 2)->nullable(); // percentage
            $table->decimal('flat_amount', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('payroll_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->cascadeOnDelete();
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('payroll_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('payroll_run_id')->nullable()->constrained('payroll_runs')->nullOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('time_imports', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->foreignId('imported_by')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['pending', 'processed', 'failed'])->default('pending');
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('invalid_rows')->default(0);
            $table->unsignedInteger('variance_flagged')->default(0);
            $table->timestamps();
        });

        Schema::create('payment_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_run_id')->nullable()->constrained('payroll_runs')->nullOnDelete();
            $table->string('file_path')->nullable();
            $table->enum('status', ['draft', 'generated', 'sent'])->default('draft');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::table('payrolls', function (Blueprint $table) {
            $table->foreignId('payroll_cycle_id')->nullable()->after('employee_id')->constrained()->nullOnDelete();
            $table->foreignId('payroll_run_id')->nullable()->after('payroll_cycle_id')->constrained('payroll_runs')->nullOnDelete();
            $table->decimal('base_salary_snapshot', 10, 2)->nullable()->after('net_salary');
            $table->decimal('hourly_rate_snapshot', 10, 2)->nullable()->after('base_salary_snapshot');
            $table->decimal('proration_factor', 5, 2)->default(1)->after('hourly_rate_snapshot');
            $table->decimal('retro_pay', 10, 2)->default(0)->after('proration_factor');
            $table->decimal('earning_template_total', 10, 2)->default(0)->after('retro_pay');
            $table->decimal('adjustment_total', 10, 2)->default(0)->after('earning_template_total');
            $table->boolean('variance_flagged')->default(false)->after('adjustment_total');
            $table->string('payment_file_path')->nullable()->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payroll_cycle_id');
            $table->dropConstrainedForeignId('payroll_run_id');
            $table->dropColumn([
                'base_salary_snapshot',
                'hourly_rate_snapshot',
                'proration_factor',
                'retro_pay',
                'earning_template_total',
                'adjustment_total',
                'variance_flagged',
                'payment_file_path',
            ]);
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payroll_cycle_id');
            $table->dropColumn('pto_balance');
        });

        Schema::dropIfExists('payment_files');
        Schema::dropIfExists('time_imports');
        Schema::dropIfExists('payroll_audit_logs');
        Schema::dropIfExists('payroll_approvals');
        Schema::dropIfExists('deduction_rules');
        Schema::dropIfExists('employee_earning_template');
        Schema::dropIfExists('earning_templates');
        Schema::dropIfExists('payroll_runs');
        Schema::dropIfExists('payroll_cycles');
    }
};

