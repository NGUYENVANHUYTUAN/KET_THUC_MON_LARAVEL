@extends('banhang.layout.master')

@section('content')

<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1><i class="fa fa-clipboard-list me-2" style="color:var(--primary)"></i>Đặt hàng</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('banhang.index') }}">Trang chủ</a></li>
                <li class="breadcrumb-item active">Đặt hàng</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">

    @if(Session::has('success'))
    <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
        <i class="fa fa-check-circle"></i> {{ Session::get('success') }}
    </div>
    @endif

    @if(Session::has('danger'))
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
        <i class="fa fa-exclamation-circle"></i> {{ Session::get('danger') }}
    </div>
    @endif

    <form action="{{ route('banhang.postdathang') }}" method="post">
        @csrf
        <div class="row g-4">

            {{-- Billing Info --}}
            <div class="col-lg-7">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.8rem;">
                    <h5 class="fw-bold mb-4" style="color:var(--gray-800);">
                        <i class="fa fa-user me-2" style="color:var(--primary)"></i>Thông tin giao hàng
                    </h5>
                    <div class="mb-3">
                        <label class="form-label">Họ tên *</label>
                        <input type="text" class="form-control" name="name" placeholder="Nguyễn Văn A" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giới tính</label>
                        <div class="d-flex gap-4 mt-1">
                            <label style="display:flex;align-items:center;gap:.4rem;cursor:pointer;font-size:.9rem;">
                                <input type="radio" name="gender" value="nam" checked style="accent-color:var(--primary);"> Nam
                            </label>
                            <label style="display:flex;align-items:center;gap:.4rem;cursor:pointer;font-size:.9rem;">
                                <input type="radio" name="gender" value="nữ" style="accent-color:var(--primary);"> Nữ
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" name="email" placeholder="example@gmail.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ *</label>
                        <input type="text" class="form-control" name="address" placeholder="Số nhà, đường, phường/xã..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại *</label>
                        <input type="text" class="form-control" name="phone_number" placeholder="0xxx xxx xxx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Ghi chú thêm về đơn hàng..."></textarea>
                    </div>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="col-lg-5">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.8rem;">
                    <h5 class="fw-bold mb-4" style="color:var(--gray-800);">
                        <i class="fa fa-receipt me-2" style="color:var(--primary)"></i>Đơn hàng của bạn
                    </h5>

                    @if(Session::has('cart'))
                    @foreach($productCarts as $product)
                    @php
                        $dongia = $product['item']['promotion_price'] == 0 ? $product['item']['unit_price'] : $product['item']['promotion_price'];
                        $thanhtien = $dongia * $product['qty'];
                    @endphp
                    <div class="d-flex gap-3 align-items-center mb-3 pb-3" style="border-bottom:1px solid var(--gray-100);">
                        <img src="/source/image/product/{{ $product['item']['image'] }}" alt=""
                             style="width:60px;height:60px;object-fit:cover;border-radius:var(--radius-sm);flex-shrink:0;">
                        <div class="flex-grow-1">
                            <div style="font-weight:600;font-size:.88rem;color:var(--gray-800);">{{ $product['item']['name'] }}</div>
                            <div style="font-size:.8rem;color:var(--gray-600);">x{{ $product['qty'] }} × {{ number_format($dongia) }}đ</div>
                        </div>
                        <div class="price-sale" style="font-size:.9rem;white-space:nowrap;">{{ number_format($thanhtien) }}đ</div>
                    </div>
                    @endforeach

                    {{-- Coupon --}}
                    <div class="mb-4 pt-3" style="border-top:1px solid var(--gray-100);">
                        <label class="form-label small fw-bold text-secondary">Mã giảm giá</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="coupon_code" id="coupon_code" class="form-control" placeholder="Nhập mã (VD: SALE20)">
                            <button class="btn btn-outline-primary" type="button" onclick="applyCoupon()">Áp dụng</button>
                        </div>
                        <div id="coupon_message" class="small mt-1"></div>
                    </div>

                    <div class="space-y-2 mb-3">
                        <div class="d-flex justify-content-between text-secondary" style="font-size:.85rem;">
                            <span>Tạm tính</span>
                            <span>{{ number_format($cart->totalPrice) }}đ</span>
                        </div>
                        <div class="d-flex justify-content-between text-secondary" style="font-size:.85rem;">
                            <span>Phí vận chuyển</span>
                            <span>20,000đ</span>
                        </div>
                        <div id="discount_row" class="d-flex justify-content-between text-success" style="font-size:.85rem; display:none !important;">
                            <span>Giảm giá</span>
                            <span id="discount_amount">0đ</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between py-2 pt-3" style="font-size:.9rem;border-top:2px solid var(--gray-200);">
                        <span class="fw-bold">Tổng cộng</span>
                        <input type="hidden" name="shipping_fee" value="20000">
                        <input type="hidden" name="discount_value" id="discount_value" value="0">
                        <span class="price-sale" id="grand_total" style="font-size:1.1rem;">{{ number_format($cart->totalPrice + 20000) }}đ</span>
                    </div>
                    @endif

                    {{-- Payment --}}
                    <div class="mt-4">
                        <h6 class="fw-bold mb-3" style="font-size:.88rem;text-transform:uppercase;letter-spacing:.5px;color:var(--gray-800);">
                            <i class="fa fa-credit-card me-2" style="color:var(--primary)"></i>Hình thức thanh toán
                        </h6>
                        <div class="d-flex flex-column gap-2">
                            <label style="display:flex;align-items:flex-start;gap:.7rem;padding:.8rem;border:1.5px solid var(--gray-200);border-radius:var(--radius-sm);cursor:pointer;transition:border-color .2s;">
                                <input type="radio" name="payment_method" value="COD" checked style="accent-color:var(--primary);margin-top:.15rem;">
                                <div>
                                    <div style="font-weight:600;font-size:.88rem;">Thanh toán khi nhận hàng (COD)</div>
                                    <div style="font-size:.78rem;color:var(--gray-600);">Kiểm tra hàng trước khi thanh toán</div>
                                </div>
                            </label>
                            <label style="display:flex;align-items:flex-start;gap:.7rem;padding:.8rem;border:1.5px solid var(--gray-200);border-radius:var(--radius-sm);cursor:pointer;transition:border-color .2s;">
                                <input type="radio" name="payment_method" value="ATM" style="accent-color:var(--primary);margin-top:.15rem;">
                                <div>
                                    <div style="font-weight:600;font-size:.88rem;">Chuyển khoản ngân hàng</div>
                                    <div style="font-size:.78rem;color:var(--gray-600);">STK: 123 456 789 – ACB – Nguyễn A</div>
                                </div>
                            </label>
                            <label style="display:flex;align-items:flex-start;gap:.7rem;padding:.8rem;border:1.5px solid var(--gray-200);border-radius:var(--radius-sm);cursor:pointer;transition:border-color .2s;">
                                <input type="radio" name="payment_method" value="VNPAY" style="accent-color:var(--primary);margin-top:.15rem;">
                                <div>
                                    <div style="font-weight:600;font-size:.88rem;">Thanh toán online (VNPAY)</div>
                                    <div style="font-size:.78rem;color:var(--gray-600);">Visa, Mastercard, ATM nội địa</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary-custom w-100 justify-content-center mt-4" style="font-size:.95rem;padding:.75rem;">
                        <i class="fa fa-check me-2"></i> Xác nhận đặt hàng
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    function applyCoupon() {
        const code = document.getElementById('coupon_code').value;
        const msg = document.getElementById('coupon_message');
        const total = {{ $cart->totalPrice }};
        const shipping = 20000;

        if (!code) return;

        fetch(`/check-coupon?code=${code}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    let discount = 0;
                    if (data.type === 'percentage') {
                        discount = total * (data.value / 100);
                    } else {
                        discount = data.value;
                    }

                    document.getElementById('discount_row').style.setProperty('display', 'flex', 'important');
                    document.getElementById('discount_amount').innerText = '-' + new Intl.NumberFormat().format(discount) + 'đ';
                    document.getElementById('discount_value').value = discount;
                    document.getElementById('grand_total').innerText = new Intl.NumberFormat().format(total + shipping - discount) + 'đ';
                    
                    msg.innerHTML = `<span class="text-success"><i class="fa fa-check me-1"></i>Đã áp dụng mã: ${code}</span>`;
                } else {
                    msg.innerHTML = `<span class="text-danger"><i class="fa fa-times me-1"></i>${data.message}</span>`;
                    document.getElementById('discount_row').style.setProperty('display', 'none', 'important');
                    document.getElementById('discount_value').value = 0;
                    document.getElementById('grand_total').innerText = new Intl.NumberFormat().format(total + shipping) + 'đ';
                }
            });
    }
</script>
@endsection
