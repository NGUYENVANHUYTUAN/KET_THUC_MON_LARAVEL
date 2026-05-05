@extends('admin.master')
@section('page-title', 'Sửa sản phẩm')
@section('content')

<div class="space-y-5">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.product.list') }}"
            class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-slate-800 hover:border-slate-300 transition-colors flex-shrink-0">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900">Sửa sản phẩm</h1>
            <p class="text-slate-500 text-sm mt-0.5">Cập nhật thông tin sản phẩm <span class="font-semibold text-slate-700">#{{ $product->id }}</span></p>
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

    <form action="{{ route('admin.product.edit', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- Left --}}
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h2 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-box text-green-500"></i> Thông tin cơ bản
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Tên sản phẩm <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ $product->name }}"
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
                                    <option value="{{ $t->id }}" {{ $product->id_type == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mô tả</label>
                            <textarea name="description" rows="4"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none">{{ $product->description }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h2 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-tag text-blue-500"></i> Giá & Đơn vị
                    </h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Giá gốc (đ) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="unit_price" value="{{ $product->unit_price }}" min="0"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Giá khuyến mãi (đ)</label>
                            <input type="number" name="promotion_price" value="{{ $product->promotion_price }}" min="0"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Đơn vị</label>
                            <input type="text" name="unit" value="{{ $product->unit }}"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Trạng thái</label>
                            <select name="new"
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="1" {{ $product->new == 1 ? 'selected' : '' }}>Sản phẩm mới</option>
                                <option value="0" {{ $product->new == 0 ? 'selected' : '' }}>Sản phẩm cũ</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right --}}
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                    <h2 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-image text-purple-500"></i> Hình ảnh
                    </h2>
                    <div id="img-preview"
                        class="w-full aspect-square bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl flex flex-col items-center justify-center mb-3 overflow-hidden cursor-pointer"
                        onclick="document.getElementById('img-input').click()">
                        @if($product->image)
                            <img src="/source/image/product/{{ $product->image }}" class="w-full h-full object-cover">
                        @else
                            <i class="fa-solid fa-cloud-arrow-up text-2xl text-slate-300 mb-2"></i>
                            <p class="text-xs text-slate-400 font-medium">Nhấn để thay ảnh</p>
                        @endif
                    </div>
                    <input type="file" name="image" accept="image/*" id="img-input" class="hidden">
                    <p class="text-xs text-slate-400 text-center">Để trống nếu không muốn thay đổi</p>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                    <h3 class="font-bold text-slate-800 text-sm mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-slate-400"></i> Thông tin
                    </h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-500">ID</span>
                            <span class="font-mono font-bold text-slate-800">#{{ $product->id }}</span>
                        </div>
                        <div class="flex justify-between py-1.5">
                            <span class="text-slate-500">Ngày tạo</span>
                            <span class="font-semibold text-slate-800">
                                {{ $product->created_at ? $product->created_at->format('d/m/Y') : '—' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-2.5">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-lg transition-colors shadow-sm">
                        <i class="fa-solid fa-floppy-disk text-xs"></i> Cập nhật
                    </button>
                    <a href="{{ route('admin.product.list') }}"
                        class="w-full flex items-center justify-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold py-2.5 rounded-lg transition-colors">
                        <i class="fa-solid fa-xmark text-xs"></i> Hủy
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

@section('script')
<script>
document.getElementById('img-input').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('img-preview').innerHTML =
            `<img src="${e.target.result}" class="w-full h-full object-cover">`;
    };
    reader.readAsDataURL(file);
});
</script>
@endsection

@endsection
