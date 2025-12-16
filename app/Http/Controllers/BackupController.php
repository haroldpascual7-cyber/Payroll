<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BackupController extends Controller
{

    public function index()
    {
        $backups = Backup::with('creator')->latest()->paginate(15);
        return view('backups.index', compact('backups'));
    }

    public function create()
    {
        return view('backups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'backup_name' => 'required|string|max:255',
            'backup_type' => 'required|in:Full,Partial',
            'description' => 'nullable|string',
        ]);

        $backupName = $validated['backup_name'] . '_' . date('Y-m-d_His');
        $fileName = $backupName . '.sql';

        // Generate SQL dump
        $sql = $this->generateSqlDump($validated['backup_type']);

        // Save to storage
        $path = 'backups/' . $fileName;
        Storage::put($path, $sql);

        $fileSize = Storage::size($path);

        Backup::create([
            'backup_name' => $validated['backup_name'],
            'file_path' => $path,
            'file_size' => $this->formatBytes($fileSize),
            'backup_type' => $validated['backup_type'],
            'description' => $validated['description'],
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('backups.index')->with('success', 'Backup created successfully.');
    }

    public function download(Backup $backup)
    {
        if (!Storage::exists($backup->file_path)) {
            return redirect()->route('backups.index')->with('error', 'Backup file not found.');
        }

        return Storage::download($backup->file_path);
    }

    public function restore(Backup $backup)
    {
        if (!Storage::exists($backup->file_path)) {
            return redirect()->route('backups.index')->with('error', 'Backup file not found.');
        }

        $sql = Storage::get($backup->file_path);
        
        // Execute SQL (be careful in production!)
        DB::unprepared($sql);

        $backup->update(['restored_at' => Carbon::now()]);

        return redirect()->route('backups.index')->with('success', 'Backup restored successfully.');
    }

    public function destroy(Backup $backup)
    {
        Storage::delete($backup->file_path);
        $backup->delete();
        return redirect()->route('backups.index')->with('success', 'Backup deleted successfully.');
    }

    private function generateSqlDump(string $type): string
    {
        $tables = [
            'users', 'employees', 'payrolls', 'attendances', 
            'deductions', 'chatbot_rules', 'backups'
        ];

        $sql = "-- Payroll System Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";

        foreach ($tables as $table) {
            $rows = DB::table($table)->get();
            
            if ($rows->isEmpty()) {
                continue;
            }

            $sql .= "-- Table: {$table}\n";
            $sql .= "TRUNCATE TABLE `{$table}`;\n\n";

            foreach ($rows as $row) {
                $columns = array_keys((array) $row);
                $values = array_map(function ($value) {
                    return is_null($value) ? 'NULL' : "'" . addslashes($value) . "'";
                }, (array) $row);

                $sql .= "INSERT INTO `{$table}` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $values) . ");\n";
            }

            $sql .= "\n";
        }

        return $sql;
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
