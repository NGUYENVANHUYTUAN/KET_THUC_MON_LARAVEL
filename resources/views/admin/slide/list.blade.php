@extends('admin.master')
@section('page-title', 'Slide')
@section('content')

<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Slide</h1>
            <p class="text-slate-600 text-sm mt-1">Quản lý banner slide hiển thị trên trang chủ</p>
        </div>
        <a href="{{ route('admin.slide.add') }}"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors shadow-sm">
            <i class="fa-solid fa-plus"></i> Thêm slide
        </a>
    </div>

    {{-- Alert --}}
    @if(Session::has('thongbao'))
        <div class="bg-green-50 border border-green-300 text-green-800 rounded-lg px-4 py-3 flex items-center gap-2 text-sm font-medium">
            <i class="fa-solid fa-circle-check text-green-600"></i>
            {{ Session::get('thongbao') }}
        </div>
    @endif

    {{-- Table Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-images text-blue-600"></i>
                Danh sách Slide
            </h2>
            <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">{{ count($slides) }} slide</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200">
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">Hình ảnh</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">Link</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-slate-700 uppercase tracking-wider">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($slides as $s)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-slate-500 font-mono text-xs font-semibold">#{{ $s->id }}</td>
                        <td class="px-6 py-4">
                            @if($s->image)
                                <img src="/source/image/slide/{{ $s->image }}" alt="Slide"
                                    class="h-20 w-48 object-cover rounded-lg border border-slate-200 shadow-sm">
                            @else
                                <div class="h-20 w-48 bg-slate-100 rounded-lg flex items-center justify-center border border-dashed border-slate-300">
                                    <i class="fa-solid fa-image text-slate-400"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-700 font-medium truncate max-w-xs">
                            {{ $s->link ?: '—' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.slide.edit', $s->id) }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 hover:text-blue-900 bg-blue-100 hover:bg-blue-200 px-3 py-1.5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                                </a>
                                <a href="{{ route('admin.slide.delete', $s->id) }}"
                                    onclick="return confirm('Bạn có chắc muốn xóa slide này?')"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-700 hover:text-red-900 bg-red-100 hover:bg-red-200 px-3 py-1.5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-trash"></i> Xóa
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-500 font-medium">
                            <i class="fa-solid fa-image text-3xl mb-3 block text-slate-400"></i>
                            Chưa có slide nào
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
