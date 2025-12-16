@extends('layouts.app')

@section('title', 'Import Attendance')

@section('content')
<div class="max-w-3xl mx-auto space-y-4">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Time & Attendance Import</h2>
                <p class="text-sm text-gray-500">Upload CSV with columns: employee_number,date,time_in,time_out,status.</p>
            </div>
            <a href="{{ route('attendances.index') }}" class="text-blue-600 hover:underline">Back to attendance</a>
        </div>

        <form method="POST" action="{{ route('attendances.import.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">CSV File *</label>
                <input type="file" name="file" required class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="bg-blue-50 border border-blue-100 text-blue-800 text-sm rounded-lg p-3">
                Variance flags are added for rows with more than 12 hours or negative hours.
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('attendances.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Upload & Validate</button>
            </div>
        </form>
    </div>
</div>
@endsection

