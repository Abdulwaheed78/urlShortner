<?php

namespace App\Http\Controllers;

use App\Jobs\StoreAnalyticsJob;
use App\Services\UrlShortenerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectController extends Controller
{
    public function __construct(private readonly UrlShortenerService $service)
    {
    }

    public function __invoke(Request $request, string $shortCode): RedirectResponse|Response
    {
        $url = $this->service->resolveShortCode($shortCode);

        if (! $url) {
            abort(404);
        }

        if (! $url->is_active || $url->is_archived) {
            abort(410);
        }

        if ($url->expires_at && $url->expires_at->isPast()) {
            abort(410);
        }

        StoreAnalyticsJob::dispatch($url, $request->headers->all(), $request->ip(), $request->userAgent(), $request->headers->get('referer'));

        return redirect()->away($url->original_url, 302);
    }
}
