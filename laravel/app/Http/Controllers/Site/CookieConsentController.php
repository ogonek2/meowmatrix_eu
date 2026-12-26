<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class CookieConsentController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'choice' => ['required', 'in:accepted,rejected'],
        ]);

        $days = (int) config('meowmatrix.cookie.lifetime_days', 180);
        $name = (string) config('meowmatrix.cookie.name', 'mm_cookie_consent');

        Cookie::queue(cookie(
            $name,
            $data['choice'],
            $days * 24 * 60,
            '/',
            null,
            app()->environment('production'),
            false,
            false,
            'Lax'
        ));

        return response()->json(['ok' => true, 'choice' => $data['choice']]);
    }
}
