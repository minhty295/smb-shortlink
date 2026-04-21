<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LinkClick;
use App\Models\ShortLink;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers  = User::count();
        $totalLinks  = ShortLink::count();
        $totalClicks = LinkClick::count();
        $activeLinks = ShortLink::where('is_active', true)->count();

        $recentLinks = ShortLink::with('user')
            ->withCount('clicks')
            ->latest()
            ->take(8)
            ->get();

        $clicksData = collect(range(6, 0))->map(function ($day) {
            $date = now()->subDays($day);

            return [
                'date'  => $date->format('d/m'),
                'count' => LinkClick::whereDate('created_at', $date)->count(),
            ];
        });

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalLinks',
            'totalClicks',
            'activeLinks',
            'recentLinks',
            'clicksData'
        ));
    }
}
