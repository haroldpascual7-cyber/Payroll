@extends('layouts.app')

@section('title', 'Log Attendance')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Log Attendance</h2>
        
        <form method="POST" action="{{ route('attendances.store') }}" class="space-y-6">
            @csrf
            
            @if(auth()->user()->isAdmin() || auth()->user()->isHR())
            <div>
                <label class="block text-sm font-medium text-gray-700">Employee *</label>
                <select name="employee_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">Select Employee</option>
                    @foreach($employees as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->full_name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Date *</label>
                <input type="date" name="attendance_date" value="{{ date('Y-m-d') }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Time In</label>
                    <input type="time" name="time_in" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Time Out</label>
                    <input type="time" name="time_out" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Status *</label>
                <select name="status" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="Present">Present</option>
                    <option value="Absent">Absent</option>
                    <option value="Late">Late</option>
                    <option value="On Leave">On Leave</option>
                    <option value="Half Day">Half Day</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Leave Type</label>
                <select name="leave_type" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="None">None</option>
                    <option value="Sick Leave">Sick Leave</option>
                    <option value="Vacation Leave">Vacation Leave</option>
                    <option value="Emergency Leave">Emergency Leave</option>
                    <option value="Maternity Leave">Maternity Leave</option>
                    <option value="Paternity Leave">Paternity Leave</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Remarks</label>
                <textarea name="remarks" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
            </div>
            
            <div class="flex justify-end gap-4">
                <a href="{{ route('attendances.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Save Attendance</button>
            </div>
        </form>
    </div>
</div>
@endsection

