@extends('banhang.layout.master')

@section('content')

<div style="min-height:70vh;display:flex;align-items:center;background:linear-gradient(135deg,var(--gray-50) 0%,var(--primary-light) 100%);padding:3rem 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-lg);padding:2.5rem;" class="fade-in-up">

                    <div class="text-center mb-4">
                        <div style="width:56px;height:56px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto .8rem;">
                            <i class="fa fa-user" style="color:var(--primary);font-size:1.3rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-1" style="color:var(--gray-800);">Đăng nhập</h4>
                        <p style="color:var(--gray-600);font-size:.88rem;">Chào mừng bạn quay lại!</p>
                    </div>

                    @if($errors->any())
                    <div class="alert alert-danger mb-3" style="font-size:.85rem;">
                        @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif

                    @if(Session::has('flag'))
                    <div class="alert alert-{{ Session::get('flag') }} mb-3" style="font-size:.85rem;">
                        {{ Session::get('message') }}
                    </div>
                    @endif

                    <form action="{{ route('postlogin') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <div style="position:relative;">
                                <i class="fa fa-envelope" style="position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--gray-600);font-size:.85rem;pointer-events:none;"></i>
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}"
                                       placeholder="example@gmail.com" required style="padding-left:2.4rem;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Mật khẩu *</label>
                            <div style="position:relative;">
                                <i class="fa fa-lock" style="position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--gray-600);font-size:.85rem;pointer-events:none;"></i>
                                <input type="password" class="form-control" name="password"
                                       placeholder="••••••••" required style="padding-left:2.4rem;">
                            </div>
                        </div>
                        <button type="submit" class="btn-primary-custom w-100 justify-content-center" style="font-size:.95rem;padding:.7rem;">
                            <i class="fa fa-sign-in-alt me-2"></i> Đăng nhập
                        </button>
                    </form>

                    <p class="text-center mt-4 mb-0" style="font-size:.88rem;color:var(--gray-600);">
                        Chưa có tài khoản?
                        <a href="{{ route('getsignin') }}" style="color:var(--primary);font-weight:600;text-decoration:none;">Đăng ký ngay</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
