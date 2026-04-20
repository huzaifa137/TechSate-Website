<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Message;
use App\Models\User;
use App\Models\Receipt;
use App\Models\Blog;
use App\Models\Visitor;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Verify user is admin - using direct role check
        $user = Auth::user();
        if (!$user || ($user->role != User::ROLE_SUPER_ADMIN && $user->role != User::ROLE_ADMIN)) {
            abort(403, 'Unauthorized access. Admin privileges required.');
        }

        // =============================================
        // VISITORS STATISTICS
        // =============================================
        $totalVisitors = Visitor::distinct('ip_address')->count('ip_address');
        
        // Calculate growth
        $thisMonthVisitors = Visitor::whereMonth('visited_at', now()->month)
            ->distinct('ip_address')
            ->count('ip_address');
        
        $lastMonthVisitors = Visitor::whereMonth('visited_at', now()->subMonth()->month)
            ->distinct('ip_address')
            ->count('ip_address');
        
        $visitorsGrowth = 0;
        if ($lastMonthVisitors > 0) {
            $visitorsGrowth = round((($thisMonthVisitors - $lastMonthVisitors) / $lastMonthVisitors) * 100, 1);
        }
        $growthSymbol = $visitorsGrowth >= 0 ? '+' : '';
        
        // =============================================
        // PROJECTS STATISTICS
        // =============================================
        $totalProjects = Project::count();
        $completedProjects = Project::where('status', 'Completed')->count();
        $inProgressProjects = Project::where('status', 'In Progress')->count();
        $planningProjects = Project::where('status', 'Planning')->count();
        
        $recentProjects = Project::orderBy('created_at', 'desc')->limit(5)->get();
        
        // =============================================
        // MESSAGES STATISTICS
        // =============================================
        $totalMessages = Message::count();
        $newMessages = Message::where('status', 'New')->count();
        $readMessages = Message::where('status', 'Read')->count();
        $repliedMessages = Message::where('status', 'Replied')->count();
        
        $recentMessages = Message::orderBy('created_at', 'desc')->limit(5)->get();
        
        // =============================================
        // USERS STATISTICS
        // =============================================
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $inactiveUsers = User::where('is_active', false)->count();
        $superAdmins = User::where('role', User::ROLE_SUPER_ADMIN)->count();
        $admins = User::where('role', User::ROLE_ADMIN)->count();
        $staff = User::where('role', User::ROLE_STAFF)->count();
        
        // =============================================
        // RECEIPTS STATISTICS
        // =============================================
        $totalReceipts = Receipt::count();
        $totalRevenue = Receipt::sum('amount');
        $recentReceipts = Receipt::orderBy('created_at', 'desc')->limit(5)->get();
        
        // =============================================
        // BLOG STATISTICS
        // =============================================
        $totalBlogs = Blog::count();
        $publishedBlogs = Blog::where('status', 'Published')->count();
        $draftBlogs = Blog::where('status', 'Draft')->count();
        $recentBlogs = Blog::orderBy('created_at', 'desc')->limit(5)->get();
        
        // =============================================
        // VISITORS STATISTICS
        // =============================================
        $totalVisitors = Visitor::distinct('ip_address')->count('ip_address');
        
        $todayVisitors = Visitor::whereDate('visited_at', today())->distinct('ip_address')->count('ip_address');
        
        $weeklyVisitors = Visitor::whereBetween('visited_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->distinct('ip_address')
            ->count('ip_address');
        
        $monthlyVisitors = Visitor::whereMonth('visited_at', now()->month)
            ->distinct('ip_address')
            ->count('ip_address');
        
        $lastMonthVisitors = Visitor::whereMonth('visited_at', now()->subMonth()->month)
            ->distinct('ip_address')
            ->count('ip_address');
        
        $visitorsGrowth = 0;
        if ($lastMonthVisitors > 0) {
            $visitorsGrowth = round((($monthlyVisitors - $lastMonthVisitors) / $lastMonthVisitors) * 100, 1);
        }
        $growthSymbol = $visitorsGrowth >= 0 ? '+' : '';
        
        // Get daily visitors for chart (last 7 days)
        $dailyVisitors = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dailyVisitors[] = [
                'date' => $date->format('D'),
                'count' => Visitor::whereDate('visited_at', $date)->distinct('ip_address')->count('ip_address')
            ];
        }
        
        return view('admin.pages.dashboard', compact(
            'totalProjects',
            'completedProjects',
            'inProgressProjects',
            'planningProjects',
            'recentProjects',
            'totalMessages',
            'newMessages',
            'readMessages',
            'repliedMessages',
            'recentMessages',
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'superAdmins',
            'admins',
            'staff',
            'totalReceipts',
            'totalRevenue',
            'recentReceipts',
            'totalBlogs',
            'publishedBlogs',
            'draftBlogs',
            'recentBlogs',
            'totalVisitors',
            'todayVisitors',
            'weeklyVisitors',
            'monthlyVisitors',
            'visitorsGrowth',
            'growthSymbol',
            'dailyVisitors'
        ));
    }
}