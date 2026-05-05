@extends('banhang.layout.master')

@section('content')

<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1>{{ $loai_sanpham->name }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('banhang.index') }}">Trang chủ</a></li>
                <li class="breadcrumb-item active">{{ $loai_sanpham->name }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        {{-- Sidebar --}}
        <div class="col-lg-3">
            <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.2rem;position:sticky;top:80px;">
                <h6 class="fw-bold mb-3" style="color:var(--gray-800);font-size:.9rem;text-transform:uppercase;letter-spacing:.5px;">
                    <i class="fa fa-list me-2" style="color:var(--primary)"></i>Danh mục
                </h6>
                <ul class="list-unstyled mb-0">
                    @foreach($loai as $l)
                    <li class="mb-1">
                        <a href="{{ route('banhang.product-type', $l->id) }}"
                           style="display:flex;align-items:center;gap:.5rem;padding:.5rem .7rem;border-radius:8px;text-decoration:none;font-size:.88rem;font-weight:500;transition:all .2s;
                           {{ $l->id == $loai_sanpham->id ? 'background:var(--primary);color:#fff;' : 'color:var(--gray-800);' }}">
                            <i class="fa fa-chevron-right" style="font-size:.65rem;"></i>
                            {{ $l->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Main --}}
        <div class="col-lg-9">
            <div class="mb-4">
                <h2 class="section-title mb-1">{{ $loai_sanpham->name }}</h2>
                <p class="section-subtitle">Tìm thấy {{ count($sp_theoloai) }} sản phẩm</p>
            </div>
            <div class="row g-3">
                @foreach($sp_theoloai as $sp)
                <div class="col-6 col-md-4 fade-in-up">
                    <div class="product-card">
                        <div class="card-img-wrap">
                            <a href="{{ route('banhang.chitiet', $sp->id ?? $sp_k->id) }}">
                                <img src="/source/image/product/{{ ($sp->image ?? $sp_k->image) }}" alt="{{ ($sp->name ?? $sp_k->name) }}">
                            </a>
                            @if(($sp->promotion_price ?? $sp_k->promotion_price) != 0)
                            <span class="sale-badge">SALE</span>
                            @endif
                            <a href="{{ route('banhang.add-wishlist', $sp->id ?? $sp_k->id) }}" class="position-absolute top-0 end-0 m-2 bg-white text-danger rounded-full w-8 h-8 flex items-center justify-center shadow-sm hover:bg-danger hover:text-white transition-all border-none" style="z-index:10; display:flex; align-items:center; justify-content:center; text-decoration:none;">
                                <i class="fa-regular fa-heart"></i>
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="card-title">{{ $sp->name }}</div>
                            <div class="mb-2">
                                @if($sp->promotion_price != 0)
                                <span class="price-original">{{ number_format($sp->unit_price) }}đ</span>
                                <span class="price-sale">{{ number_format($sp->promotion_price) }}đ</span>
                                @else
                                <span class="price-sale">{{ number_format($sp->unit_price) }}đ</span>
                                @endif
                            </div>
                            <div class="card-footer-actions">
                                <a href="{{ route('banhang.addtocart', $sp->id) }}" class="btn-cart-icon">
                                    <i class="fa fa-shopping-cart"></i>
                                </a>
                                <a href="{{ route('banhang.chitiet', $sp->id) }}" class="btn-primary-custom flex-fill justify-content-center" style="font-size:.82rem;padding:.45rem .8rem;">
                                    Chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if(count($sp_khac) > 0)
            <div class="mt-5">
                <h2 class="section-title mb-1">Sản phẩm khác</h2>
                <p class="section-subtitle">{{ count($sp_khac) }} sản phẩm</p>
                <div class="row g-3">
                    @foreach($sp_khac as $sp_k)
                    <div class="col-6 col-md-4 fade-in-up">
                        <div class="product-card">
                            <div class="card-img-wrap">
                                <a href="{{ route('banhang.chitiet', $sp_k->id) }}">
                                    <img src="/source/image/product/{{ $sp_k->image }}" alt="{{ $sp_k->name }}">
                                </a>
                                @if($sp_k->promotion_price != 0)
                                <span class="sale-badge">SALE</span>
                                @endif
                            </div>
                            <div class="card-body">
                                <div class="card-title">{{ $sp_k->name }}</div>
                                <div class="mb-2">
                                    @if($sp_k->promotion_price != 0)
                                    <span class="price-original">{{ number_format($sp_k->unit_price) }}đ</span>
                                    <span class="price-sale">{{ number_format($sp_k->promotion_price) }}đ</span>
                                    @else
                                    <span class="price-sale">{{ number_format($sp_k->unit_price) }}đ</span>
                                    @endif
                                </div>
                                <div class="card-footer-actions">
                                    <a href="{{ route('banhang.addtocart', $sp_k->id) }}" class="btn-cart-icon">
                                        <i class="fa fa-shopping-cart"></i>
                                    </a>
                                    <a href="{{ route('banhang.chitiet', $sp_k->id) }}" class="btn-primary-custom flex-fill justify-content-center" style="font-size:.82rem;padding:.45rem .8rem;">
                                        Chi tiết
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-4 d-flex justify-content-center">
                    {{ $sp_khac->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection
