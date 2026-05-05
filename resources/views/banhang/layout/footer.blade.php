<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h5>Pastry Shop</h5>
                <p style="font-size:.88rem;line-height:1.7;">Chúng tôi mang đến những sản phẩm chất lượng cao với giá cả hợp lý. Mua sắm thông minh – sống tốt hơn.</p>
                <div class="social-links mt-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5>Danh mục</h5>
                @foreach($loai_sp as $loai)
                <a href="{{ route('banhang.product-type', $loai->id) }}">
                    <i class="fa fa-chevron-right me-1" style="font-size:.7rem;color:var(--primary)"></i>{{ $loai->name }}
                </a>
                @endforeach
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Thông tin</h5>
                <a href="{{ route('banhang.about') }}"><i class="fa fa-chevron-right me-1" style="font-size:.7rem;color:var(--primary)"></i>Giới thiệu</a>
                <a href="{{ route('banhang.contacts') }}"><i class="fa fa-chevron-right me-1" style="font-size:.7rem;color:var(--primary)"></i>Liên hệ</a>
                <a href="#"><i class="fa fa-chevron-right me-1" style="font-size:.7rem;color:var(--primary)"></i>Chính sách đổi trả</a>
                <a href="#"><i class="fa fa-chevron-right me-1" style="font-size:.7rem;color:var(--primary)"></i>Chính sách bảo mật</a>
                <div class="mt-3" style="font-size:.85rem;">
                    <div class="mb-1"><i class="fa fa-map-marker-alt me-2" style="color:var(--primary)"></i>90-92 Lê Thị Riêng, Q.1, TP.HCM</div>
                    <div class="mb-1"><i class="fa fa-phone me-2" style="color:var(--primary)"></i>0163 296 7751</div>
                    <div><i class="fa fa-envelope me-2" style="color:var(--primary)"></i>hello@pastryshop.com</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Nhận ưu đãi</h5>
                <p style="font-size:.85rem;">Đăng ký nhận thông báo khuyến mãi và sản phẩm mới nhất.</p>
                <div class="newsletter-input-group">
                    <input type="email" placeholder="Email của bạn...">
                    <button type="button"><i class="fa fa-paper-plane"></i></button>
                </div>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} Pastry Shop. All rights reserved.</span>
            <div class="d-flex gap-2 align-items-center">
                <img src="https://img.icons8.com/color/32/visa.png" alt="Visa" height="22">
                <img src="https://img.icons8.com/color/32/mastercard.png" alt="Mastercard" height="22">
                <img src="https://img.icons8.com/color/32/paypal.png" alt="PayPal" height="22">
            </div>
        </div>
    </div>
</footer>
