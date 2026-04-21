<?php

namespace App\Http\Controllers;

use App\Models\ShortLink;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ShortLinkController extends Controller
{
    public function index()
    {
        $links = auth()->user()
            ->shortLinks()
            ->withCount('clicks')
            ->latest()
            ->paginate(10);

        return view('links.index', compact('links'));
    }

    public function create()
    {
        return view('links.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'nullable|string|max:255',
            'original_url' => 'required|url|max:2048',
            'expires_at'   => 'nullable|date|after:now',
        ], [
            'original_url.required' => 'Vui lòng nhập URL gốc.',
            'original_url.url'      => 'URL không hợp lệ.',
            'expires_at.after'      => 'Ngày hết hạn phải sau thời điểm hiện tại.',
        ]);

        $link = auth()->user()->shortLinks()->create([
            'title'        => $validated['title'] ?? null,
            'original_url' => $validated['original_url'],
            'short_code'   => ShortLink::generateUniqueCode(),
            'expires_at'   => $validated['expires_at'] ?? null,
        ]);

        return redirect()->route('links.show', $link)
            ->with('success', 'Tạo link rút gọn thành công!');
    }

    public function show(ShortLink $link)
    {
        if ($link->user_id !== auth()->id()) {
            abort(403);
        }

        $link->loadCount('clicks');

        $clicksData = collect(range(6, 0))->map(function ($day) use ($link) {
            $date = now()->subDays($day);

            return [
                'date'  => $date->format('d/m'),
                'count' => $link->clicks()->whereDate('created_at', $date)->count(),
            ];
        });

        $recentClicks = $link->clicks()->latest()->take(10)->get();

        return view('links.show', compact('link', 'clicksData', 'recentClicks'));
    }

    public function edit(ShortLink $link)
    {
        if ($link->user_id !== auth()->id()) {
            abort(403);
        }

        return view('links.edit', compact('link'));
    }

    public function update(Request $request, ShortLink $link)
    {
        if ($link->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title'        => 'nullable|string|max:255',
            'original_url' => 'required|url|max:2048',
            'is_active'    => 'sometimes|boolean',
            'expires_at'   => 'nullable|date',
        ], [
            'original_url.required' => 'Vui lòng nhập URL gốc.',
            'original_url.url'      => 'URL không hợp lệ.',
        ]);

        $updateData = [
            'title'        => $validated['title'] ?? null,
            'original_url' => $validated['original_url'],
            'expires_at'   => $validated['expires_at'] ?? null,
        ];

        if (auth()->user()->canToggleLinks()) {
            $updateData['is_active'] = $request->boolean('is_active');
        }

        $link->update($updateData);

        return redirect()->route('links.show', $link)
            ->with('success', 'Cập nhật link thành công!');
    }

    public function toggle(ShortLink $link)
    {
        if ($link->user_id !== auth()->id()) {
            abort(403);
        }

        if (! auth()->user()->canToggleLinks()) {
            abort(403, 'Bạn không có quyền bật/tắt link.');
        }

        $link->update(['is_active' => ! $link->is_active]);

        return back()->with('success', $link->is_active ? 'Đã kích hoạt link.' : 'Đã vô hiệu hóa link.');
    }

    public function destroy(ShortLink $link)
    {
        if ($link->user_id !== auth()->id()) {
            abort(403);
        }

        if (! auth()->user()->canDeleteLinks()) {
            abort(403, 'Bạn không có quyền xóa link.');
        }

        $link->delete();

        return redirect()->route('links.index')
            ->with('success', 'Đã xóa link thành công!');
    }

    public function qr(ShortLink $link)
    {
        if ($link->user_id !== auth()->id() && ! auth()->user()->isAdmin()) {
            abort(403);
        }

        $qrCode = QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->generate($link->short_url);

        return response($qrCode)->header('Content-Type', 'image/svg+xml');
    }
}
