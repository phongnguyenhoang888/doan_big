<h3>{{ $data['body'] }}</h3>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
        </tr>
    </thead>
    <tbody>
    @php
        $total = 0; // Khởi tạo biến tổng
    @endphp
    @foreach ($data['cart'] as $item)
        @php
            $images = json_decode($item['hinhanh'], true);
            $firstImage = $images[0] ?? 'default.jpg';
            $total += $item['price'] * $item['qty']; // Tính tổng
        @endphp
        <tr>
            <td>
                <img src="{{ asset('upload/my_product/' . $firstImage) }}" width="80">
            </td>
            <td>{{ $item['name'] }}</td>
            <td>{{ number_format($item['price']) }} đ</td>
            <td>{{ $item['qty'] }}</td>
            <td>{{ number_format($item['price'] * $item['qty']) }} đ</td>
        </tr>
    @endforeach
    <tr>
        <td colspan="4" style="text-align: right;">Tổng cộng:</td>
        <td>{{ number_format($total) }} đ</td>
    </tr>
</tbody>

</table>
