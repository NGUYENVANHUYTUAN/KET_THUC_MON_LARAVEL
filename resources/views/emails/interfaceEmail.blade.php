<!DOCTYPE html>
<html>
<head>
    <title>{{ $sentData['subject'] ?? 'Thông báo' }}</title>
</head>
<body>
    <h1>{{ $sentData['title'] ?? '' }}</h1>
    <p>{{ $sentData['body'] ?? '' }}</p>
    
    @if(isset($sentData['order']))
        <h3>Chi tiết đơn hàng #{{ $sentData['order']->id }}</h3>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sentData['order']->bill_detail as $detail)
                <tr>
                    <td>{{ $detail->product->name }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>{{ number_format($detail->unit_price) }} VNĐ</td>
                    <td>{{ number_format($detail->quantity * $detail->unit_price) }} VNĐ</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Tổng cộng</th>
                    <th>{{ number_format($sentData['order']->total) }} VNĐ</th>
                </tr>
            </tfoot>
        </table>
    @endif

    <p>Cảm ơn bạn đã sử dụng dịch vụ của chúng tôi!</p>
</body>
</html>
