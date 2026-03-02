<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Group;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

use App\Services\Interfaces\CatalogServiceInterface;

class CatalogService implements CatalogServiceInterface
{
    /**
     * Получить товары для категории (и все подкатегории)
     *
     * @param int|null $categoryId ID категории (null для всех товаров)
     * @param string $sortBy Поле для сортировки (name или price)
     * @param string $sortDir Направление сортировки (asc или desc)
     * @param int $perPage Количество товаров на страницу
     * @return LengthAwarePaginator
     */
    public function getProducts(?int $categoryId = null, string $sortBy = 'name', string $sortDir = 'asc', int $perPage = 12): LengthAwarePaginator
    {
        $query = Product::query()
            ->with('price');

        if ($categoryId) {
            $group = Group::find($categoryId);
            if ($group) {
                $categoryIds = $group->descendantsAndSelf()->pluck('id');
                $query->whereIn('id_group', $categoryIds);
            }
        }

        if ($sortBy === 'price') {
            $query->join('prices', 'products.id', '=', 'prices.id_product')
                ->select('products.*')
                ->orderBy('prices.price', $sortDir);
        } else {
            $query->orderBy('name', $sortDir);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function getBreadcrumbs(int $categoryId): Collection
    {
        $group = Group::find($categoryId);
        if (!$group) {
            return collect();
        }

        return $group->ancestorsAndSelf()->get()->reverse();
    }

    public function getCategoryTree(): Collection
    {
        return Group::withCount('allProducts')->get()->toTree();
    }
}
