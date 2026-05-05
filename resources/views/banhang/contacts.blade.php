@extends('banhang.layout.master')

@section('content')

<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1><i class="fa fa-envelope me-2" style="color:var(--primary)"></i>Liên hệ</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('banhang.index') }}">Trang chủ</a></li>
                <li class="breadcrumb-item active">Liên hệ</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Map --}}
<div style="height:300px;overflow:hidden;">
    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3678.0141923553406!2d89.551518!3d22.801938!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ff8ff8ef7ea2b7%3A0x1f1e9fc1cf4bd626!2sPranon+Pvt.+Limited!5e0!3m2!1sen!2s!4v1407828576904"
            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</div>

<div class="container py-5">
    <div class="row g-5">

        {{-- Contact Form --}}
        <div class="col-lg-7">
            <h2 class="section-title mb-1">Gửi tin nhắn</h2>
            <p class="section-subtitle">Chúng tôi sẽ phản hồi trong vòng 24 giờ.</p>
            @if(Session::has('success'))
                <div class="alert alert-success">{{ Session::get('success') }}</div>
            @endif
            <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:2rem;" class="fade-in-up">
                <form action="{{ route('banhang.contacts.post') }}" method="post">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Họ tên *</label>
                            <input type="text" class="form-control" name="name" placeholder="Nguyễn Văn A" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" placeholder="example@gmail.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Tiêu đề</label>
                            <input type="text" class="form-control" name="subject" placeholder="Tiêu đề tin nhắn...">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Nội dung *</label>
                            <textarea class="form-control" name="message" rows="5" placeholder="Nội dung tin nhắn..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn-primary-custom" style="font-size:.95rem;padding:.65rem 1.8rem;">
                                <i class="fa fa-paper-plane me-2"></i> Gửi tin nhắn
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Contact Info --}}
        <div class="col-lg-5">
            <h2 class="section-title mb-1">Thông tin liên hệ</h2>
            <p class="section-subtitle">Luôn sẵn sàng hỗ trợ bạn.</p>
            <div class="d-flex flex-column gap-3">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.2rem;display:flex;gap:1rem;align-items:flex-start;" class="fade-in-up">
                    <div style="width:44px;height:44px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa fa-map-marker-alt" style="color:var(--primary);"></i>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:.9rem;color:var(--gray-800);margin-bottom:.2rem;">Địa chỉ</div>
                        <div style="font-size:.85rem;color:var(--gray-600);">90-92 Lê Thị Riêng, Bến Thành, Quận 1, TP.HCM</div>
                    </div>
                </div>
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.2rem;display:flex;gap:1rem;align-items:flex-start;" class="fade-in-up">
                    <div style="width:44px;height:44px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa fa-phone" style="color:var(--primary);"></i>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:.9rem;color:var(--gray-800);margin-bottom:.2rem;">Điện thoại</div>
                        <div style="font-size:.85rem;color:var(--gray-600);">0163 296 7751</div>
                    </div>
                </div>
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.2rem;display:flex;gap:1rem;align-items:flex-start;" class="fade-in-up">
                    <div style="width:44px;height:44px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa fa-envelope" style="color:var(--primary);"></i>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:.9rem;color:var(--gray-800);margin-bottom:.2rem;">Email</div>
                        <a href="mailto:hello@shopvn.com" style="font-size:.85rem;color:var(--primary);text-decoration:none;">hello@shopvn.com</a>
                    </div>
                </div>
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);padding:1.2rem;display:flex;gap:1rem;align-items:flex-start;" class="fade-in-up">
                    <div style="width:44px;height:44px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa fa-clock" style="color:var(--primary);"></i>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:.9rem;color:var(--gray-800);margin-bottom:.2rem;">Giờ làm việc</div>
                        <div style="font-size:.85rem;color:var(--gray-600);">Thứ 2 – Thứ 7: 8:00 – 20:00<br>Chủ nhật: 9:00 – 17:00</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
