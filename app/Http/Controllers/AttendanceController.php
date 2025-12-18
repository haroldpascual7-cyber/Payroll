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
        [$hoursWorked, $overtimeHours, $nightDifferentialHours, $timeIn, $timeOut] = $this->calculateWorkHours(
            $attendanceDate,
            $validated['time_in'] ?? null,
            $validated['time_out'] ?? null
        );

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

        [$hoursWorked, $overtimeHours, $nightDifferentialHours, $timeIn, $timeOut] = $this->calculateWorkHours(
            $attendance->attendance_date,
            $validated['time_in'] ?? null,
            $validated['time_out'] ?? null
        );

        $attendance->update(array_merge($validated, [
            'hours_worked' => $hoursWorked,
            'overtime_hours' => $overtimeHours,
            'night_differential_hours' => $nightDifferentialHours,
        ]));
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
                [$hoursWorked, $overtimeHours, $nightDifferentialHours, $timeInCarbon, $timeOutCarbon] = $this->calculateWorkHours(
                    $attendanceDate,
                    $timeIn,
                    $timeOut
                );

                if (!$timeInCarbon || !$timeOutCarbon) {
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

    /**
     * Calculate worked, overtime, and night differential hours from time inputs.
     */
    private function calculateWorkHours(Carbon $attendanceDate, ?string $timeInInput, ?string $timeOutInput): array
    {
        if (!$timeInInput || !$timeOutInput) {
            return [0, 0, 0, null, null];
        }

        // Pin times to the attendance date to avoid cross-day mismatches and allow overnight shifts.
        $timeIn = Carbon::parse($attendanceDate->format('Y-m-d') . ' ' . $timeInInput);
        $timeOut = Carbon::parse($attendanceDate->format('Y-m-d') . ' ' . $timeOutInput);

        // Handle overnight shifts by rolling time out to the next day when needed.
        if ($timeOut->lessThan($timeIn)) {
            $timeOut->addDay();
        }

        $minutesWorked = max(0, $timeIn->diffInMinutes($timeOut, false));
        $hoursWorked = $minutesWorked / 60;
        $overtimeHours = max(0, $hoursWorked - 8);

        // Night differential window: 10 PM - 6 AM (next day)
        $nightStart = $attendanceDate->copy()->setTime(22, 0);
        $nightEnd = $attendanceDate->copy()->addDay()->setTime(6, 0);

        $nightMinutes = 0;
        if ($timeIn->lt($nightEnd) && $timeOut->gt($nightStart)) {
            $nightWindowStart = $timeIn->copy()->max($nightStart);
            $nightWindowEnd = $timeOut->copy()->min($nightEnd);
            $nightMinutes = max(0, $nightWindowEnd->diffInMinutes($nightWindowStart, false));
        }

        $nightDifferentialHours = $nightMinutes / 60;

        return [$hoursWorked, $overtimeHours, $nightDifferentialHours, $timeIn, $timeOut];
    }
}
