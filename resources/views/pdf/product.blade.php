<!DOCTYPE html>
<html>
<head>
    <title>Product PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; }
    </style>
</head>
<body>

<h2>{{ $product->name }}</h2>
<p>{{ $product->description }}</p>

<table>
    <thead>
        <tr>
            <th>Brand</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody>
        @foreach($product->brands as $brand)
            <tr>
                <td>{{ $brand->brand_name }}</td>
                <td>{{ $brand->price }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<h3>Total Price: {{ $totalPrice }}</h3>

</body>
</html>
