@extends('admin.master')
@section('page-title', 'Tạo Mã Giảm Giá Mới')
@section('content')

<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.coupon.list') }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-slate-900 transition-colors">
            <i class="fa-solid fa-arrow-left text-sm"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Tạo mã giảm giá</h1>
            <p class="text-slate-500 text-sm mt-1">Điền thông tin bên dưới để phát hành mã mới</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <form action="{{ route('admin.coupon.postAdd') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Code --}}
                <div class="space-y-2 col-span-2">
                    <label class="text-sm font-bold text-slate-700">Mã giảm giá (Code)</label>
                    <input type="text" name="code" required placeholder="VÍ DỤ: KHUYENMAI2026"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all uppercase font-mono font-bold text-blue-700">
                    @error('code')<p class="text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                </div>

                {{-- Type --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Loại giảm giá</label>
                    <select name="type" required 
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all">
                        <option value="percentage">Phần trăm (%)</option>
                        <option value="fixed">Số tiền cố định (đ)</option>
                    </select>
                </div>

                {{-- Value --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Giá trị giảm</label>
                    <input type="number" name="value" required placeholder="Ví dụ: 10 hoặc 50000"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all">
                </div>

                {{-- Expiry --}}
                <div class="space-y-2 col-span-2">
                    <label class="text-sm font-bold text-slate-700">Ngày và giờ kết thúc</label>
                    <div class="relative">
                        <i class="fa-solid fa-calendar-days absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="datetime-local" name="expires_at" required
                            class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all">
                    </div>
                    <p class="text-[11px] text-slate-400">Mã sẽ tự động hết hiệu lực sau thời gian này.</p>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-md active:scale-95">
                    Lưu mã giảm giá
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
