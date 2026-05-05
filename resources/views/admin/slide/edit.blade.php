@extends('admin.master')
@section('page-title', 'Sửa Slide')
@section('content')

<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.slide.list') }}" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-blue-600 hover:border-blue-200 transition-all shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Sửa Slide</h1>
            <p class="text-slate-600 text-sm">Cập nhật thông tin banner #{{ $slide->id }}</p>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.slide.edit', $slide->id) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            
            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700 flex items-center gap-2">
                    <i class="fa-solid fa-image text-blue-500"></i>
                    Hình ảnh hiện tại
                </label>
                <div class="mt-2">
                    <img id="image-current" src="/source/image/slide/{{ $slide->image }}" alt="Slide" class="w-full h-auto max-h-60 object-cover rounded-xl border border-slate-200 shadow-sm" />
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700 flex items-center gap-2">
                    <i class="fa-solid fa-upload text-blue-500"></i>
                    Thay đổi hình ảnh (Để trống nếu giữ nguyên)
                </label>
                <input type="file" name="image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all border border-slate-200 p-2 rounded-xl" onchange="previewImage(this)" />
                <div id="image-preview-container" class="hidden mt-4">
                    <p class="text-xs font-bold text-slate-500 mb-2 uppercase tracking-wider">Xem trước ảnh mới:</p>
                    <img id="image-preview" src="#" alt="Preview" class="w-full h-auto max-h-60 object-cover rounded-xl border border-slate-200 shadow-sm" />
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700 flex items-center gap-2">
                    <i class="fa-solid fa-link text-blue-500"></i>
                    Liên kết (Link)
                </label>
                <input type="text" name="link" value="{{ $slide->link }}" placeholder="Ví dụ: #khuyenmai hoặc https://example.com"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md shadow-blue-100 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-save"></i> Cập nhật slide
                </button>
                <a href="{{ route('admin.slide.list') }}" class="px-6 py-3 rounded-xl border border-slate-200 font-bold text-slate-600 hover:bg-slate-50 transition-all text-center">
                    Hủy
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('image-preview');
        const container = document.getElementById('image-preview-container');
        const current = document.getElementById('image-current');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('hidden');
                current.classList.add('opacity-50');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@endsection
