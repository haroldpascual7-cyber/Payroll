@extends('layouts.app')

@section('title', 'Create Backup')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Create Backup</h2>
        
        <form method="POST" action="{{ route('backups.store') }}" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Backup Name *</label>
                <input type="text" name="backup_name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Backup Type *</label>
                <select name="backup_type" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="Full">Full Backup</option>
                    <option value="Partial">Partial Backup</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
            </div>
            
            <div class="flex justify-end gap-4">
                <a href="{{ route('backups.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Create Backup</button>
            </div>
        </form>
    </div>
</div>
@endsection

