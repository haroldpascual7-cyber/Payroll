<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use App\Models\PayrollRun;
use App\Models\PayrollCycle;
use App\Models\PaymentFile;
use App\Models\PayrollAuditLog;
use App\Models\PayrollApproval;
use App\Models\TimeImport;
use App\Models\PayrollAdjustment;
use App\Models\PayrollPartialPayment;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PayrollController extends Controller
{
    protected $payrollService;

    public function __construct(PayrollService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Payroll::with('employee');

        if (!($user->isAdmin() || $user->isHR())) {
            $employee = $user->employee;
            $query->where('employee_id', $employee->id);
        } else {
            $query->when($request->get('status'), fn ($q, $status) => $q->where('status', $status));
            $query->when($request->get('department'), function ($q, $department) {
                $q->whereHas('employee', fn ($sub) => $sub->where('department', $department));
            });
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('payroll_period_start', [
                    Carbon::parse($request->get('start_date')),
                    Carbon::parse($request->get('end_date')),
                ]);
            }
            if ($request->boolean('variance_only')) {
                $query->where('variance_flagged', true);
            }
        }

        $totals = (clone $query)->selectRaw('SUM(gross_salary) as gross, SUM(total_deductions) as deductions, SUM(net_salary) as net')->first();
        $departments = $user->isAdmin() || $user->isHR()
            ? Employee::select('department')->whereNotNull('department')->distinct()->orderBy('department')->pluck('department')
            : collect();

        $payrolls = $query->latest()->paginate(15)->withQueryString();

        return view('payrolls.index', compact('payrolls', 'totals', 'departments'));
    }

    /**
     * Display the payroll automation and scheduling dashboard.
     * FIX: Added $agedProcessed and $varianceAlerts to resolve "Undefined variable" errors.
     */
    public function automation()
    {
        $cycles = PayrollCycle::with('runs')->orderBy('name')->get();
        $runs = PayrollRun::with(['cycle', 'payrolls.employee'])->latest()->paginate(10);
        $paymentFiles = PaymentFile::with('run')->latest()->take(10)->get();
        $approvals = PayrollApproval::with(['payroll.employee', 'submitter', 'approver'])->latest()->take(10)->get();
        $auditLogs = PayrollAuditLog::with(['actor', 'payroll'])->latest()->take(20)->get();
        $latestImport = TimeImport::latest()->first();

        // 🟢 FIX 1: Query for unpaid payrolls processed more than 14 days ago
        $fourteenDaysAgo = Carbon::now()->subDays(14);
        $agedProcessed = Payroll::where('status', 'Processed') // Assuming 'Processed' means calculated but not yet 'Paid'
                                ->where('processed_at', '<', $fourteenDaysAgo)
                                ->with('employee')
                                ->get();
        
        // 🟢 FIX 2: Query for payrolls flagged with variance
        $varianceAlerts = Payroll::where('variance_flagged', true)
                                ->where('status', '!=', 'Paid') // Only show variance for runs not yet completed/paid
                                ->with('employee')
                                ->get();

        return view('payrolls.automation', compact(
            'cycles',
            'runs',
            'paymentFiles',
            'approvals',
            'auditLogs',
            'latestImport',
            'agedProcessed', // ✅ Passed to view
            'varianceAlerts' // ✅ Passed to view
        ));
    }

    public function storeCycle(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'frequency' => 'required|in:weekly,biweekly,monthly',
            'group_type' => 'nullable|string|max:255',
            'group_value' => 'nullable|string|max:255',
            'run_day_of_month' => 'nullable|integer|min:1|max:28',
            'run_day_of_week' => 'nullable|integer|min:0|max:6',
        ]);

        $cycle = PayrollCycle::create([
            'name' => $validated['name'],
            'frequency' => $validated['frequency'],
            'group_type' => $validated['group_type'] ?? null,
            'group_value' => $validated['group_value'] ?? null,
            'run_day_of_month' => $validated['run_day_of_month'] ?? null,
            'run_day_of_week' => $validated['run_day_of_week'] ?? null,
            'next_run_date' => $this->payrollService->calculateNextRunDate(new PayrollCycle($validated)),
        ]);

        return redirect()->route('payrolls.automation')->with('success', 'Payroll cycle created.');
    }

    public function toggleCycle(PayrollCycle $cycle)
    {
        $cycle->update([
            'is_paused' => !$cycle->is_paused,
            'next_run_date' => $cycle->is_paused ? null : $this->payrollService->calculateNextRunDate($cycle),
        ]);

        return redirect()->route('payrolls.automation')->with('success', $cycle->is_paused ? 'Cycle paused' : 'Cycle resumed');
    }

    public function create()
    {
        $employees = Employee::where('employment_status', 'Active')->get();
        $cycles = PayrollCycle::all();

        return view('payrolls.create', compact('employees', 'cycles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'payroll_period_start' => 'required|date',
            'payroll_period_end' => 'required|date|after:payroll_period_start',
            'payroll_cycle_id' => 'nullable|exists:payroll_cycles,id',
            'payroll_run_id' => 'nullable|exists:payroll_runs,id',
        ]);

        $employee = Employee::findOrFail($validated['employee_id']);
        $startDate = Carbon::parse($validated['payroll_period_start']);
        $endDate = Carbon::parse($validated['payroll_period_end']);

        $cycle = isset($validated['payroll_cycle_id']) ? PayrollCycle::find($validated['payroll_cycle_id']) : $employee->payrollCycle;
        $run = isset($validated['payroll_run_id']) ? PayrollRun::find($validated['payroll_run_id']) : null;

        $payroll = $this->payrollService->processPayroll($employee, $startDate, $endDate, $run, $cycle);
        $payroll->update([
            'processed_at' => now(),
            'cost_center' => $employee->department,
            'currency_code' => 'PHP',
            'fx_rate' => 1,
            'gross_base' => $payroll->gross_salary,
            'net_base' => $payroll->net_salary,
            'balance_amount' => $payroll->net_salary,
        ]);

        return redirect()->route('payrolls.show', $payroll)->with('success', 'Payroll processed successfully.');
    }

    public function show(Payroll $payroll)
    {
        $payroll->load('employee', 'deductions');
        return view('payrolls.show', compact('payroll'));
    }

    public function edit(Payroll $payroll)
    {
        return view('payrolls.edit', compact('payroll'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        $validated = $request->validate([
            'status' => 'required|in:Draft,Processed,Paid',
            'notes' => 'nullable|string',
        ]);

        $payroll->update($validated);
        return redirect()->route('payrolls.show', $payroll)->with('success', 'Payroll updated successfully.');
    }

    public function destroy(Payroll $payroll)
    {
        if ($payroll->is_locked) {
            return redirect()->route('payrolls.index')->with('error', 'Payroll is locked and cannot be deleted.');
        }
        $payroll->delete();
        return redirect()->route('payrolls.index')->with('success', 'Payroll deleted successfully.');
    }

    public function scheduleRun(Request $request)
    {
        $validated = $request->validate([
            'payroll_cycle_id' => 'nullable|exists:payroll_cycles,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after:period_start',
            'scheduled_for' => 'nullable|date',
            'notify_on_completion' => 'nullable|boolean',
        ]);

        $run = PayrollRun::create([
            'payroll_cycle_id' => $validated['payroll_cycle_id'] ?? null,
            'period_start' => $validated['period_start'],
            'period_end' => $validated['period_end'],
            'scheduled_for' => $validated['scheduled_for'] ?? now()->addDay(),
            'status' => 'scheduled',
            'notify_on_completion' => (bool)($validated['notify_on_completion'] ?? false),
        ]);

        PayrollApproval::create([
            'payroll_id' => null,
            'submitted_by' => Auth::id(),
            'status' => 'pending',
            'notes' => 'Payroll run scheduled',
        ]);

        if ($run->notify_on_completion) {
            $this->notifyStub('Payroll run scheduled', ['run_id' => $run->id]);
        }

        return redirect()->route('payrolls.automation')->with('success', 'Payroll run scheduled.');
    }

    public function processRun(PayrollRun $run)
    {
        if ($run->status === 'completed') {
            return redirect()->route('payrolls.automation')->with('success', 'Run already completed.');
        }

        $employees = Employee::where('employment_status', 'Active')
            ->when($run->cycle && $run->cycle->group_type === 'department', function ($query) use ($run) {
                $query->where('department', $run->cycle->group_value);
            })
            ->get();

        $this->payrollService->processRun($run, $employees);

        foreach ($run->payrolls as $payroll) {
            PayrollApproval::updateOrCreate(
                [
                    'payroll_id' => $payroll->id,
                ],
                [
                    'submitted_by' => Auth::id(),
                    'status' => 'pending',
                    'notes' => 'Awaiting approval',
                ]
            );
        }

        Log::info('Payroll run processed', ['run_id' => $run->id]);
        if ($run->notify_on_completion) {
            $this->notifyStub('Payroll run completed', ['run_id' => $run->id, 'employees' => $employees->count()]);
        }

        return redirect()->route('payrolls.automation')->with('success', 'Payroll run processed.');
    }

    public function pauseRun(PayrollRun $run)
    {
        $run->update(['status' => 'paused']);
        return redirect()->route('payrolls.automation')->with('success', 'Run paused.');
    }

    public function resumeRun(PayrollRun $run)
    {
        $run->update(['status' => 'scheduled']);
        return redirect()->route('payrolls.automation')->with('success', 'Run resumed.');
    }

    public function generatePaymentFile(PayrollRun $run)
    {
        $file = $this->payrollService->generatePaymentFile($run);
        $run->payrolls()->update(['payment_file_path' => $file->file_path]);

        return redirect()->route('payrolls.automation')->with('success', 'Payment file generated.');
    }

    public function retryPaymentFile(PaymentFile $paymentFile)
    {
        $run = $paymentFile->run;
        $paymentFile->update(['status' => 'draft']);
        $file = $this->payrollService->generatePaymentFile($run);
        $run->payrolls()->update(['payment_file_path' => $file->file_path]);

        return redirect()->route('payrolls.automation')->with('success', 'Payment file regenerated.');
    }

    public function markRunPaid(PayrollRun $run)
    {
        $run->payrolls()->update(['status' => 'Paid']);
        $run->update(['status' => 'completed']);

        PayrollAuditLog::create([
            'payroll_run_id' => $run->id,
            'actor_id' => Auth::id(),
            'action' => 'run_marked_paid',
            'meta' => ['payrolls_marked' => $run->payrolls()->count()],
        ]);

        return redirect()->route('payrolls.automation')->with('success', 'Run marked as paid.');
    }

    public function preview(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'payroll_period_start' => 'required|date',
            'payroll_period_end' => 'required|date|after:payroll_period_start',
        ]);

        $employee = Employee::findOrFail($validated['employee_id']);
        $startDate = Carbon::parse($validated['payroll_period_start']);
        $endDate = Carbon::parse($validated['payroll_period_end']);

        $preview = $this->payrollService->calculatePayroll($employee, $startDate, $endDate);

        return response()->json([
            'data' => $preview,
        ]);
    }

    public function exportCsv(Request $request)
    {
        if (!(Auth::user()->isAdmin() || Auth::user()->isHR())) {
            abort(403);
        }

        $query = Payroll::with('employee')
            ->when($request->get('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->get('department'), function ($q, $department) {
                $q->whereHas('employee', fn ($sub) => $sub->where('department', $department));
            })
            ->when($request->get('start_date') && $request->get('end_date'), function ($q) use ($request) {
                $q->whereBetween('payroll_period_start', [
                    Carbon::parse($request->get('start_date')),
                    Carbon::parse($request->get('end_date')),
                ]);
            })
            ->when($request->boolean('variance_only'), fn ($q) => $q->where('variance_flagged', true));

        $rows = $query->orderByDesc('payroll_period_start')->get()->map(function ($payroll) {
            return [
                $payroll->employee->employee_number,
                $payroll->employee->full_name,
                $payroll->employee->department,
                $payroll->cost_center,
                $payroll->payroll_period_start?->format('Y-m-d'),
                $payroll->payroll_period_end?->format('Y-m-d'),
                $payroll->currency_code,
                $payroll->fx_rate,
                $payroll->gross_salary,
                $payroll->gross_base,
                $payroll->total_deductions,
                $payroll->net_salary,
                $payroll->net_base,
                $payroll->penalty_amount,
                $payroll->partial_paid_amount,
                $payroll->balance_amount,
                $payroll->status,
                $payroll->variance_flagged ? 'Yes' : 'No',
            ];
        });

        $csv = $rows->prepend([
            'Employee #', 'Name', 'Department', 'Cost Center', 'Start', 'End', 'Currency', 'FX Rate', 'Gross', 'Gross (Base)', 'Deductions', 'Net', 'Net (Base)', 'Penalty', 'Partial Paid', 'Balance', 'Status', 'Variance Flag',
        ])->map(fn ($row) => implode(',', $row))->implode("\n");

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="payrolls.csv"',
        ]);
    }

    public function pay(Payroll $payroll)
    {
        if (!(Auth::user()->isAdmin() || Auth::user()->isHR())) {
            abort(403);
        }

        $payroll->update(['status' => 'Paid', 'balance_amount' => 0, 'partial_paid_amount' => $payroll->net_salary]);

        PayrollAuditLog::create([
            'payroll_id' => $payroll->id,
            'actor_id' => Auth::id(),
            'action' => 'payroll_marked_paid',
            'meta' => ['manual' => true],
        ]);

        return back()->with('success', 'Payroll marked as paid.');
    }

    public function addAdjustment(Payroll $payroll, Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:debit,credit',
            'amount' => 'required|numeric|min:0.01',
            'reason' => 'nullable|string',
        ]);

        if ($payroll->is_locked) {
            return back()->with('error', 'Payroll is locked.');
        }

        PayrollAdjustment::create([
            'payroll_id' => $payroll->id,
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'reason' => $validated['reason'] ?? null,
        ]);

        $delta = $validated['type'] === 'credit' ? $validated['amount'] : -$validated['amount'];
        $payroll->increment('net_salary', $delta);
        $payroll->increment('adjustment_total', $delta);
        $payroll->increment('balance_amount', $delta);

        PayrollAuditLog::create([
            'payroll_id' => $payroll->id,
            'actor_id' => Auth::id(),
            'action' => 'payroll_adjustment',
            'meta' => $validated,
        ]);

        return back()->with('success', 'Adjustment added.');
    }

    public function partialPay(Payroll $payroll, Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        if ($payroll->is_locked) {
            return back()->with('error', 'Payroll is locked.');
        }

        $amount = min($validated['amount'], $payroll->balance_amount);
        PayrollPartialPayment::create([
            'payroll_id' => $payroll->id,
            'amount' => $amount,
            'paid_at' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        $payroll->decrement('balance_amount', $amount);
        $payroll->increment('partial_paid_amount', $amount);

        if ($payroll->balance_amount <= 0) {
            $payroll->update(['status' => 'Paid']);
        }

        PayrollAuditLog::create([
            'payroll_id' => $payroll->id,
            'actor_id' => Auth::id(),
            'action' => 'payroll_partial_payment',
            'meta' => ['amount' => $amount],
        ]);

        return back()->with('success', 'Partial payment recorded.');
    }

    public function bulkApprove(Request $request)
    {
        $validated = $request->validate([
            'approval_ids' => 'required|array|min:1',
            'approval_ids.*' => 'exists:payroll_approvals,id',
        ]);

        $approvals = PayrollApproval::whereIn('id', $validated['approval_ids'])->get();
        foreach ($approvals as $approval) {
            $approval->update([
                'approved_by' => Auth::id(),
                'status' => 'approved',
            ]);
            $approval->payroll?->update(['status' => 'Paid', 'balance_amount' => 0, 'partial_paid_amount' => $approval->payroll?->net_salary]);
        }

        return back()->with('success', 'Selected payrolls approved.');
    }

    public function bulkReject(Request $request)
    {
        $validated = $request->validate([
            'approval_ids' => 'required|array|min:1',
            'approval_ids.*' => 'exists:payroll_approvals,id',
            'notes' => 'nullable|string',
        ]);

        $approvals = PayrollApproval::whereIn('id', $validated['approval_ids'])->get();
        foreach ($approvals as $approval) {
            $approval->update([
                'approved_by' => Auth::id(),
                'status' => 'rejected',
                'notes' => $validated['notes'] ?? null,
            ]);
        }

        return back()->with('success', 'Selected payrolls rejected.');
    }

    public function unlock(Payroll $payroll)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
        $payroll->update(['is_locked' => false]);
        PayrollAuditLog::create([
            'payroll_id' => $payroll->id,
            'actor_id' => Auth::id(),
            'action' => 'payroll_unlocked',
        ]);

        return back()->with('success', 'Payroll unlocked.');
    }

    public function submitForApproval(Payroll $payroll)
    {
        PayrollApproval::updateOrCreate(
            ['payroll_id' => $payroll->id],
            [
                'submitted_by' => Auth::id(),
                'status' => 'pending',
                'notes' => 'Submitted for approval',
            ]
        );

        return redirect()->route('payrolls.show', $payroll)->with('success', 'Payroll submitted for approval.');
    }

    public function approve(PayrollApproval $approval)
    {
        $approval->update([
            'approved_by' => Auth::id(),
            'status' => 'approved',
        ]);

        // Note: Assuming 'Paid' status change happens here or in bulkApprove based on business logic
        $approval->payroll?->update(['status' => 'Paid']);

        PayrollAuditLog::create([
            'payroll_id' => $approval->payroll_id,
            'actor_id' => Auth::id(),
            'action' => 'payroll_approved',
            'meta' => ['approval_id' => $approval->id],
        ]);

        $this->notifyStub('Payroll approved', ['payroll_id' => $approval->payroll_id]);

        return back()->with('success', 'Payroll approved.');
    }

    public function reject(PayrollApproval $approval, Request $request)
    {
        $approval->update([
            'approved_by' => Auth::id(),
            'status' => 'rejected',
            'notes' => $request->get('notes'),
        ]);

        PayrollAuditLog::create([
            'payroll_id' => $approval->payroll_id,
            'actor_id' => Auth::id(),
            'action' => 'payroll_rejected',
            'meta' => ['approval_id' => $approval->id, 'notes' => $request->get('notes')],
        ]);

        $this->notifyStub('Payroll rejected', ['payroll_id' => $approval->payroll_id]);

        return back()->with('success', 'Payroll rejected.');
    }

    /**
     * Notification stub for future email/queue integration.
     */
    protected function notifyStub(string $message, array $meta = []): void
    {
        Log::info('[Notification]', ['message' => $message, 'meta' => $meta]);
    }
}