<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CatalogRequest;
use App\Models\Group;
use App\Models\Product;
use App\Services\Interfaces\CatalogServiceInterface;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(
        private readonly CatalogServiceInterface $catalogService
    ) {}

    public function index(CatalogRequest $request, ?int $id = null): View
    {
        $params = $request->getValidatedData();

        $products = $this->catalogService->getProducts(
            $id,
            $params['sort'],
            $params['dir'],
            $params['per_page']
        );

        $categories = $this->catalogService->getCategoryTree();

        $currentGroup = $id ? Group::find($id) : null;
        $breadcrumbs = $id ? $this->catalogService->getBreadcrumbs($id) : collect();

        return view('catalog.index', [
            'products' => $products,
            'categories' => $categories,
            'currentGroup' => $currentGroup,
            'breadcrumbs' => $breadcrumbs,
            'sort' => $params['sort'],
            'direction' => $params['dir'],
            'perPage' => $params['per_page']
        ]);
    }

    public function show(int $id): View
    {
        $product = Product::with('price')->findOrFail($id);
        $categories = $this->catalogService->getCategoryTree();
        $breadcrumbs = $this->catalogService->getBreadcrumbs($product->id_group);

        return view('catalog.show', [
            'product' => $product,
            'categories' => $categories,
            'breadcrumbs' => $breadcrumbs
        ]);
    }
}
