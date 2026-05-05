@extends('admin.master')
@section('page-title', 'Sản phẩm')
@section('content')

<div class="space-y-5">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Sản phẩm</h1>
            <p class="text-slate-500 text-sm mt-0.5">Quản lý tất cả sản phẩm trong hệ thống</p>
        </div>
        <a href="{{ route('admin.product.add') }}"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm flex-shrink-0">
            <i class="fa-solid fa-plus text-xs"></i> Thêm sản phẩm
        </a>
    </div>

    {{-- Alert --}}
    @if(Session::has('thongbao'))
        <div class="flex items-center gap-2.5 bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm font-medium">
            <i class="fa-solid fa-circle-check text-green-500 flex-shrink-0"></i>
            {{ Session::get('thongbao') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between gap-3">
            <h2 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-box text-green-500"></i> Danh sách sản phẩm
            </h2>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">{{ count($products) }} sản phẩm</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left w-16">ID</th>
                        <th class="px-5 py-3 text-left">Sản phẩm</th>
                        <th class="px-5 py-3 text-left w-36">Danh mục</th>
                        <th class="px-5 py-3 text-right w-32">Giá gốc</th>
                        <th class="px-5 py-3 text-right w-32">Giá KM</th>
                        <th class="px-5 py-3 text-center w-36">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $p)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5 font-mono text-xs text-slate-400 font-semibold">#{{ $p->id }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                @if($p->image)
                                    <img src="/source/image/product/{{ $p->image }}"
                                        class="w-10 h-10 object-cover rounded-lg border border-slate-200 flex-shrink-0">
                                @else
                                    <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-image text-slate-300 text-xs"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold text-slate-900 leading-tight">{{ $p->name }}</p>
                                    @if($p->new)
                                        <span class="inline-block text-[10px] bg-emerald-100 text-emerald-700 px-1.5 py-0.5 rounded font-bold mt-0.5">MỚI</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="text-xs bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-full font-semibold">
                                {{ $p->type_name }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right font-semibold text-slate-800 whitespace-nowrap">
                            {{ number_format($p->unit_price) }}<span class="text-slate-400 font-normal">đ</span>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            @if($p->promotion_price > 0)
                                <span class="font-bold text-red-600">{{ number_format($p->promotion_price) }}đ</span>
                            @else
                                <span class="text-slate-300">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.product.edit', $p->id) }}"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 px-2.5 py-1.5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-pen-to-square text-[11px]"></i> Sửa
                                </a>
                                <a href="{{ route('admin.product.delete', $p->id) }}"
                                    onclick="return confirm('Xóa sản phẩm {{ $p->name }}?')"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 px-2.5 py-1.5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-trash text-[11px]"></i> Xóa
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <i class="fa-solid fa-box text-4xl text-slate-200 mb-3 block"></i>
                            <p class="text-slate-400 font-medium">Chưa có sản phẩm nào</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
