@extends('admin.master')
@section('page-title', 'Thêm danh mục')
@section('content')

<div class="space-y-5">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.getCateList') }}"
            class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-slate-800 hover:border-slate-300 transition-colors flex-shrink-0">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900">Thêm danh mục</h1>
            <p class="text-slate-500 text-sm mt-0.5">Tạo danh mục sản phẩm mới</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Form --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h2 class="font-bold text-slate-800 text-sm mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-tag text-yellow-500"></i> Thông tin danh mục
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

                <form action="{{ route('admin.postCateAdd') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Tên danh mục <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Nhập tên danh mục..."
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mô tả</label>
                        <textarea name="description" rows="4" placeholder="Nhập mô tả..."
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Hình ảnh</label>
                        <input type="file" name="image" accept="image/*"
                            class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-slate-300 rounded-lg px-2 py-1.5">
                    </div>
                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                            <i class="fa-solid fa-floppy-disk text-xs"></i> Lưu danh mục
                        </button>
                        <button type="reset"
                            class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                            <i class="fa-solid fa-rotate-left text-xs"></i> Đặt lại
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tips --}}
        <div class="lg:col-span-1">
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
                <h3 class="font-bold text-blue-900 text-sm mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-lightbulb text-blue-500"></i> Hướng dẫn
                </h3>
                <ul class="space-y-2.5 text-xs text-blue-800">
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-dot text-blue-400 mt-0.5 flex-shrink-0"></i>
                        Tên danh mục là bắt buộc và nên ngắn gọn, rõ ràng
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-dot text-blue-400 mt-0.5 flex-shrink-0"></i>
                        Mô tả giúp khách hàng hiểu rõ hơn về danh mục
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-dot text-blue-400 mt-0.5 flex-shrink-0"></i>
                        Hình ảnh nên có tỷ lệ 1:1 để hiển thị đẹp nhất
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection
