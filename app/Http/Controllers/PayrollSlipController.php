<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\PayrollRun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollSlipController extends Controller
{
    public function show(Payroll $payroll)
    {
        $user = Auth::user();
        
        // Check if user has access
        if (!$user->isAdmin() && !$user->isHR()) {
            if ($payroll->employee->user_id !== $user->id) {
                abort(403);
            }
        }

        $payroll->load('employee', 'deductions');
        return view('payrolls.slip', compact('payroll'));
    }

    public function download(Payroll $payroll)
    {
        $user = Auth::user();
        
        // Check if user has access
        if (!$user->isAdmin() && !$user->isHR()) {
            if ($payroll->employee->user_id !== $user->id) {
                abort(403);
            }
        }

        $payroll->load('employee', 'deductions');
        $pdf = Pdf::loadView('payrolls.slip-pdf', compact('payroll'));
        
        return $pdf->download('payroll-slip-' . $payroll->employee->employee_number . '-' . date('Y-m-d', strtotime($payroll->payroll_period_start)) . '.pdf');
    }

    public function downloadRun(PayrollRun $run)
    {
        $payrolls = $run->payrolls()->with('employee')->get();
        $pdf = Pdf::loadView('payrolls.run-slips-pdf', compact('run', 'payrolls'));

        return $pdf->download('payroll-run-' . $run->id . '-payslips.pdf');
    }

    public function delete(Payroll $payroll)
    {
        $user = Auth::user();
        
        // Check authorization - only admin or HR can delete
        if (!$user->isAdmin() && !$user->isHR()) {
            abort(403, 'Unauthorized action.');
        }

        // Check if payroll is locked - prevent deletion of locked records
        if ($payroll->is_locked) {
            return response()->json([
                'message' => 'Cannot delete locked payroll records.',
            ], 422);
        }

        $employeeNumber = $payroll->employee->employee_number;
        $payroll->delete();

        return response()->json([
            'message' => 'Payroll record for employee ' . $employeeNumber . ' deleted successfully.',
        ]);
    }
}
