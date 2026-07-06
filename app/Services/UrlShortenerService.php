<?php

namespace App\Services;

use App\Contracts\UrlRepositoryInterface;
use App\Models\Url;
use App\Models\User;
use App\Support\Base62;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use InvalidArgumentException;

class UrlShortenerService
{
    public function __construct(private readonly UrlRepositoryInterface $urls)
    {
    }

    public function create(User $user, array $data): Url
    {
        $alias = $data['alias'] ?? $this->generateAlias();
        $shortCode = $this->generateUniqueShortCode();

        return $this->urls->create([
            'user_id' => $user->getKey(),
            'original_url' => $data['original_url'],
            'alias' => $alias,
            'short_code' => $shortCode,
            'title' => $data['title'] ?? null,
            'password' => isset($data['password']) ? bcrypt($data['password']) : null,
            'is_active' => true,
            'is_archived' => false,
            'expires_at' => $data['expires_at'] ?? null,
        ]);
    }

    public function update(Url $url, array $data): Url
    {
        if (array_key_exists('alias', $data) && $data['alias'] !== $url->alias) {
            $data['alias'] = $data['alias'];
        }

        if (array_key_exists('password', $data) && $data['password']) {
            $data['password'] = bcrypt($data['password']);
        }

        return $this->urls->update($url, $data);
    }

    public function archive(Url $url): Url
    {
        return $this->urls->update($url, ['is_archived' => true, 'is_active' => false]);
    }

    public function restore(Url $url): Url
    {
        return $this->urls->update($url, ['is_archived' => false, 'is_active' => true]);
    }

    public function expire(Url $url, ?Carbon $expiresAt = null): Url
    {
        return $this->urls->update($url, ['expires_at' => $expiresAt ?? now()]);
    }

    public function resolveShortCode(string $shortCode): ?Url
    {
        return $this->urls->findByShortCode($shortCode);
    }

    public function generateUniqueShortCode(int $length = 7): string
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $candidate = Base62::encode(random_int(10_000_000, PHP_INT_MAX), $length);
            if (! $this->urls->shortCodeExists($candidate)) {
                return $candidate;
            }
        }

        throw new InvalidArgumentException('Unable to generate a unique short code.');
    }

    public function generateAlias(int $length = 8): string
    {
        do {
            $alias = Str::lower(Str::random($length));
        } while ($this->urls->aliasExists($alias) || in_array($alias, config('shortener.reserved_words', []), true));

        return $alias;
    }
}
