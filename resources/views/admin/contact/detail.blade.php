@extends('admin.master')
@section('page-title', 'Chi tiết liên hệ')
@section('content')

<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Chi tiết liên hệ</h1>
            <p class="text-slate-500 text-sm">Phản hồi tin nhắn từ khách hàng</p>
        </div>
        <a href="{{ route('admin.contact.list') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 bg-white border border-slate-200 px-4 py-2 rounded-lg hover:bg-slate-50 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Contact Info --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 bg-slate-50/50">
                    <h2 class="font-bold text-slate-800 text-sm">Thông tin khách hàng</h2>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Họ tên</label>
                        <p class="text-sm font-semibold text-slate-900">{{ $contact->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Email</label>
                        <p class="text-sm font-semibold text-blue-600">{{ $contact->email }}</p>
                    </div>
                    <div>
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Ngày gửi</label>
                        <p class="text-sm font-medium text-slate-700">{{ $contact->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Trạng thái</label>
                        @if($contact->status == 'responded')
                            <span class="inline-flex items-center gap-1 text-[11px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-bold">Đã phản hồi</span>
                        @else
                            <span class="inline-flex items-center gap-1 text-[11px] bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full font-bold">Chưa phản hồi</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Message & Reply --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Original Message --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 bg-slate-50/50 flex justify-between items-center">
                    <h2 class="font-bold text-slate-800 text-sm">Nội dung tin nhắn</h2>
                    <span class="text-xs text-slate-500 font-medium">Tiêu đề: {{ $contact->subject ?? '(Không có)' }}</span>
                </div>
                <div class="p-5">
                    <div class="bg-slate-50 rounded-lg p-4 border border-slate-100 italic text-slate-700 text-sm whitespace-pre-wrap">"{{ $contact->message }}"</div>
                </div>
            </div>

            {{-- Reply Form --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 bg-slate-50/50">
                    <h2 class="font-bold text-slate-800 text-sm">Gửi phản hồi</h2>
                </div>
                <form action="{{ route('admin.contact.reply', $contact->id) }}" method="POST" class="p-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nội dung phản hồi <span class="text-red-500">*</span></label>
                        <textarea name="reply" rows="6" class="w-full text-sm border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition-all placeholder:text-slate-400" 
                            placeholder="Nhập nội dung phản hồi cho khách hàng..." required>{{ $contact->reply }}</textarea>
                        <p class="mt-2 text-xs text-slate-500">Tin nhắn phản hồi sẽ được gửi trực tiếp đến email của khách hàng.</p>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-6 py-2.5 rounded-lg transition-all shadow-sm shadow-blue-200">
                            <i class="fa-solid fa-paper-plane"></i> Gửi phản hồi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
