@extends('admin.master')
@section('page-title', 'Phòng Quản Lý Mã Giảm Giá')
@section('content')

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Mã giảm giá</h1>
            <p class="text-slate-500 text-sm mt-1">Danh sách tất cả các mã giảm giá trong hệ thống</p>
        </div>
        <a href="{{ route('admin.coupon.add') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold transition-all shadow-sm">
            <i class="fa-solid fa-plus text-xs"></i>
            Tạo mã mới
        </a>
    </div>

    @if(Session::has('thongbao'))
    <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-lg flex items-center gap-3">
        <i class="fa-solid fa-circle-check text-emerald-500"></i>
        <span class="text-sm font-medium">{{ Session::get('thongbao') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Mã Code</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Loại</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Giá trị</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Hết hạn</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($coupons as $c)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-sm text-slate-500">#{{ $c->id }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded font-mono font-bold text-sm border border-blue-100">
                                {{ $c->code }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($c->type == 'percentage')
                                <span class="text-xs font-bold text-orange-600 bg-orange-50 px-2 py-1 rounded-full uppercase">Phần trăm</span>
                            @else
                                <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full uppercase">Cố định (đ)</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-slate-700">
                            {{ number_format($c->value) }}{{ $c->type == 'percentage' ? '%' : 'đ' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700">{{ \Carbon\Carbon::parse($c->expires_at)->format('d/m/Y') }}</span>
                                <span class="text-[10px] text-slate-400 font-bold uppercase">{{ \Carbon\Carbon::parse($c->expires_at)->format('H:i') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end items-center gap-2">
                                <a href="{{ route('admin.coupon.delete', $c->id) }}" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa mã này?')"
                                   class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Xóa">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fa-solid fa-ticket text-4xl text-slate-200 mb-3"></i>
                                <p class="text-slate-400 text-sm">Chưa có mã giảm giá nào được tạo</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
