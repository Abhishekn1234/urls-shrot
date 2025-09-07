<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Url;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UrlController extends Controller
{
    public function shorten(Request $request)
    {
        $request->validate([
            'url' => 'required|url'
        ]);

        $longUrl = $request->input('url');
        $url = Url::where('long_url', $longUrl)->first();

        if (!$url) {
            $code = Str::random(6);
            $expires_at = Carbon::now()->addDays(30);

            $url = Url::create([
                'long_url' => $longUrl,
                'code' => $code,
                'short_url' => url('/u/' . $code),
                'expires_at' => $expires_at,
            ]);
        }

        $shortUrl = url('/u/' . $url->code);

        if ($request->expectsJson()) {
            return response()->json([
                'code' => $url->code,
                'short_url' => $shortUrl,
                'long_url' => $longUrl,
                'expires_at' => $url->expires_at,
            ]);
        }

        return back()->with('shortUrl', $shortUrl);
    }

    public function redirect($code)
    {
        $url = Url::where('code', $code)->first();

        if (!$url) {
            return response()->json(['error' => 'Not found'], 404);
        }

        if ($url->expires_at && $url->expires_at->isPast()) {
            return response()->json(['error' => 'Link expired'], 410);
        }

        return redirect()->away($url->long_url, 302);
    }
}
