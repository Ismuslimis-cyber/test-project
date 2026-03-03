<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог товаров</title>
    <meta name="description" content="Каталог товаров с удобной фильтрацией, сортировкой и категориями.">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.4;
            margin: 20px;
        }
        ul {
            list-style-type: none;
            padding-left: 15px;
            margin: 5px 0;
        }
        .sidebar {
            float: left;
            width: 300px;
        }
        .content {
            margin-left: 320px;
        }
        .category-link {
            color: #006400;
            text-decoration: underline;
        }
        .category-link.active {
            font-weight: bold;
        }
        .breadcrumb {
            margin-bottom: 20px;
            font-size: 13px;
        }
        .breadcrumb a {
            color: #4b0082;
            text-decoration: underline;
        }
        .sort-links {
            margin-bottom: 20px;
        }
        .sort-links a {
            color: #0000cd;
            text-decoration: underline;
            margin: 0 5px;
        }
        .product-item {
            margin-bottom: 5px;
        }
        .product-item a {
            color: #0000cd;
            text-decoration: underline;
        }
        .pagination {
            margin-top: 30px;
        }
        .pagination a, .pagination span {
            margin-right: 8px;
            color: #0000cd;
            text-decoration: underline;
        }
        .pagination span {
            text-decoration: none;
            color: #000;
        }
        h1 {
            font-size: 24px;
            margin: 10px 0;
        }
        .price-text {
            font-weight: bold;
            font-size: 18px;
            margin-top: 15px;
        }
        .clear {
            clear: both;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="breadcrumb">
        <a href="{{ route('catalog.index') }}">Главная</a>
        @foreach($breadcrumbs as $crumb)
            &rarr; <a href="{{ route('catalog.category', $crumb->id) }}">{{ $crumb->name }}</a>
        @endforeach
    </div>

    <div class="sidebar">
            <div class="category-tree">
                @php
                    $renderCategory = function($category) use (&$renderCategory, $currentGroup) {
                        $active = $currentGroup && $currentGroup->id === $category->id ? 'active' : '';
                        echo '<li>';

                        $marker = $category->depth > 0 ? '◦ ' : '• ';
                        if ($category->depth > 1) $marker = '▪ ';

                        echo $marker . '<a href="' . route('catalog.category', $category->id) . '" class="category-link ' . $active . '">' . e($category->name) . ' (' . $category->all_products_count . ')</a>';

                        if ($category->children->count() > 0) {
                            echo '<ul>';
                            foreach ($category->children as $child) {
                                $renderCategory($child);
                            }
                            echo '</ul>';
                        }
                        echo '</li>';
                    };
                @endphp

                <ul style="padding-left: 0;">
                    @foreach($categories as $category)
                        @php $renderCategory($category); @endphp
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="content">
            <div class="sort-links">
                Сортировать:
                <a href="{{ request()->fullUrlWithQuery(['sort' => 'price', 'dir' => 'asc', 'page' => 1]) }}">По цене &uarr;</a> |
                <a href="{{ request()->fullUrlWithQuery(['sort' => 'price', 'dir' => 'desc', 'page' => 1]) }}">По цене &darr;</a> |
                <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'dir' => 'asc', 'page' => 1]) }}">По названию &uarr;</a> |
                <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'dir' => 'desc', 'page' => 1]) }}">По названию &darr;</a>

                <span style="margin-left: 20px;">Кол-во товаров на странице:</span>
                @foreach([6, 12, 18, 24] as $size)
                    <a href="{{ request()->fullUrlWithQuery(['per_page' => $size, 'page' => 1]) }}" style="{{ $perPage == $size ? 'font-weight: bold; color: black; text-decoration: none;' : '' }}">{{ $size }}</a>
                    @if(!$loop->last) | @endif
                @endforeach
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                @forelse($products as $product)
                    <div class="col">
                        <div style="border: 1px solid #eee; padding: 15px; height: 100%; display: flex; flex-direction: column;">
                            <div style="margin-bottom: 10px; flex-grow: 1;">
                                <a href="{{ route('catalog.product', $product->id) }}" style="color: #0000cd; text-decoration: underline; font-weight: bold;">
                                    {{ $product->name }}
                                </a>
                            </div>
                            <div style="font-size: 16px; font-weight: bold;">
                                {{ number_format((float)$product->price->price, 0, '.', ' ') }} руб.
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p>Товары не найдены</p>
                    </div>
                @endforelse
            </div>

            <div class="pagination" style="margin-top: 40px;">
                @if($products->hasPages())
                    Страница:
                    @foreach ($products->links()->elements as $element)
                        @if (is_string($element))
                            <span>{{ $element }}</span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $products->currentPage())
                                    <span style="font-weight: bold; color: #000;">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
        <div class="clear"></div>
</body>
</html>

