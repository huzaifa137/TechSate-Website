<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;

class BackupController extends Controller
{
    public function index()
    {
        $backups = Backup::orderBy('created_at', 'desc')->paginate(10);
        
        $stats = [
            'total' => Backup::count(),
            'database' => Backup::where('type', 'database')->count(),
            'full' => Backup::where('type', 'full')->count(),
        ];
        
        return view('admin.backup.index', compact('backups', 'stats'));
    }

    public function create()
    {
        return view('admin.backup.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:database,full,custom',
            'description' => 'nullable|string',
        ]);

        try {
            $backupName = $request->name . '_' . date('Y-m-d_H-i-s') . '.sql';
            $backupPath = 'backups/' . $backupName;
            
            // Create backup directory if not exists
            if (!File::exists(storage_path('app/public/backups'))) {
                File::makeDirectory(storage_path('app/public/backups'), 0755, true);
            }
            
            // Get database configuration
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');
            
            // Create backup command for MySQL
            $command = sprintf(
                'mysqldump --host=%s --user=%s --password=%s %s > %s',
                $host,
                $username,
                $password,
                $database,
                storage_path('app/public/' . $backupPath)
            );
            
            // Execute backup
            exec($command, $output, $returnCode);
            
            if ($returnCode === 0) {
                $fileSize = File::size(storage_path('app/public/' . $backupPath));
                $formattedSize = $this->formatFileSize($fileSize);
                
                $backup = Backup::create([
                    'name' => $request->name,
                    'file_path' => $backupPath,
                    'file_size' => $formattedSize,
                    'type' => $request->type,
                    'status' => 'completed',
                    'description' => $request->description,
                    'created_by' => Auth::id(),
                ]);
                
                // Log the action
                $this->logActivity('backup_created', "Backup '{$backup->name}' created successfully");
                
                return redirect()->route('admin.backup.index')
                    ->with('success', 'Backup created successfully!');
            } else {
                throw new \Exception('Backup failed');
            }
            
        } catch (\Exception $e) {
            // Log error
            $this->logActivity('backup_failed', "Backup failed: " . $e->getMessage(), 'error');
            
            return redirect()->route('admin.backup.index')
                ->with('error', 'Failed to create backup: ' . $e->getMessage());
        }
    }

    public function download($id)
    {
        $backup = Backup::findOrFail($id);
        $filePath = storage_path('app/public/' . $backup->file_path);
        
        if (File::exists($filePath)) {
            $this->logActivity('backup_downloaded', "Backup '{$backup->name}' downloaded");
            return response()->download($filePath, $backup->name . '.sql');
        }
        
        return redirect()->route('admin.backup.index')
            ->with('error', 'Backup file not found.');
    }

    public function destroy($id)
    {
        $backup = Backup::findOrFail($id);
        $filePath = storage_path('app/public/' . $backup->file_path);
        
        if (File::exists($filePath)) {
            File::delete($filePath);
        }
        
        $backupName = $backup->name;
        $backup->delete();
        
        $this->logActivity('backup_deleted', "Backup '{$backupName}' deleted");
        
        return redirect()->route('admin.backup.index')
            ->with('success', 'Backup deleted successfully!');
    }
    
    private function formatFileSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
    
    private function logActivity($action, $description, $type = 'info')
    {
        SystemLog::create([
            'type' => $type,
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_id' => Auth::id(),
        ]);
    }
}
