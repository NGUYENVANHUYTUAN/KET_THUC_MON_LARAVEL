@extends('admin.master')
@section('page-title', 'Thêm sản phẩm')
@section('content')

<div class="space-y-5">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.product.list') }}"
            class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-slate-800 hover:border-slate-300 transition-colors flex-shrink-0">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900">Thêm sản phẩm</h1>
            <p class="text-slate-500 text-sm mt-0.5">Tạo sản phẩm mới trong hệ thống</p>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm">
            <p class="font-bold mb-1 flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i> Có lỗi xảy ra:
            </p>
            <ul class="list-disc list-inside space-y-0.5 text-red-600">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.product.add') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- Left: main fields --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- Basic info --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h2 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-box text-green-500"></i> Thông tin cơ bản
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Tên sản phẩm <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nhập tên sản phẩm..."
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Danh mục <span class="text-red-500">*</span>
                            </label>
                            <select name="id_type"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                @foreach($types as $t)
                                    <option value="{{ $t->id }}" {{ old('id_type') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mô tả</label>
                            <textarea name="description" rows="4" placeholder="Nhập mô tả sản phẩm..."
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Price & unit --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h2 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-tag text-blue-500"></i> Giá & Đơn vị
                    </h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Giá gốc (đ) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="unit_price" value="{{ old('unit_price') }}" placeholder="0" min="0"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Giá khuyến mãi (đ)</label>
                            <input type="number" name="promotion_price" value="{{ old('promotion_price') }}" placeholder="0" min="0"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Đơn vị</label>
                            <input type="text" name="unit" value="{{ old('unit') }}" placeholder="hộp, cái, kg..."
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Trạng thái</label>
                            <select name="new"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="1">Sản phẩm mới</option>
                                <option value="0">Sản phẩm cũ</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: image + actions --}}
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                    <h2 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-image text-purple-500"></i> Hình ảnh
                    </h2>
                    <div id="img-preview"
                        class="w-full aspect-square bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl flex flex-col items-center justify-center mb-3 overflow-hidden cursor-pointer"
                        onclick="document.getElementById('img-input').click()">
                        <i class="fa-solid fa-cloud-arrow-up text-2xl text-slate-300 mb-2"></i>
                        <p class="text-xs text-slate-400 font-medium">Nhấn để chọn ảnh</p>
                    </div>
                    <input type="file" name="image" accept="image/*" id="img-input" class="hidden">
                    <p class="text-xs text-slate-400 text-center">JPG, PNG, WEBP — tối đa 2MB</p>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-2.5">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-lg transition-colors shadow-sm">
                        <i class="fa-solid fa-floppy-disk text-xs"></i> Lưu sản phẩm
                    </button>
                    <button type="reset" onclick="resetPreview()"
                        class="w-full flex items-center justify-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold py-2.5 rounded-lg transition-colors">
                        <i class="fa-solid fa-rotate-left text-xs"></i> Đặt lại
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@section('script')
<script>
const input = document.getElementById('img-input');
const preview = document.getElementById('img-preview');
const placeholder = preview.innerHTML;
input.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
    };
    reader.readAsDataURL(file);
});
function resetPreview() {
    preview.innerHTML = placeholder;
    input.value = '';
}
</script>
@endsection

@endsection
