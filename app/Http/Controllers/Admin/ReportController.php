<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LinkClick;
use App\Models\ShortLink;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $days = (int) $request->get('days', 30);
        $days = in_array($days, [7, 30, 90]) ? $days : 30;

        $clicksData = collect(range($days - 1, 0))->map(function ($day) {
            $date = now()->subDays($day);

            return [
                'date'  => $date->format('d/m'),
                'count' => LinkClick::whereDate('created_at', $date)->count(),
            ];
        });

        $linksData = collect(range($days - 1, 0))->map(function ($day) {
            $date = now()->subDays($day);

            return [
                'date'  => $date->format('d/m'),
                'count' => ShortLink::whereDate('created_at', $date)->count(),
            ];
        });

        $topLinks = ShortLink::withCount('clicks')
            ->with('user')
            ->orderByDesc('clicks_count')
            ->take(10)
            ->get();

        $topUsers = User::withCount('shortLinks')
            ->with('role')
            ->orderByDesc('short_links_count')
            ->take(10)
            ->get()
            ->map(function ($user) {
                $user->total_clicks = LinkClick::whereHas(
                    'shortLink',
                    fn ($q) => $q->where('user_id', $user->id)
                )->count();

                return $user;
            })
            ->sortByDesc('total_clicks')
            ->values();

        $summary = [
            'total_users'   => User::count(),
            'total_links'   => ShortLink::count(),
            'total_clicks'  => LinkClick::count(),
            'active_links'  => ShortLink::where('is_active', true)->count(),
            'clicks_today'  => LinkClick::whereDate('created_at', today())->count(),
            'links_today'   => ShortLink::whereDate('created_at', today())->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
        ];

        return view('admin.reports.index', compact(
            'clicksData',
            'linksData',
            'topLinks',
            'topUsers',
            'summary',
            'days'
        ));
    }
}
