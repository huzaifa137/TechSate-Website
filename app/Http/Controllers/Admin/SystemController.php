<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemLog;
use App\Models\User;
use App\Models\Project;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;

class SystemController extends Controller
{
    public function index()
    {
        // System Information
        $systemInfo = [
            'laravel_version' => app()->version(),
            'php_version' => phpversion(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'database' => config('database.default'),
            'server_time' => now()->format('Y-m-d H:i:s'),
            'timezone' => config('app.timezone'),
            'debug_mode' => config('app.debug') ? 'Enabled' : 'Disabled',
            'environment' => app()->environment(),
        ];
        
        // Application Statistics
        $stats = [
            'total_users' => User::count(),
            'total_projects' => Project::count(),
            'total_messages' => Message::count(),
            'completed_projects' => Project::where('status', 'Completed')->count(),
            'active_users' => User::where('is_active', true)->count(),
        ];
        
        // Recent Logs
        $recentLogs = SystemLog::orderBy('created_at', 'desc')->limit(20)->get();
        
        // Cache Information
        $cacheInfo = [
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
        ];
        
        return view('admin.system.index', compact('systemInfo', 'stats', 'recentLogs', 'cacheInfo'));
    }
    
    public function logs()
    {
        $logs = SystemLog::with('user')->orderBy('created_at', 'desc')->paginate(30);
        return view('admin.system.logs', compact('logs'));
    }
    
    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            
            $this->logActivity('cache_cleared', 'Application cache cleared successfully');
            
            return redirect()->route('admin.system.index')
                ->with('success', 'Cache cleared successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.system.index')
                ->with('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    }
    
    public function optimize()
    {
        try {
            Artisan::call('optimize');
            
            $this->logActivity('optimized', 'Application optimized successfully');
            
            return redirect()->route('admin.system.index')
                ->with('success', 'Application optimized successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.system.index')
                ->with('error', 'Failed to optimize: ' . $e->getMessage());
        }
    }
    
    public function clearLogs()
    {
        try {
            SystemLog::truncate();
            
            $this->logActivity('logs_cleared', 'System logs cleared');
            
            return redirect()->route('admin.system.logs')
                ->with('success', 'System logs cleared successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.system.logs')
                ->with('error', 'Failed to clear logs: ' . $e->getMessage());
        }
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