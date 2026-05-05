@extends('banhang.layout.master')

@section('content')

<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1><i class="fa fa-info-circle me-2" style="color:var(--primary)"></i>Giới thiệu</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('banhang.index') }}">Trang chủ</a></li>
                <li class="breadcrumb-item active">Giới thiệu</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Stats --}}
<section style="background:var(--primary);padding:2.5rem 0;">
    <div class="container">
        <div class="row g-3 text-center text-white">
            <div class="col-6 col-md-3">
                <div style="font-size:2rem;font-weight:700;" class="timer numbers" data-to="{{ $count_customer }}" data-speed="2000">{{ $count_customer }}</div>
                <div style="font-size:.85rem;opacity:.85;margin-top:.2rem;"><i class="fa fa-smile me-1"></i>Khách hàng hài lòng</div>
            </div>
            <div class="col-6 col-md-3">
                <div style="font-size:2rem;font-weight:700;" class="timer numbers" data-to="{{ $count_product }}" data-speed="2000">{{ $count_product }}</div>
                <div style="font-size:.85rem;opacity:.85;margin-top:.2rem;"><i class="fa fa-box me-1"></i>Sản phẩm tuyệt vời</div>
            </div>
            <div class="col-6 col-md-3">
                <div style="font-size:2rem;font-weight:700;" class="timer numbers" data-to="258934" data-speed="2000">258,934</div>
                <div style="font-size:.85rem;opacity:.85;margin-top:.2rem;"><i class="fa fa-headset me-1"></i>Giờ hỗ trợ</div>
            </div>
            <div class="col-6 col-md-3">
                <div style="font-size:2rem;font-weight:700;" class="timer numbers" data-to="{{ $count_bill }}" data-speed="2000">{{ $count_bill }}</div>
                <div style="font-size:.85rem;opacity:.85;margin-top:.2rem;"><i class="fa fa-shopping-bag me-1"></i>Đơn hàng mới</div>
            </div>
        </div>
    </div>
</section>

{{-- History --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color:var(--gray-800);">Lịch sử phát triển</h2>
            <p style="color:var(--gray-600);max-width:500px;margin:0 auto;font-size:.95rem;">Hành trình xây dựng thương hiệu của chúng tôi qua từng năm.</p>
        </div>
        <div class="row g-4">
            @foreach($news as $index => $item)
            <div class="col-md-6 fade-in-up">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.5rem;display:flex;gap:1.2rem;align-items:flex-start;height:100%;">
                    <div style="background:var(--primary);color:#fff;border-radius:var(--radius-sm);padding:.5rem .9rem;font-weight:700;font-size:.9rem;flex-shrink:0;">
                        {{ 2010 + $index }}
                    </div>
                    <div>
                        <h6 style="font-weight:700;color:var(--gray-800);margin-bottom:.4rem;">{{ $item->title }}</h6>
                        <p style="font-size:.85rem;color:var(--gray-600);margin:0;line-height:1.7;">{{ $item->content }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Mission --}}
<section style="background:var(--gray-50);padding:4rem 0;">
    <div class="container text-center">
        <h2 class="fw-bold mb-3" style="color:var(--gray-800);">Sứ mệnh của chúng tôi</h2>
        <p style="color:var(--gray-600);max-width:600px;margin:0 auto 2.5rem;font-size:.95rem;line-height:1.8;">
            Mang đến trải nghiệm mua sắm tốt nhất với sản phẩm chất lượng, dịch vụ tận tâm và giá cả minh bạch.
        </p>
        <div class="row g-4 justify-content-center">
            @php
            $values = [
                ['icon'=>'fa-heart','title'=>'Tận tâm','desc'=>'Luôn đặt khách hàng lên hàng đầu trong mọi quyết định.'],
                ['icon'=>'fa-star','title'=>'Chất lượng','desc'=>'Cam kết sản phẩm chính hãng, đảm bảo tiêu chuẩn cao nhất.'],
                ['icon'=>'fa-bolt','title'=>'Nhanh chóng','desc'=>'Giao hàng nhanh, xử lý đơn hàng trong 24 giờ.'],
                ['icon'=>'fa-shield-alt','title'=>'Uy tín','desc'=>'Hơn 10 năm kinh nghiệm, được hàng nghìn khách hàng tin tưởng.'],
            ];
            @endphp
            @foreach($values as $v)
            <div class="col-6 col-md-3 fade-in-up">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.8rem 1.2rem;height:100%;">
                    <div style="width:52px;height:52px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                        <i class="fa {{ $v['icon'] }}" style="color:var(--primary);font-size:1.2rem;"></i>
                    </div>
                    <h6 style="font-weight:700;color:var(--gray-800);margin-bottom:.4rem;">{{ $v['title'] }}</h6>
                    <p style="font-size:.83rem;color:var(--gray-600);margin:0;line-height:1.6;">{{ $v['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Team --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color:var(--gray-800);">Đội ngũ của chúng tôi</h2>
            <p style="color:var(--gray-600);font-size:.95rem;">Những con người tài năng đứng sau thành công của ShopVN.</p>
        </div>
        <div class="row g-4 justify-content-center">
            @php
            $team = [
                ['name'=>'Bob Robertson','role'=>'Founder & CEO','img'=>'person2.jpg'],
                ['name'=>'Mike Greenwood','role'=>'Co-Founder','img'=>'person3.jpg'],
                ['name'=>'Mark Priston','role'=>'Lead Developer','img'=>'person1.jpg'],
                ['name'=>'David Black','role'=>'Designer','img'=>'person4.jpg'],
            ];
            @endphp
            @foreach($team as $member)
            <div class="col-6 col-md-3 fade-in-up">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;text-align:center;transition:box-shadow .25s,transform .25s;" class="team-card">
                    <div style="height:180px;overflow:hidden;">
                        <img src="/source/assets/dest/images/{{ $member['img'] }}" alt="{{ $member['name'] }}"
                             style="width:100%;height:100%;object-fit:cover;transition:transform .35s;">
                    </div>
                    <div style="padding:1rem;">
                        <h6 style="font-weight:700;color:var(--gray-800);margin-bottom:.2rem;">{{ $member['name'] }}</h6>
                        <span style="font-size:.8rem;color:var(--primary);font-weight:500;">{{ $member['role'] }}</span>
                        <div class="d-flex justify-content-center gap-2 mt-2">
                            <a href="#" style="color:var(--gray-600);font-size:.85rem;transition:color .2s;"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" style="color:var(--gray-600);font-size:.85rem;transition:color .2s;"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

@section('css')
<style>
.team-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); }
.team-card:hover img { transform: scale(1.06); }
.team-card a:hover { color: var(--primary) !important; }
</style>
@endsection

@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-countto/1.2.0/jquery.countTo.min.js"></script>
<script>
$(document).ready(function() {
    $('.numbers').data('countToOptions', {
        formatter: function(value, options) {
            return value.toFixed(options.decimals).replace(/\B(?=(?:\d{3})+(?!\d))/g, ',');
        }
    });
    $('.timer').each(function() {
        var $this = $(this);
        var options = $.extend({}, $this.data('countToOptions') || {});
        $this.countTo(options);
    });
});
</script>
@endsection
