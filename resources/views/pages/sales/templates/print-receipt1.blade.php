<!DOCTYPE html>
<html>

<head>
    <title>Nota Penjualan</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
    }

    .header {
        text-align: center;
        font-weight: bold;
    }

    .items {
        margin-top: 10px;
    }

    .items table {
        width: 100%;
        border-collapse: collapse;
    }

    .items th,
    .items td {
        border-bottom: 1px solid #000;
        padding: 4px;
    }

    .total {
        text-align: right;
        font-weight: bold;
        margin-top: 10px;
    }
    </style>
</head>

<body>
    <div class="header">
        {{ $websiteSetting->website_name ?? 'Toko Saya' }}<br>
        Nota Penjualan
    </div>

    <div class="items">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price) }}</td>
                    <td>{{ number_format($item->total) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="total">
        Total: {{ number_format($sale->total) }}
    </div>
</body>

</html>