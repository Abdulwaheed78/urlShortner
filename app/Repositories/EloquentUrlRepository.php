<?php

namespace App\Repositories;

use App\Contracts\UrlRepositoryInterface;
use App\Models\Url;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentUrlRepository implements UrlRepositoryInterface
{
    public function paginateForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return Url::query()->where('user_id', $user->getKey())->latest()->paginate($perPage);
    }

    public function create(array $attributes): Url
    {
        return Url::create($attributes);
    }

    public function update(Url $url, array $attributes): Url
    {
        $url->fill($attributes);
        $url->save();

        return $url;
    }

    public function delete(Url $url): bool
    {
        return (bool) $url->delete();
    }

    public function findByShortCode(string $shortCode): ?Url
    {
        return Url::query()->where('short_code', $shortCode)->first();
    }

    public function findByAlias(string $alias): ?Url
    {
        return Url::query()->where('alias', $alias)->first();
    }

    public function aliasExists(string $alias): bool
    {
        return Url::query()->where('alias', $alias)->exists();
    }

    public function shortCodeExists(string $shortCode): bool
    {
        return Url::query()->where('short_code', $shortCode)->exists();
    }
}
