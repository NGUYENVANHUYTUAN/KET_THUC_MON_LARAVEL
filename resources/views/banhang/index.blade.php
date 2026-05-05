@extends('banhang.layout.master')

@section('content')

{{-- Hero / Slider --}}
<section class="hero-section position-relative overflow-hidden" style="background:linear-gradient(135deg,#1f2937 0%,#374151 60%,#ff6600 100%);min-height:480px;display:flex;align-items:center;">
    @if(isset($slides) && count($slides))
    <div id="heroCarousel" class="carousel slide position-absolute w-100 h-100 top-0 start-0" data-bs-ride="carousel">
        <div class="carousel-inner h-100">
            @foreach($slides as $i => $slide)
            <div class="carousel-item h-100 {{ $i==0?'active':'' }}">
                <img src="/source/image/slide/{{ $slide->image }}" class="d-block w-100 h-100" style="object-fit:cover;opacity:.35;" alt="">
            </div>
            @endforeach
        </div>
    </div>
    @endif
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-in-up">
                <span style="background:var(--primary);color:#fff;border-radius:50px;padding:.25rem .9rem;font-size:.8rem;font-weight:600;letter-spacing:.5px;">🔥 Ưu đãi hôm nay</span>
                <h1 class="mt-3 mb-3 fw-bold text-white" style="font-size:clamp(2rem,5vw,3rem);line-height:1.2;">
                    Mua sắm thông minh<br><span style="color:var(--primary);">Sống tốt hơn</span>
                </h1>
                <p class="text-white-50 mb-4" style="font-size:1.05rem;">Hàng ngàn sản phẩm chất lượng, giao hàng nhanh toàn quốc.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#new-products" class="btn-primary-custom" style="font-size:1rem;padding:.7rem 1.8rem;">
                        Mua ngay <i class="fa fa-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('banhang.about') }}" class="btn-outline-custom" style="color:#fff;border-color:rgba(255,255,255,.4);font-size:1rem;padding:.7rem 1.8rem;">
                        Tìm hiểu thêm
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Feature strips --}}
<section style="background:var(--primary);padding:.9rem 0;">
    <div class="container">
        <div class="row text-white text-center g-2">
            <div class="col-6 col-md-3"><i class="fa fa-truck me-2"></i><span style="font-size:.88rem;font-weight:500;">Miễn phí vận chuyển</span></div>
            <div class="col-6 col-md-3"><i class="fa fa-undo me-2"></i><span style="font-size:.88rem;font-weight:500;">Đổi trả 30 ngày</span></div>
            <div class="col-6 col-md-3"><i class="fa fa-shield-alt me-2"></i><span style="font-size:.88rem;font-weight:500;">Bảo hành chính hãng</span></div>
            <div class="col-6 col-md-3"><i class="fa fa-headset me-2"></i><span style="font-size:.88rem;font-weight:500;">Hỗ trợ 24/7</span></div>
        </div>
    </div>
</section>

{{-- New Products / Search Results --}}
<section id="new-products" class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title mb-1">
                    @if(isset($search) && $search != '')
                        Kết quả tìm kiếm cho: "{{ $search }}"
                    @else
                        Sản phẩm mới
                    @endif
                </h2>
                <p class="section-subtitle">{{ count($new_products) }} sản phẩm</p>
            </div>
        </div>
        <div class="row g-3">
            @foreach($new_products as $p)
            <div class="col-6 col-md-4 col-lg-3 fade-in-up">
                <div class="product-card">
                    <div class="card-img-wrap">
                        <a href="{{ route('banhang.chitiet', $p->id) }}">
                            <img src="/source/image/product/{{ $p->image }}" alt="{{ $p->name }}">
                        </a>
                        @if($p->promotion_price != 0)
                        <span class="sale-badge">SALE</span>
                        @endif
                        {{-- Wishlist Button --}}
                        <a href="{{ route('banhang.add-wishlist', $p->id) }}" class="position-absolute top-0 end-0 m-2 bg-white text-danger rounded-full w-8 h-8 flex items-center justify-center shadow-sm hover:bg-danger hover:text-white transition-all border-none" style="z-index:10; display:flex; align-items:center; justify-content:center; text-decoration:none;">
                            <i class="fa-regular fa-heart"></i>
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="card-title">{{ $p->name }}</div>
                        <div class="mb-2">
                            @if($p->promotion_price != 0)
                            <span class="price-original">{{ number_format($p->unit_price) }}đ</span>
                            <span class="price-sale">{{ number_format($p->promotion_price) }}đ</span>
                            @else
                            <span class="price-sale">{{ number_format($p->unit_price) }}đ</span>
                            @endif
                        </div>
                        <div class="card-footer-actions">
                            <a href="{{ route('banhang.addtocart', $p->id) }}" class="btn-cart-icon" title="Thêm vào giỏ">
                                <i class="fa fa-shopping-cart"></i>
                            </a>
                            <a href="{{ route('banhang.chitiet', $p->id) }}" class="btn-primary-custom flex-fill justify-content-center" style="font-size:.82rem;padding:.45rem .8rem;">
                                Chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $new_products->links('pagination::bootstrap-4') }}
        </div>
    </div>
</section>

@if(!isset($search) || $search == '')
{{-- Divider banner --}}
<section style="background:var(--primary-light);padding:2.5rem 0;border-top:1px solid var(--gray-200);border-bottom:1px solid var(--gray-200);">
    <div class="container text-center">
        <h3 class="fw-bold mb-2" style="color:var(--gray-800);">🎉 Khuyến mãi đặc biệt – Giảm đến <span style="color:var(--primary);">50%</span></h3>
        <p class="text-muted mb-3">Chỉ áp dụng trong hôm nay. Đừng bỏ lỡ!</p>
        <a href="#top-products" class="btn-primary-custom" style="font-size:.95rem;">Xem ngay <i class="fa fa-fire ms-1"></i></a>
    </div>
</section>

{{-- Promotion Products --}}
<section id="promotion-products" class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title mb-1">Sản phẩm khuyến mãi</h2>
                <p class="section-subtitle">Ưu đãi cực sốc không thể bỏ lỡ</p>
            </div>
        </div>
        <div class="row g-3">
            @foreach($promotion_products as $p)
            <div class="col-6 col-md-4 col-lg-3 fade-in-up">
                <div class="product-card">
                    <div class="card-img-wrap">
                        <a href="{{ route('banhang.chitiet', $p->id) }}">
                            <img src="/source/image/product/{{ $p->image }}" alt="{{ $p->name }}">
                        </a>
                        <span class="sale-badge">SALE</span>
                        <a href="{{ route('banhang.add-wishlist', $p->id) }}" class="position-absolute top-0 end-0 m-2 bg-white text-danger rounded-full w-8 h-8 flex items-center justify-center shadow-sm hover:bg-danger hover:text-white transition-all border-none" style="z-index:10; display:flex; align-items:center; justify-content:center; text-decoration:none;">
                            <i class="fa-regular fa-heart"></i>
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="card-title">{{ $p->name }}</div>
                        <div class="mb-2">
                            <span class="price-original">{{ number_format($p->unit_price) }}đ</span>
                            <span class="price-sale">{{ number_format($p->promotion_price) }}đ</span>
                        </div>
                        <div class="card-footer-actions">
                            <a href="{{ route('banhang.addtocart', $p->id) }}" class="btn-cart-icon">
                                <i class="fa fa-shopping-cart"></i>
                            </a>
                            <a href="{{ route('banhang.chitiet', $p->id) }}" class="btn-primary-custom flex-fill justify-content-center" style="font-size:.82rem;padding:.45rem .8rem;">
                                Chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Top Products / Proposed --}}
<section id="top-products" class="py-5" style="background:var(--gray-50);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title mb-1">Sản phẩm đề nghị</h2>
                <p class="section-subtitle">{{ count($top_products) }} sản phẩm hấp dẫn</p>
            </div>
        </div>
        <div class="row g-3">
            @foreach($top_products as $p)
            <div class="col-6 col-md-4 col-lg-3 fade-in-up">
                <div class="product-card">
                    <div class="card-img-wrap">
                        <a href="{{ route('banhang.chitiet', $p->id) }}">
                            <img src="/source/image/product/{{ $p->image }}" alt="{{ $p->name }}">
                        </a>
                        @if($p->promotion_price != 0)
                        <span class="sale-badge">SALE</span>
                        @endif
                        {{-- Wishlist Button --}}
                        <a href="{{ route('banhang.add-wishlist', $p->id) }}" class="position-absolute top-0 end-0 m-2 bg-white text-danger rounded-full w-8 h-8 flex items-center justify-center shadow-sm hover:bg-danger hover:text-white transition-all border-none" style="z-index:10; display:flex; align-items:center; justify-content:center; text-decoration:none;">
                            <i class="fa-regular fa-heart"></i>
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="card-title">{{ $p->name }}</div>
                        <div class="mb-2">
                            @if($p->promotion_price != 0)
                            <span class="price-original">{{ number_format($p->unit_price) }}đ</span>
                            <span class="price-sale">{{ number_format($p->promotion_price) }}đ</span>
                            @else
                            <span class="price-sale">{{ number_format($p->unit_price) }}đ</span>
                            @endif
                        </div>
                        <div class="card-footer-actions">
                            <a href="{{ route('banhang.addtocart', $p->id) }}" class="btn-cart-icon" title="Thêm vào giỏ">
                                <i class="fa fa-shopping-cart"></i>
                            </a>
                            <a href="{{ route('banhang.chitiet', $p->id) }}" class="btn-primary-custom flex-fill justify-content-center" style="font-size:.82rem;padding:.45rem .8rem;">
                                Chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- All Products --}}
<section id="all-products" class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title mb-1">Tất cả sản phẩm</h2>
                <p class="section-subtitle">Khám phá toàn bộ danh mục của chúng tôi</p>
            </div>
        </div>
        <div class="row g-3">
            @foreach($all_products as $p)
            <div class="col-6 col-md-4 col-lg-3 fade-in-up">
                <div class="product-card">
                    <div class="card-img-wrap">
                        <a href="{{ route('banhang.chitiet', $p->id) }}">
                            <img src="/source/image/product/{{ $p->image }}" alt="{{ $p->name }}">
                        </a>
                        @if($p->promotion_price != 0)
                        <span class="sale-badge">SALE</span>
                        @endif
                        {{-- Wishlist Button --}}
                        <a href="{{ route('banhang.add-wishlist', $p->id) }}" class="position-absolute top-0 end-0 m-2 bg-white text-danger rounded-full w-8 h-8 flex items-center justify-center shadow-sm hover:bg-danger hover:text-white transition-all border-none" style="z-index:10; display:flex; align-items:center; justify-content:center; text-decoration:none;">
                            <i class="fa-regular fa-heart"></i>
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="card-title">{{ $p->name }}</div>
                        <div class="mb-2">
                            @if($p->promotion_price != 0)
                            <span class="price-original">{{ number_format($p->unit_price) }}đ</span>
                            <span class="price-sale">{{ number_format($p->promotion_price) }}đ</span>
                            @else
                            <span class="price-sale">{{ number_format($p->unit_price) }}đ</span>
                            @endif
                        </div>
                        <div class="card-footer-actions">
                            <a href="{{ route('banhang.addtocart', $p->id) }}" class="btn-cart-icon" title="Thêm vào giỏ">
                                <i class="fa fa-shopping-cart"></i>
                            </a>
                            <a href="{{ route('banhang.chitiet', $p->id) }}" class="btn-primary-custom flex-fill justify-content-center" style="font-size:.82rem;padding:.45rem .8rem;">
                                Chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $all_products->links('pagination::bootstrap-4') }}
        </div>
    </div>
</section>
@endif

@endsection
