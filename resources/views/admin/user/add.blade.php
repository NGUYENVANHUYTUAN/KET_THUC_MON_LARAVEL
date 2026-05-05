@extends('admin.master')
@section('page-title', 'Thêm người dùng')
@section('content')

<div class="space-y-5">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.user.list') }}"
            class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-slate-800 hover:border-slate-300 transition-colors flex-shrink-0">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900">Thêm người dùng</h1>
            <p class="text-slate-500 text-sm mt-0.5">Tạo tài khoản người dùng mới</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Form --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h2 class="font-bold text-slate-800 text-sm mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-user-plus text-blue-500"></i> Thông tin tài khoản
                </h2>

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-5 text-sm">
                        <p class="font-bold mb-1 flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation"></i> Có lỗi xảy ra:
                        </p>
                        <ul class="list-disc list-inside space-y-0.5 text-red-600">
                            @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.user.add') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Họ và tên <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}" placeholder="Nguyễn Văn A"
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            required>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="email@example.com"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Mật khẩu <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="password" placeholder="Tối thiểu 6 ký tự"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0901234567"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Vai trò</label>
                            <select name="level"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="3">Khách Hàng</option>
                                <option value="2">Kỹ Thuật</option>
                                <option value="1">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Địa chỉ</label>
                        <input type="text" name="address" value="{{ old('address') }}" placeholder="Địa chỉ..."
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                            <i class="fa-solid fa-floppy-disk text-xs"></i> Lưu người dùng
                        </button>
                        <button type="reset"
                            class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                            <i class="fa-solid fa-rotate-left text-xs"></i> Đặt lại
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Role guide --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-slate-400"></i> Phân quyền
                </h3>
                <div class="space-y-3">
                    <div class="p-3 bg-red-50 border border-red-100 rounded-lg">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs bg-red-100 text-red-700 border border-red-200 px-2 py-0.5 rounded-full font-bold">Admin</span>
                        </div>
                        <p class="text-xs text-slate-600">Toàn quyền quản trị hệ thống</p>
                    </div>
                    <div class="p-3 bg-purple-50 border border-purple-100 rounded-lg">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs bg-purple-100 text-purple-700 border border-purple-200 px-2 py-0.5 rounded-full font-bold">Kỹ Thuật</span>
                        </div>
                        <p class="text-xs text-slate-600">Quản lý sản phẩm và đơn hàng</p>
                    </div>
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs bg-slate-100 text-slate-600 border border-slate-200 px-2 py-0.5 rounded-full font-bold">Khách Hàng</span>
                        </div>
                        <p class="text-xs text-slate-600">Chỉ mua hàng, không có quyền admin</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
