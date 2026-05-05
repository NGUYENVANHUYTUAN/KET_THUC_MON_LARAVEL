@extends('banhang.layout.master')

@section('content')

<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1>{{ $sanpham->name }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('banhang.index') }}">Trang chủ</a></li>
                <li class="breadcrumb-item active">Chi tiết sản phẩm</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        {{-- Product Detail --}}
        <div class="col-lg-8">
            <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.5rem;" class="fade-in-up">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div style="border-radius:var(--radius-sm);overflow:hidden;background:var(--gray-50);height:300px;display:flex;align-items:center;justify-content:center;">
                            <img src="/source/image/product/{{ $sanpham->image }}" alt="{{ $sanpham->name }}"
                                 style="width:100%;height:100%;object-fit:cover;">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <h2 style="font-size:1.3rem;font-weight:700;color:var(--gray-800);">{{ $sanpham->name }}</h2>
                        <div class="my-3">
                            @if($sanpham->promotion_price != 0)
                            <span class="price-original" style="font-size:.95rem;">{{ number_format($sanpham->unit_price) }}đ</span>
                            <span class="price-sale" style="font-size:1.5rem;">{{ number_format($sanpham->promotion_price) }}đ</span>
                            <span style="background:var(--primary);color:#fff;border-radius:50px;font-size:.72rem;font-weight:700;padding:.15rem .55rem;margin-left:.4rem;">
                                -{{ round((1 - $sanpham->promotion_price/$sanpham->unit_price)*100) }}%
                            </span>
                            @else
                            <span class="price-sale" style="font-size:1.5rem;">{{ number_format($sanpham->unit_price) }}đ</span>
                            @endif
                        </div>
                        <p style="color:var(--gray-600);font-size:.9rem;line-height:1.7;">{{ $sanpham->description }}</p>
                        <div class="d-flex align-items-center gap-3 mt-4">
                            <select class="form-select" name="qty" style="width:110px;">
                                <option value="">Số lượng</option>
                                @for($i=1;$i<=10;$i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                            <a href="{{ route('banhang.addtocart', $sanpham->id) }}" class="btn-primary-custom">
                                <i class="fa fa-shopping-cart"></i> Thêm vào giỏ
                            </a>
                            <a href="{{ route('banhang.add-wishlist', $sanpham->id) }}" class="btn-outline-custom" style="padding:.5rem .9rem; width:42px; height:42px; display:flex; align-items:center; justify-content:center; border-radius:50%;" title="Thêm vào yêu thích">
                                <i class="fa-regular fa-heart"></i>
                            </a>
                        </div>
                        <div class="mt-3 d-flex gap-3" style="font-size:.82rem;color:var(--gray-600);">
                            <span><i class="fa fa-truck me-1" style="color:var(--primary)"></i>Miễn phí ship</span>
                            <span><i class="fa fa-undo me-1" style="color:var(--primary)"></i>Đổi trả 30 ngày</span>
                            <span><i class="fa fa-shield-alt me-1" style="color:var(--primary)"></i>Chính hãng</span>
                        </div>
                    </div>
                </div>

                {{-- Tabs --}}
                <div class="mt-4">
                    <ul class="nav nav-tabs" id="productTabs">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-desc"
                                    style="font-weight:500;font-size:.9rem;">Mô tả</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-reviews"
                                    style="font-weight:500;font-size:.9rem;">Đánh giá (0)</button>
                        </li>
                    </ul>
                    <div class="tab-content p-3" style="border:1px solid var(--gray-200);border-top:none;border-radius:0 0 var(--radius-sm) var(--radius-sm);">
                        <div class="tab-pane fade show active" id="tab-desc">
                            <p style="font-size:.9rem;line-height:1.8;color:var(--gray-600);">{!! $sanpham->description !!}</p>
                        </div>
                        <div class="tab-pane fade" id="tab-reviews">
                            <p class="text-muted" style="font-size:.9rem;">Chưa có đánh giá nào.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Related products --}}
            @if(isset($sp_cungloai) && count($sp_cungloai))
            <div class="mt-5">
                <h2 class="section-title mb-1">Sản phẩm tương tự</h2>
                <div class="row g-3 mt-1">
                    @foreach($sp_cungloai as $sptt)
                    <div class="col-6 col-md-4 fade-in-up">
                        <div class="product-card">
                            <div class="card-img-wrap">
                                <a href="{{ route('banhang.chitiet', $sptt->id) }}">
                                    <img src="/source/image/product/{{ $sptt->image }}" alt="{{ $sptt->name }}">
                                </a>
                                @if($sptt->promotion_price != 0)
                                <span class="sale-badge">SALE</span>
                                @endif
                            </div>
                            <div class="card-body">
                                <div class="card-title">{{ $sptt->name }}</div>
                                <div class="mb-2">
                                    @if($sptt->promotion_price != 0)
                                    <span class="price-original">{{ number_format($sptt->unit_price) }}đ</span>
                                    <span class="price-sale">{{ number_format($sptt->promotion_price) }}đ</span>
                                    @else
                                    <span class="price-sale">{{ number_format($sptt->unit_price) }}đ</span>
                                    @endif
                                </div>
                                <div class="card-footer-actions">
                                    <a href="{{ route('banhang.addtocart', $sptt->id) }}" class="btn-cart-icon">
                                        <i class="fa fa-shopping-cart"></i>
                                    </a>
                                    <a href="{{ route('banhang.chitiet', $sptt->id) }}" class="btn-primary-custom flex-fill justify-content-center" style="font-size:.82rem;padding:.45rem .8rem;">
                                        Chi tiết
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-3 d-flex justify-content-center">
                    {{ $sp_cungloai->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @endif
        </div>

        {{-- Sidebar: New products --}}
        <div class="col-lg-4">
            <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.2rem;position:sticky;top:80px;">
                <h6 class="fw-bold mb-3" style="font-size:.9rem;text-transform:uppercase;letter-spacing:.5px;color:var(--gray-800);">
                    <i class="fa fa-star me-2" style="color:var(--primary)"></i>Sản phẩm mới
                </h6>
                @foreach($sp_moi as $sp)
                <a href="{{ route('banhang.chitiet', $sp->id) }}" style="display:flex;gap:.8rem;align-items:center;padding:.6rem 0;border-bottom:1px solid var(--gray-100);text-decoration:none;transition:opacity .2s;" class="sidebar-item">
                    <img src="/source/image/product/{{ $sp->image }}" alt="{{ $sp->name }}"
                         style="width:56px;height:56px;object-fit:cover;border-radius:var(--radius-sm);flex-shrink:0;">
                    <div>
                        <div style="font-size:.85rem;font-weight:500;color:var(--gray-800);line-height:1.3;">{{ $sp->name }}</div>
                        <div class="price-sale" style="font-size:.85rem;margin-top:.2rem;">
                            @if($sp->promotion_price != 0)
                            {{ number_format($sp->promotion_price) }}đ
                            @else
                            {{ number_format($sp->unit_price) }}đ
                            @endif
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

    </div>
</div>

@endsection

@section('css')
<style>
.sidebar-item:hover { opacity: .75; }
.nav-tabs .nav-link { color: var(--gray-600); border-radius: var(--radius-sm) var(--radius-sm) 0 0; }
.nav-tabs .nav-link.active { color: var(--primary); border-color: var(--gray-200) var(--gray-200) #fff; font-weight: 600; }
</style>
@endsection
