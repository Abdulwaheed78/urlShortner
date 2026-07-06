<?php

namespace App\Jobs;

use App\Models\Url;
use App\Models\UrlVisit;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class StoreAnalyticsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 30;

    public function __construct(
        public readonly Url $url,
        public readonly array $headers,
        public readonly ?string $ip,
        public readonly ?string $userAgent,
        public readonly ?string $referrer,
    ) {
    }

    public function handle(): void
    {
        UrlVisit::create([
            'url_id' => $this->url->getKey(),
            'visited_at' => now(),
            'browser' => null,
            'operating_system' => null,
            'country' => null,
            'city' => null,
            'referrer' => $this->referrer,
            'user_agent' => $this->userAgent,
            'device_type' => null,
        ]);

        $this->url->increment('click_count');
        $this->url->forceFill(['last_accessed_at' => now()])->save();
    }
}
