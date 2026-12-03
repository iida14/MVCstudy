<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品新規登録</title>
</head>
<body>
    <h1>商品新規登録</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div>
            <label>商品名</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label>価格</label>
            <input type="number" name="price" value="{{ old('price') }}" min="0" required>
        </div>
        <div>
            <label>在庫数</label>
            <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required>
        </div>
        <button type="submit">登録する</button>
    </form>

    <p><a href="{{ route('products.index') }}">商品一覧へ戻る</a></p>
</body>
</html>