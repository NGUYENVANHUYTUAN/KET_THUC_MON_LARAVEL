@extends('admin.master')
@section('page-title', 'Sửa người dùng')
@section('content')

<div class="space-y-5">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.user.list') }}"
            class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-slate-800 hover:border-slate-300 transition-colors flex-shrink-0">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900">Sửa người dùng</h1>
            <p class="text-slate-500 text-sm mt-0.5">Cập nhật tài khoản <span class="font-semibold text-slate-700">#{{ $user->id }}</span></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Form --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h2 class="font-bold text-slate-800 text-sm mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-user-pen text-blue-500"></i> Chỉnh sửa thông tin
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

                <form action="{{ route('admin.user.edit', $user->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Họ và tên <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="full_name" value="{{ $user->full_name }}"
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            required>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Email <span class="text-xs text-slate-400 font-normal">(không thể thay đổi)</span>
                            </label>
                            <input type="email" value="{{ $user->email }}" readonly
                                class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-sm bg-slate-50 text-slate-400 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Mật khẩu mới <span class="text-xs text-slate-400 font-normal">(để trống nếu không đổi)</span>
                            </label>
                            <input type="password" name="password" placeholder="••••••••"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ $user->phone }}"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Vai trò</label>
                            <select name="level"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="3" {{ $user->level == 3 ? 'selected' : '' }}>Khách Hàng</option>
                                <option value="2" {{ $user->level == 2 ? 'selected' : '' }}>Kỹ Thuật</option>
                                <option value="1" {{ $user->level == 1 ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Địa chỉ</label>
                        <input type="text" name="address" value="{{ $user->address }}"
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                            <i class="fa-solid fa-floppy-disk text-xs"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.user.list') }}"
                            class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                            <i class="fa-solid fa-xmark text-xs"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- User card --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <div class="text-center mb-5">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3 text-xl font-bold
                        {{ $user->level == 1 ? 'bg-red-100 text-red-700' : ($user->level == 2 ? 'bg-purple-100 text-purple-700' : 'bg-slate-200 text-slate-600') }}">
                        {{ strtoupper(substr($user->full_name, 0, 1)) }}
                    </div>
                    <p class="font-bold text-slate-900">{{ $user->full_name }}</p>
                    <p class="text-xs text-slate-400 mt-0.5 truncate px-2">{{ $user->email }}</p>
                    <div class="mt-2">
                        @if($user->level == 1)
                            <span class="text-xs bg-red-100 text-red-700 border border-red-200 px-2.5 py-1 rounded-full font-bold">Admin</span>
                        @elseif($user->level == 2)
                            <span class="text-xs bg-purple-100 text-purple-700 border border-purple-200 px-2.5 py-1 rounded-full font-bold">Kỹ Thuật</span>
                        @else
                            <span class="text-xs bg-slate-100 text-slate-600 border border-slate-200 px-2.5 py-1 rounded-full font-bold">Khách Hàng</span>
                        @endif
                    </div>
                </div>
                <div class="border-t border-slate-100 pt-4 space-y-2 text-sm">
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-500">ID</span>
                        <span class="font-mono font-bold text-slate-800">#{{ $user->id }}</span>
                    </div>
                    <div class="flex justify-between py-1.5">
                        <span class="text-slate-500">Ngày tạo</span>
                        <span class="font-semibold text-slate-800">
                            {{ $user->created_at ? $user->created_at->format('d/m/Y') : '—' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
