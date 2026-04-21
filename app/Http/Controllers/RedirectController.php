<?php

namespace App\Http\Controllers;

use App\Models\LinkClick;
use App\Models\ShortLink;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function redirect(Request $request, string $code)
    {
        $link = ShortLink::where('short_code', $code)->first();

        if (! $link || ! $link->isAccessible()) {
            abort(404);
        }

        LinkClick::create([
            'short_link_id' => $link->id,
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
            'referer'       => $request->header('referer'),
        ]);

        return redirect()->away($link->original_url);
    }
}
