@extends('admin.master')
@section('page-title', 'Danh mục')
@section('content')

<div class="space-y-5">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Danh mục sản phẩm</h1>
            <p class="text-slate-500 text-sm mt-0.5">Quản lý tất cả danh mục trong hệ thống</p>
        </div>
        <a href="{{ route('admin.getCateAdd') }}"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm flex-shrink-0">
            <i class="fa-solid fa-plus text-xs"></i> Thêm danh mục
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
                <i class="fa-solid fa-tags text-yellow-500"></i> Danh sách danh mục
            </h2>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">{{ count($cates) }} mục</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left w-16">ID</th>
                        <th class="px-5 py-3 text-left">Tên danh mục</th>
                        <th class="px-5 py-3 text-left">Mô tả</th>
                        <th class="px-5 py-3 text-center w-36">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($cates as $cate)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5 font-mono text-xs text-slate-400 font-semibold">#{{ $cate->id }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-yellow-50 border border-yellow-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-tag text-yellow-500 text-xs"></i>
                                </div>
                                <span class="font-semibold text-slate-900">{{ $cate->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-slate-500 max-w-xs">
                            <span class="line-clamp-1">{{ $cate->description ?: '—' }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.getCateEdit', $cate->id) }}"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 px-2.5 py-1.5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-pen-to-square text-[11px]"></i> Sửa
                                </a>
                                <a href="{{ route('admin.getCateDelete', $cate->id) }}"
                                    onclick="return confirm('Xóa danh mục {{ $cate->name }}?')"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 px-2.5 py-1.5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-trash text-[11px]"></i> Xóa
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-16 text-center">
                            <i class="fa-solid fa-tags text-4xl text-slate-200 mb-3 block"></i>
                            <p class="text-slate-400 font-medium">Chưa có danh mục nào</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
