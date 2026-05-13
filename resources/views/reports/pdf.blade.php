<h2>Fruit Report</h2>

<table border="1" width="100%" cellpadding="5">

    <tr>
        <th>Fruit</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Status</th>
    </tr>

    @foreach($fruits as $fruit)
    <tr>
        <td>{{ $fruit->fruit_name }}</td>
        <td>{{ $fruit->category }}</td>
        <td>{{ $fruit->price_per_kg }}</td>
        <td>{{ $fruit->stock_quantity }}</td>
        <td>{{ $fruit->availability ? 'Available' : 'Out of Stock' }}</td>
    </tr>
    @endforeach

</table>