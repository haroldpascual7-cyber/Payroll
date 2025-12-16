<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\TimeImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->isHR()) {
            $attendances = Attendance::with('employee')->latest()->paginate(15);
        } else {
            $employee = $user->employee;
            $attendances = Attendance::where('employee_id', $employee->id)->latest()->paginate(15);
        }

        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $user = Auth::user();
        $employees = $user->isAdmin() || $user->isHR() 
            ? Employee::where('employment_status', 'Active')->get()
            : collect([$user->employee])->filter();
        
        return view('attendances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $employeeId = $user->isAdmin() || $user->isHR() 
            ? $request->employee_id 
            : $user->employee->id;

        $validated = $request->validate([
            'employee_id' => $user->isAdmin() || $user->isHR() ? 'required|exists:employees,id' : 'nullable',
            'attendance_date' => 'required|date',
            'time_in' => 'nullable|date_format:H:i',
            'time_out' => 'nullable|date_format:H:i|after:time_in',
            'status' => 'required|in:Present,Absent,Late,On Leave,Half Day',
            'leave_type' => 'required_if:status,On Leave|in:None,Sick Leave,Vacation Leave,Emergency Leave,Maternity Leave,Paternity Leave',
            'remarks' => 'nullable|string',
        ]);

        $attendanceDate = Carbon::parse($validated['attendance_date']);
        $timeIn = $validated['time_in'] ? Carbon::parse($validated['time_in']) : null;
        $timeOut = $validated['time_out'] ? Carbon::parse($validated['time_out']) : null;

        // Calculate hours worked
        $hoursWorked = 0;
        $overtimeHours = 0;
        $nightDifferentialHours = 0;

        if ($timeIn && $timeOut) {
            $totalMinutes = $timeOut->diffInMinutes($timeIn);
            $hoursWorked = $totalMinutes / 60;
            
            // Calculate overtime (beyond 8 hours)
            if ($hoursWorked > 8) {
                $overtimeHours = $hoursWorked - 8;
                $hoursWorked = 8;
            }

            // Calculate night differential (10 PM - 6 AM)
            $nightStart = $attendanceDate->copy()->setTime(22, 0);
            $nightEnd = $attendanceDate->copy()->addDay()->setTime(6, 0);
            
            if ($timeIn->lt($nightEnd) && $timeOut->gt($nightStart)) {
                $nightMinutes = min($timeOut->diffInMinutes($nightStart), $nightEnd->diffInMinutes($timeIn));
                $nightDifferentialHours = max(0, $nightMinutes / 60);
            }
        }

        Attendance::updateOrCreate(
            [
                'employee_id' => $employeeId,
                'attendance_date' => $attendanceDate,
            ],
            [
                'time_in' => $timeIn,
                'time_out' => $timeOut,
                'hours_worked' => $hoursWorked,
                'overtime_hours' => $overtimeHours,
                'night_differential_hours' => $nightDifferentialHours,
                'status' => $validated['status'],
                'leave_type' => $validated['leave_type'] ?? 'None',
                'remarks' => $validated['remarks'] ?? null,
            ]
        );

        return redirect()->route('attendances.index')->with('success', 'Attendance recorded successfully.');
    }

    public function show(Attendance $attendance)
    {
        $attendance->load('employee');
        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        return view('attendances.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'time_in' => 'nullable|date_format:H:i',
            'time_out' => 'nullable|date_format:H:i|after:time_in',
            'status' => 'required|in:Present,Absent,Late,On Leave,Half Day',
            'leave_type' => 'required_if:status,On Leave|in:None,Sick Leave,Vacation Leave,Emergency Leave,Maternity Leave,Paternity Leave',
            'remarks' => 'nullable|string',
        ]);

        $attendance->update($validated);
        return redirect()->route('attendances.index')->with('success', 'Attendance updated successfully.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendances.index')->with('success', 'Attendance deleted successfully.');
    }

    public function import()
    {
        return view('attendances.import');
    }

    public function importStore(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('file');
        $import = TimeImport::create([
            'file_name' => $file->getClientOriginalName(),
            'imported_by' => Auth::id(),
        ]);

        $totalRows = 0;
        $invalidRows = 0;
        $varianceFlagged = 0;

        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            // Skip header
            fgetcsv($handle);

            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                $totalRows++;
                [$employeeNumber, $date, $timeIn, $timeOut, $status] = array_pad($data, 5, null);

                $employee = Employee::where('employee_number', $employeeNumber)->first();
                if (!$employee || !$date) {
                    $invalidRows++;
                    continue;
                }

                $attendanceDate = Carbon::parse($date);
                $timeInCarbon = $timeIn ? Carbon::parse($timeIn) : null;
                $timeOutCarbon = $timeOut ? Carbon::parse($timeOut) : null;

                $hoursWorked = 0;
                $overtimeHours = 0;
                $nightDifferentialHours = 0;

                if ($timeInCarbon && $timeOutCarbon && $timeOutCarbon->gt($timeInCarbon)) {
                    $totalMinutes = $timeOutCarbon->diffInMinutes($timeInCarbon);
                    $hoursWorked = $totalMinutes / 60;

                    if ($hoursWorked > 8) {
                        $overtimeHours = $hoursWorked - 8;
                        $hoursWorked = 8;
                    }

                    $nightStart = $attendanceDate->copy()->setTime(22, 0);
                    $nightEnd = $attendanceDate->copy()->addDay()->setTime(6, 0);

                    if ($timeInCarbon->lt($nightEnd) && $timeOutCarbon->gt($nightStart)) {
                        $nightMinutes = min($timeOutCarbon->diffInMinutes($nightStart), $nightEnd->diffInMinutes($timeInCarbon));
                        $nightDifferentialHours = max(0, $nightMinutes / 60);
                    }
                } else {
                    $invalidRows++;
                    continue;
                }

                $variance = $hoursWorked > 12 || $hoursWorked < 0;
                if ($variance) {
                    $varianceFlagged++;
                }

                Attendance::updateOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'attendance_date' => $attendanceDate,
                    ],
                    [
                        'time_in' => $timeInCarbon,
                        'time_out' => $timeOutCarbon,
                        'hours_worked' => $hoursWorked,
                        'overtime_hours' => $overtimeHours,
                        'night_differential_hours' => $nightDifferentialHours,
                        'status' => $status ?: 'Present',
                        'leave_type' => 'None',
                        'remarks' => $variance ? 'Variance flagged' : null,
                    ]
                );
            }

            fclose($handle);
        }

        $import->update([
            'status' => 'processed',
            'total_rows' => $totalRows,
            'invalid_rows' => $invalidRows,
            'variance_flagged' => $varianceFlagged,
        ]);

        return redirect()->route('attendances.index')->with('success', 'Attendance file imported with validation.');
    }
}
