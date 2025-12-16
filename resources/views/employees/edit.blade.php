@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Employee</h2>
        
        <form method="POST" action="{{ route('employees.update', $employee) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">First Name *</label>
                    <input type="text" name="first_name" value="{{ $employee->first_name }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Last Name *</label>
                    <input type="text" name="last_name" value="{{ $employee->last_name }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email *</label>
                    <input type="email" name="email" value="{{ $employee->email }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Position *</label>
                    <input type="text" name="position" value="{{ $employee->position }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Department *</label>
                    <input type="text" name="department" value="{{ $employee->department }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Hire Date *</label>
                    <input type="date" name="hire_date" value="{{ old('hire_date', $employee->hire_date ? $employee->hire_date->format('Y-m-d') : '') }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Base Salary *</label>
                    <input type="number" name="base_salary" value="{{ $employee->base_salary }}" step="0.01" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Employment Status *</label>
                    <select id="employment_status" name="employment_status" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                        <option value="Active" {{ old('employment_status', $employee->employment_status) === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ old('employment_status', $employee->employment_status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="Terminated" {{ old('employment_status', $employee->employment_status) === 'Terminated' ? 'selected' : '' }}>Terminated</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end gap-4">
                <a href="{{ route('employees.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update Employee</button>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusSelect = document.getElementById('employment_status');
    if (!statusSelect) return;
    statusSelect.addEventListener('change', function (e) {
        if (e.target.value === 'Terminated') {
            const ok = confirm('Are you sure you want to set this employee to Terminated? This may affect payroll and access.');
            if (!ok) {
                // revert to previous value
                e.target.value = '{{ $employee->employment_status }}';
            }
        }
    });
});
</script>
@endsection

