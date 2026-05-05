@extends('admin.master')
@section('page-title', 'Chi tiết đơn hàng')
@section('content')

<div class="space-y-5">

    {{-- Page Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.bill.list') }}"
            class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-slate-800 hover:border-slate-300 transition-colors flex-shrink-0">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div class="flex-1 min-w-0">
            <h1 class="text-xl font-bold text-slate-900">Chi tiết đơn hàng <span class="text-blue-600">#{{ $bill->id }}</span></h1>
            <p class="text-slate-500 text-sm mt-0.5">Đặt lúc {{ $bill->date_order }}</p>
        </div>
        <a href="{{ route('admin.bill.delete', $bill->id) }}"
            onclick="return confirm('Xóa đơn hàng #{{ $bill->id }}?')"
            class="inline-flex items-center gap-2 bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-sm font-semibold px-3.5 py-2 rounded-lg transition-colors flex-shrink-0">
            <i class="fa-solid fa-trash text-xs"></i> Xóa đơn
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- ── Left: Products ── --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200">
                    <h2 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-box text-blue-500"></i> Sản phẩm đã đặt
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wide">
                                <th class="px-5 py-3 text-left">Sản phẩm</th>
                                <th class="px-5 py-3 text-center w-24">SL</th>
                                <th class="px-5 py-3 text-right w-32">Đơn giá</th>
                                <th class="px-5 py-3 text-right w-32">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($details as $d)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if($d->image)
                                            <img src="/source/image/product/{{ $d->image }}"
                                                class="w-11 h-11 object-cover rounded-lg border border-slate-200 flex-shrink-0">
                                        @else
                                            <div class="w-11 h-11 bg-slate-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-image text-slate-300 text-sm"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-slate-900 leading-tight">{{ $d->product_name }}</p>
                                            <p class="text-xs text-slate-400 mt-0.5">#{{ $d->id_product }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="inline-block bg-slate-100 text-slate-700 text-xs font-bold px-2.5 py-1 rounded-full">
                                        × {{ $d->quantity }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right text-slate-600 font-medium whitespace-nowrap">
                                    {{ number_format($d->unit_price) }}đ
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold text-slate-900 whitespace-nowrap">
                                    {{ number_format($d->unit_price * $d->quantity) }}đ
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2 border-slate-200 bg-slate-50">
                                <td colspan="3" class="px-5 py-4 text-right font-bold text-slate-700">Tổng cộng</td>
                                <td class="px-5 py-4 text-right font-bold text-blue-600 text-base whitespace-nowrap">
                                    {{ number_format($bill->total) }}đ
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- ── Right: Info ── --}}
        <div class="lg:col-span-1 space-y-4">

            {{-- Customer --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-user text-blue-500"></i> Khách hàng
                </h3>
                <div class="space-y-3">
                    @foreach([
                        ['fa-user',         'Họ tên',    $bill->full_name],
                        ['fa-envelope',     'Email',     $bill->email],
                        ['fa-phone',        'Điện thoại',$bill->phone],
                        ['fa-location-dot', 'Địa chỉ',  $bill->address ?: '—'],
                    ] as [$icon, $label, $value])
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 bg-slate-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fa-solid {{ $icon }} text-slate-400 text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] text-slate-400 font-medium uppercase tracking-wide">{{ $label }}</p>
                            <p class="text-sm font-semibold text-slate-900 break-words">{{ $value }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Order summary --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-orange-500"></i> Thông tin đơn
                </h3>
                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Mã đơn</span>
                        <span class="font-mono font-bold text-slate-900">#{{ $bill->id }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Ngày đặt</span>
                        <span class="font-semibold text-slate-900">{{ $bill->date_order }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Thanh toán</span>
                        @if(strtolower($bill->payment) == 'cod')
                            <span class="text-xs bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full font-bold">COD</span>
                        @else
                            <span class="text-xs bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full font-bold">{{ $bill->payment }}</span>
                        @endif
                    </div>
                    @if($bill->note)
                    <div class="pt-2.5 border-t border-slate-100">
                        <p class="text-[11px] text-slate-400 font-medium uppercase tracking-wide mb-1">Ghi chú</p>
                        <p class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-lg p-2.5 leading-relaxed">
                            {{ $bill->note }}
                        </p>
                    </div>
                    @endif
                    <div class="pt-2.5 border-t border-slate-200 flex justify-between items-center">
                        <span class="font-bold text-slate-800">Tổng tiền</span>
                        <span class="font-bold text-blue-600 text-base">{{ number_format($bill->total) }}đ</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
