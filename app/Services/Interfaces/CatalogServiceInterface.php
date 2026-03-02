<?php
declare(strict_types=1);

namespace App\Services\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CatalogServiceInterface
{
    public function getProducts(?int $categoryId = null, string $sortBy = 'name', string $sortDir = 'asc', int $perPage = 12): LengthAwarePaginator;

    public function getBreadcrumbs(int $categoryId): Collection;

    public function getCategoryTree(): Collection;
}
