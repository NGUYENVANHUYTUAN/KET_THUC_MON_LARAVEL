@extends('banhang.layout.master')

@section('content')

<div style="min-height:70vh;display:flex;align-items:center;background:linear-gradient(135deg,var(--gray-50) 0%,var(--primary-light) 100%);padding:3rem 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-lg);padding:2.5rem;" class="fade-in-up">
                    <div class="text-center mb-4">
                        <div style="width:56px;height:56px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto .8rem;">
                            <i class="fa fa-user-plus" style="color:var(--primary);font-size:1.3rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-1" style="color:var(--gray-800);">Tạo tài khoản</h4>
                        <p style="color:var(--gray-600);font-size:.88rem;">Đăng ký để mua sắm dễ dàng hơn</p>
                    </div>

                    @if($errors->any())
                    <div class="alert alert-danger mb-3">
                        @foreach($errors->all() as $error)
                        <div style="font-size:.85rem;">{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif

                    <form action="{{ route('postsignin') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <div style="position:relative;">
                                <i class="fa fa-envelope" style="position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--gray-600);font-size:.85rem;"></i>
                                <input type="email" class="form-control" name="email" placeholder="example@gmail.com" required style="padding-left:2.4rem;">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Họ tên *</label>
                            <div style="position:relative;">
                                <i class="fa fa-user" style="position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--gray-600);font-size:.85rem;"></i>
                                <input type="text" class="form-control" name="full_name" placeholder="Nguyễn Văn A" required style="padding-left:2.4rem;">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Địa chỉ *</label>
                            <input type="text" class="form-control" name="address" placeholder="Số nhà, đường, phường..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Số điện thoại *</label>
                            <div style="position:relative;">
                                <i class="fa fa-phone" style="position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--gray-600);font-size:.85rem;"></i>
                                <input type="text" class="form-control" name="phone" placeholder="0xxx xxx xxx" required style="padding-left:2.4rem;">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mật khẩu *</label>
                            <div style="position:relative;">
                                <i class="fa fa-lock" style="position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--gray-600);font-size:.85rem;"></i>
                                <input type="password" class="form-control" name="password" placeholder="••••••••" required style="padding-left:2.4rem;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Xác nhận mật khẩu *</label>
                            <div style="position:relative;">
                                <i class="fa fa-lock" style="position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--gray-600);font-size:.85rem;"></i>
                                <input type="password" class="form-control" name="password_confirmation" placeholder="••••••••" required style="padding-left:2.4rem;">
                            </div>
                        </div>
                        <button type="submit" class="btn-primary-custom w-100 justify-content-center" style="font-size:.95rem;padding:.7rem;">
                            <i class="fa fa-user-plus me-2"></i> Đăng ký
                        </button>
                    </form>

                    <p class="text-center mt-4 mb-0" style="font-size:.88rem;color:var(--gray-600);">
                        Đã có tài khoản?
                        <a href="{{ route('getlogin') }}" style="color:var(--primary);font-weight:600;text-decoration:none;">Đăng nhập</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
