<?php

namespace App\Http\Controllers;

use App\Models\LinkClick;
use App\Models\ShortLink;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalLinks  = $user->shortLinks()->count();
        $activeLinks = $user->shortLinks()->where('is_active', true)->count();
        $totalClicks = LinkClick::whereHas('shortLink', fn ($q) => $q->where('user_id', $user->id))->count();
        $recentLinks = $user->shortLinks()->withCount('clicks')->latest()->take(5)->get();

        $clicksData = collect(range(6, 0))->map(function ($day) use ($user) {
            $date = now()->subDays($day);

            return [
                'date'  => $date->format('d/m'),
                'count' => LinkClick::whereHas('shortLink', fn ($q) => $q->where('user_id', $user->id))
                    ->whereDate('created_at', $date)
                    ->count(),
            ];
        });

        return view('dashboard', compact(
            'totalLinks',
            'activeLinks',
            'totalClicks',
            'recentLinks',
            'clicksData'
        ));
    }
}
