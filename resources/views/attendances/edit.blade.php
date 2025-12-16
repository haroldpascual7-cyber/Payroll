@extends('layouts.app')

@section('title', 'Edit Attendance')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Attendance</h2>
        
        <form method="POST" action="{{ route('attendances.update', $attendance) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Time In</label>
                    <input type="time" name="time_in" value="{{ $attendance->time_in ? date('H:i', strtotime($attendance->time_in)) : '' }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Time Out</label>
                    <input type="time" name="time_out" value="{{ $attendance->time_out ? date('H:i', strtotime($attendance->time_out)) : '' }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Status *</label>
                <select name="status" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="Present" {{ $attendance->status === 'Present' ? 'selected' : '' }}>Present</option>
                    <option value="Absent" {{ $attendance->status === 'Absent' ? 'selected' : '' }}>Absent</option>
                    <option value="Late" {{ $attendance->status === 'Late' ? 'selected' : '' }}>Late</option>
                    <option value="On Leave" {{ $attendance->status === 'On Leave' ? 'selected' : '' }}>On Leave</option>
                    <option value="Half Day" {{ $attendance->status === 'Half Day' ? 'selected' : '' }}>Half Day</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Leave Type</label>
                <select name="leave_type" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="None" {{ $attendance->leave_type === 'None' ? 'selected' : '' }}>None</option>
                    <option value="Sick Leave" {{ $attendance->leave_type === 'Sick Leave' ? 'selected' : '' }}>Sick Leave</option>
                    <option value="Vacation Leave" {{ $attendance->leave_type === 'Vacation Leave' ? 'selected' : '' }}>Vacation Leave</option>
                    <option value="Emergency Leave" {{ $attendance->leave_type === 'Emergency Leave' ? 'selected' : '' }}>Emergency Leave</option>
                    <option value="Maternity Leave" {{ $attendance->leave_type === 'Maternity Leave' ? 'selected' : '' }}>Maternity Leave</option>
                    <option value="Paternity Leave" {{ $attendance->leave_type === 'Paternity Leave' ? 'selected' : '' }}>Paternity Leave</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Remarks</label>
                <textarea name="remarks" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">{{ $attendance->remarks }}</textarea>
            </div>
            
            <div class="flex justify-end gap-4">
                <a href="{{ route('attendances.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update Attendance</button>
            </div>
        </form>
    </div>
</div>
@endsection

