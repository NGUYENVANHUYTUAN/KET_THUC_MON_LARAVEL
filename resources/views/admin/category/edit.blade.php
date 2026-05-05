@extends('admin.master')
@section('page-title', 'Sửa danh mục')
@section('content')

<div class="space-y-5">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.getCateList') }}"
            class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-slate-800 hover:border-slate-300 transition-colors flex-shrink-0">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900">Sửa danh mục</h1>
            <p class="text-slate-500 text-sm mt-0.5">Cập nhật thông tin danh mục <span class="font-semibold text-slate-700">#{{ $cate->id }}</span></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Form --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h2 class="font-bold text-slate-800 text-sm mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square text-blue-500"></i> Chỉnh sửa thông tin
                </h2>

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-5 text-sm">
                        <p class="font-bold mb-1 flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation"></i> Có lỗi xảy ra:
                        </p>
                        <ul class="list-disc list-inside space-y-0.5 text-red-600">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.postCateEdit', $cate->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Tên danh mục <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ $cate->name }}"
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mô tả</label>
                        <textarea name="description" rows="4"
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none">{{ $cate->description }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Hình ảnh</label>
                        @if($cate->image)
                            <div class="mb-3 flex items-center gap-3">
                                <img src="/source/image/product/{{ $cate->image }}"
                                    class="w-16 h-16 object-cover rounded-lg border border-slate-200">
                                <p class="text-xs text-slate-400">Ảnh hiện tại — tải lên ảnh mới để thay thế</p>
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*"
                            class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-slate-300 rounded-lg px-2 py-1.5">
                    </div>
                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                            <i class="fa-solid fa-floppy-disk text-xs"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.getCateList') }}"
                            class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                            <i class="fa-solid fa-xmark text-xs"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Meta --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-slate-400"></i> Thông tin
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-slate-500">ID</span>
                        <span class="font-mono font-bold text-slate-800">#{{ $cate->id }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-slate-500">Ngày tạo</span>
                        <span class="font-semibold text-slate-800">
                            {{ $cate->created_at ? $cate->created_at->format('d/m/Y') : '—' }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-slate-500">Cập nhật</span>
                        <span class="font-semibold text-slate-800">
                            {{ $cate->updated_at ? $cate->updated_at->format('d/m/Y') : '—' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
