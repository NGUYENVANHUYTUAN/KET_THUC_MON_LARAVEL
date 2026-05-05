@extends('banhang.layout.master')

@section('content')

<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1><i class="fa fa-heart me-2" style="color:#ef4444"></i>Sản phẩm yêu thích</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('banhang.index') }}">Trang chủ</a></li>
                <li class="breadcrumb-item active">Sản phẩm yêu thích</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    @if(Session::has('success'))
        <div class="alert alert-success mb-4">
            <i class="fa fa-check-circle me-1"></i> {{ Session::get('success') }}
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-12">
            <div class="modern-table table-responsive">
                <table class="table modern-table mb-0">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($products) > 0)
                            @foreach($products as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="/source/image/product/{{ $product->image }}" alt=""
                                             style="width:80px;height:80px;object-fit:cover;border-radius:var(--radius-sm);">
                                        <div>
                                            <div style="font-weight:600;font-size:1rem;">{{ $product->name }}</div>
                                            <div class="text-muted small mt-1">Giao hàng nhanh toàn quốc</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        @if($product->promotion_price != 0)
                                            <span class="price-original" style="font-size: 0.85rem;">{{ number_format($product->unit_price) }}đ</span>
                                            <span class="price-sale" style="font-size: 1.1rem;">{{ number_format($product->promotion_price) }}đ</span>
                                        @else
                                            <span class="price-sale" style="font-size: 1.1rem;">{{ number_format($product->unit_price) }}đ</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <a href="{{ route('banhang.addtocart', $product->id) }}" class="btn-primary-custom" style="padding: .4rem .9rem; font-size: .82rem;">
                                            <i class="fa fa-shopping-cart"></i> Thêm vào giỏ
                                        </a>
                                        <a href="{{ route('banhang.del-wishlist', $product->id) }}" class="btn btn-outline-danger rounded-pill" style="padding: .4rem .9rem; font-size: .82rem; border-width: 1.5px; font-weight: 600;">
                                            <i class="fa fa-trash-alt"></i> Xóa
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <i class="fa-regular fa-heart d-block mb-3 text-muted" style="font-size: 3rem;"></i>
                                    <p class="mb-4" style="color:var(--gray-600); font-size: 1.1rem;">Bạn chưa lưu sản phẩm nào vào danh sách yêu thích.</p>
                                    <a href="{{ route('banhang.index') }}" class="btn-primary-custom">
                                        Khám phá sản phẩm ngay
                                    </a>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
