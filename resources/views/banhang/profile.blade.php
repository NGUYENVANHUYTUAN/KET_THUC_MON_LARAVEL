@extends('banhang.layout.master')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-xl overflow-hidden">
                <div class="card-header bg-dark text-white p-4">
                    <h4 class="mb-0 fw-bold"><i class="fa fa-user-edit me-2"></i>Thông tin cá nhân</h4>
                </div>
                <div class="card-body p-4 p-md-5">
                    @if(Session::has('success'))
                        <div class="alert alert-success border-0 shadow-sm rounded-lg mb-4">
                            <i class="fa fa-check-circle me-2"></i>{{ Session::get('success') }}
                        </div>
                    @endif

                    <form action="{{ route('banhang.post-profile') }}" method="POST">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Họ và tên</label>
                                <input type="text" name="full_name" class="form-control form-control-lg bg-light border-0" value="{{ Auth::user()->full_name }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Email</label>
                                <input type="email" class="form-control form-control-lg bg-light border-0" value="{{ Auth::user()->email }}" readonly disabled>
                                <div class="form-text text-muted small">Email không thể thay đổi.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control form-control-lg bg-light border-0" value="{{ Auth::user()->phone }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Địa chỉ</label>
                                <input type="text" name="address" class="form-control form-control-lg bg-light border-0" value="{{ Auth::user()->address }}">
                            </div>
                            
                            <hr class="my-4">
                            
                            <div class="col-12">
                                <h5 class="fw-bold mb-3">Đổi mật khẩu <small class="text-muted fw-normal">(Để trống nếu không đổi)</small></h5>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Mật khẩu mới</label>
                                <input type="password" name="password" class="form-control form-control-lg bg-light border-0" placeholder="••••••••">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Xác nhận mật khẩu</label>
                                <input type="password" name="re_password" class="form-control form-control-lg bg-light border-0" placeholder="••••••••">
                            </div>

                            <div class="col-12 mt-5">
                                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold shadow-sm py-3" style="background:var(--primary); border:none;">
                                    LƯU THAY ĐỔI
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
