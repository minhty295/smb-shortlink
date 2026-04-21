<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShortLink;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    public function index(Request $request)
    {
        $links = ShortLink::with('user')
            ->withCount('clicks')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('short_code', 'like', "%{$search}%")
                        ->orWhere('original_url', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('is_active', $request->status === 'active');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.links.index', compact('links'));
    }

    public function show(ShortLink $link)
    {
        $link->loadCount('clicks');
        $recentClicks = $link->clicks()->latest()->take(20)->get();

        $clicksData = collect(range(6, 0))->map(function ($day) use ($link) {
            $date = now()->subDays($day);

            return [
                'date'  => $date->format('d/m'),
                'count' => $link->clicks()->whereDate('created_at', $date)->count(),
            ];
        });

        return view('admin.links.show', compact('link', 'recentClicks', 'clicksData'));
    }

    public function toggle(ShortLink $link)
    {
        $link->update(['is_active' => ! $link->is_active]);

        $status = $link->is_active ? 'kích hoạt' : 'vô hiệu hóa';

        return back()->with('success', "Đã {$status} link thành công.");
    }

    public function destroy(ShortLink $link)
    {
        $link->delete();

        return redirect()->route('admin.links.index')
            ->with('success', 'Đã xóa link thành công.');
    }
}
