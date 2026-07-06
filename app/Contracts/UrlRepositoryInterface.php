<?php

namespace App\Contracts;

use App\Models\Url;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface UrlRepositoryInterface
{
    public function paginateForUser(User $user, int $perPage = 15): LengthAwarePaginator;

    public function create(array $attributes): Url;

    public function update(Url $url, array $attributes): Url;

    public function delete(Url $url): bool;

    public function findByShortCode(string $shortCode): ?Url;

    public function findByAlias(string $alias): ?Url;

    public function aliasExists(string $alias): bool;

    public function shortCodeExists(string $shortCode): bool;
}
