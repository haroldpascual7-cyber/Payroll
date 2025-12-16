@extends('layouts.app')

@section('title', 'Attendance Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Attendance Details</h2>
            @if(auth()->user()->isAdmin() || auth()->user()->isHR())
            <a href="{{ route('attendances.edit', $attendance) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Edit</a>
            @endif
        </div>
        
        <div class="grid grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-600">Employee</p>
                <p class="font-medium">{{ $attendance->employee->full_name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Date</p>
                <p class="font-medium">{{ $attendance->attendance_date->format('F d, Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Time In</p>
                <p class="font-medium">{{ $attendance->time_in ? date('H:i A', strtotime($attendance->time_in)) : 'Not logged' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Time Out</p>
                <p class="font-medium">{{ $attendance->time_out ? date('H:i A', strtotime($attendance->time_out)) : 'Not logged' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Hours Worked</p>
                <p class="font-medium">{{ number_format($attendance->hours_worked, 2) }} hours</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Overtime Hours</p>
                <p class="font-medium">{{ number_format($attendance->overtime_hours, 2) }} hours</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Night Differential</p>
                <p class="font-medium">{{ number_format($attendance->night_differential_hours, 2) }} hours</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Status</p>
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                    {{ $attendance->status === 'Present' ? 'bg-green-100 text-green-800' : ($attendance->status === 'Absent' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                    {{ $attendance->status }}
                </span>
            </div>
            @if($attendance->remarks)
            <div class="col-span-2">
                <p class="text-sm text-gray-600">Remarks</p>
                <p class="font-medium">{{ $attendance->remarks }}</p>
            </div>
            @endif
        </div>
        
        <div class="mt-6">
            <a href="{{ route('attendances.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Back</a>
        </div>
    </div>
</div>
@endsection

