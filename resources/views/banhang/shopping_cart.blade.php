@extends('banhang.layout.master')

@section('content')

<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1><i class="fa fa-shopping-cart me-2" style="color:var(--primary)"></i>Giỏ hàng</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('banhang.index') }}">Trang chủ</a></li>
                <li class="breadcrumb-item active">Giỏ hàng</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="modern-table table-responsive">
                <table class="table modern-table mb-0">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Trạng thái</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(Session::has('cart') && !empty($productCarts))
                            @foreach($productCarts as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="/source/image/product/{{ $product['item']['image'] }}" alt=""
                                             style="width:60px;height:60px;object-fit:cover;border-radius:var(--radius-sm);">
                                        <div>
                                            <div style="font-weight:600;font-size:.9rem;">{{ $product['item']['name'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="price-sale">{{ number_format($product['item']['promotion_price'] == 0 ? $product['item']['unit_price'] : $product['item']['promotion_price']) }}đ</span></td>
                                <td><span style="background:#ecfdf5;color:#065f46;border-radius:50px;padding:.2rem .7rem;font-size:.78rem;font-weight:600;">Còn hàng</span></td>
                                <td>
                                    <form action="{{ route('banhang.updatecart', $product['item']['id']) }}" method="GET" style="margin:0;">
                                        <input type="number" name="qty" value="{{ $product['qty'] }}" min="1" class="form-control form-control-sm text-center" style="width:70px; font-weight:600;" onchange="this.form.submit()">
                                    </form>
                                </td>
                                <td><span class="price-sale">{{ number_format($product['price']) }}đ</span></td>
                                <td>
                                    <a href="{{ route('banhang.xoagiohang', $product['item']['id']) }}" style="color:#ef4444;font-size:1rem;transition:transform .15s;display:inline-block;" title="Xóa">
                                        <i class="fa fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="text-center py-4" style="color:var(--gray-600);">Giỏ hàng của bạn đang trống</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-3">
                <div class="d-flex gap-2 flex-grow-1">
                    <input type="text" class="form-control" placeholder="Mã giảm giá..." style="max-width:200px;">
                    <button class="btn-outline-custom">Áp dụng</button>
                </div>
                <button class="btn-outline-custom">
                    <i class="fa fa-sync-alt me-1"></i> Cập nhật giỏ
                </button>
            </div>
        </div>

        <div class="col-lg-4">
            <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.5rem;">
                <h5 class="fw-bold mb-3" style="color:var(--gray-800);">Tóm tắt đơn hàng</h5>
                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--gray-100);font-size:.9rem;">
                    <span style="color:var(--gray-600);">Tạm tính</span>
                    <span class="fw-600">{{ Session::has('cart') ? number_format($totalPrice) : 0 }}đ</span>
                </div>
                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--gray-100);font-size:.9rem;">
                    <span style="color:var(--gray-600);">Phí vận chuyển</span>
                    <span style="color:#10b981;font-weight:600;">Miễn phí</span>
                </div>
                <div class="d-flex justify-content-between py-3">
                    <span class="fw-bold">Tổng cộng</span>
                    <span class="price-sale" style="font-size:1.2rem;">{{ Session::has('cart') ? number_format($totalPrice) : 0 }}đ</span>
                </div>
                <a href="{{ route('banhang.getdathang') }}" class="btn-primary-custom w-100 justify-content-center" style="font-size:.95rem;padding:.7rem;">
                    Tiến hành đặt hàng <i class="fa fa-arrow-right ms-1"></i>
                </a>
                <a href="{{ route('banhang.index') }}" class="btn-outline-custom w-100 justify-content-center mt-2" style="font-size:.88rem;padding:.55rem;">
                    <i class="fa fa-arrow-left me-1"></i> Tiếp tục mua sắm
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
