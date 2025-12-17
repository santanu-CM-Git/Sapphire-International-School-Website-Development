<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Event;
use App\Models\User;
use App\Models\Story;
use App\Models\menu;
use App\Models\sub_menu;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get statistics with individual error handling
        try {
            $totalPages = Page::count();
            $activePages = Page::where('status', 'Active')->count();
            $inactivePages = Page::where('status', 'Inactive')->count();
        } catch (\Exception $e) {
            $totalPages = 0;
            $activePages = 0;
            $inactivePages = 0;
        }

        try {
            $totalEvents = Event::where('category', 'Event')->count();
            $activeEvents = Event::where('category', 'Event')->where('is_active', 1)->count();
            $upcomingEvents = Event::where('category', 'Event')
                ->where('is_active', 1)
                ->where('event_date', '>=', now()->toDateString())
                ->count();
        } catch (\Exception $e) {
            $totalEvents = 0;
            $activeEvents = 0;
            $upcomingEvents = 0;
        }

        try {
            $totalBlogs = Event::where('category', 'Blog')->count();
            $activeBlogs = Event::where('category', 'Blog')->where('is_active', 1)->count();
        } catch (\Exception $e) {
            $totalBlogs = 0;
            $activeBlogs = 0;
        }

        try {
            $totalStories = Story::count();
            $featuredStories = Story::where('featured', 1)->count();
        } catch (\Exception $e) {
            $totalStories = 0;
            $featuredStories = 0;
        }

        try {
            $totalUsers = User::count();
        } catch (\Exception $e) {
            $totalUsers = 0;
        }

        try {
            $totalMenus = menu::count();
            $totalSubMenus = sub_menu::count();
        } catch (\Exception $e) {
            $totalMenus = 0;
            $totalSubMenus = 0;
        }

        // Recent items - with individual error handling
        try {
            $recentEvents = Event::select('id', 'title', 'event_date', 'is_active', 'created_at')
                ->where('category', 'Event')
                ->orderBy('id', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $recentEvents = collect();
        }

        try {
            $recentBlogs = Event::select('id', 'title', 'is_active', 'created_at')
                ->where('category', 'Blog')
                ->orderBy('id', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $recentBlogs = collect();
        }

        try {
            $recentPages = Page::select('id', 'title', 'status', 'template_id')
                ->orderBy('id', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $recentPages = collect();
        }

        return view('admin.dashboard', compact(
            'user',
            'totalPages',
            'activePages',
            'inactivePages',
            'totalEvents',
            'activeEvents',
            'upcomingEvents',
            'totalBlogs',
            'activeBlogs',
            'totalStories',
            'featuredStories',
            'totalUsers',
            'totalMenus',
            'totalSubMenus',
            'recentEvents',
            'recentBlogs',
            'recentPages'
        ));
    }
}
