<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>
    <meta name="description" content="Подробная информация о товаре {{ $product->name }}. Купить по выгодной цене.">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.4;
            margin: 20px;
        }
        .breadcrumb {
            margin-bottom: 20px;
            font-size: 13px;
        }
        .breadcrumb a {
            color: #4b0082;
            text-decoration: underline;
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
    </style>
</head>
<body>

    <div class="breadcrumb">
        <a href="{{ route('catalog.index') }}">Главная</a>
        @foreach($breadcrumbs as $crumb)
            &rarr; <a href="{{ route('catalog.category', $crumb->id) }}">{{ $crumb->name }}</a>
        @endforeach
    </div>

    <h1>{{ $product->name }}</h1>
    
    <div class="price-text">
        Цена: {{ number_format((float)$product->price->price, 0, '.', ' ') }} руб.
    </div>

</body>
</html>
