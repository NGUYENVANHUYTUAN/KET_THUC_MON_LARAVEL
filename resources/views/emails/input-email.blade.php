@extends('banhang.layout.master')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg fade-in-up" style="border-radius:20px; overflow:hidden;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="fa fa-lock-open fa-3x" style="color:var(--primary)"></i>
                        </div>
                        <h2 class="fw-bold">Quên mật khẩu?</h2>
                        <p class="text-muted">Nhập email của bạn để chúng tôi gửi lại mật khẩu mới.</p>
                    </div>

                    @if(Session::has('message'))
                        <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius:10px;">
                            {{ Session::get('message') }}
                        </div>
                    @endif

                    <form action="{{ route('postInputEmail') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label text-secondary small fw-bold">ĐỊA CHỈ EMAIL</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-0 text-secondary" style="border-radius: 12px 0 0 12px;">
                                    <i class="fa fa-envelope"></i>
                                </span>
                                <input name="txtEmail" type="email" class="form-control bg-light border-0" 
                                    style="border-radius: 0 12px 12px 0; font-size: 1rem;"
                                    placeholder="your-email@example.com" 
                                    value="{{ old('txtEmail') }}" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-lg fw-bold shadow-sm" 
                                style="background:var(--primary); color:white; border-radius:12px; padding:12px;">
                                <i class="fa fa-paper-plane me-2"></i> NHẬN MẬT KHẨU MỚI
                            </button>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="{{ route('banhang.login') }}" class="text-decoration-none text-secondary small fw-medium hover-primary">
                                <i class="fa fa-arrow-left me-1"></i> Quay lại trang đăng nhập
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
