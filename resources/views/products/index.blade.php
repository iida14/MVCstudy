<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品一覧</title>
</head>
<body>
    <h1>商品一覧</h1>
    <p><a href="{{ route('products.create') }}">商品を新規登録する</a></p>
    <ul>
        @foreach ($products as $product)
            <li>{{ $product->name }} - {{ $product->price }}円（在庫: {{ $product->stock }}）</li>
        @endforeach
    </ul>
</body>
</html>