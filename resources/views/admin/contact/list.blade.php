@extends('admin.master')
@section('page-title', 'Liên hệ')
@section('content')

<div class="space-y-5">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Liên hệ</h1>
            <p class="text-slate-500 text-sm mt-0.5">Quản lý các tin nhắn liên hệ từ khách hàng</p>
        </div>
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

        {{-- Card header --}}
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between gap-3">
            <h2 class="font-bold text-slate-800 flex items-center gap-2 text-sm">
                <i class="fa-solid fa-envelope text-blue-500"></i>
                Danh sách liên hệ
            </h2>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">
                {{ count($contacts) }} tin nhắn
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left w-16">ID</th>
                        <th class="px-5 py-3 text-left">Khách hàng</th>
                        <th class="px-5 py-3 text-left">Tiêu đề</th>
                        <th class="px-5 py-3 text-center">Trạng thái</th>
                        <th class="px-5 py-3 text-left">Ngày gửi</th>
                        <th class="px-5 py-3 text-center w-36">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($contacts as $c)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5 font-mono text-xs text-slate-400 font-semibold">#{{ $c->id }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-slate-900 leading-tight">{{ $c->name }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $c->email }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600 text-xs max-w-xs truncate">
                            {{ $c->subject ?? 'Không có tiêu đề' }}
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            @if($c->status == 'responded')
                                <span class="inline-block text-xs bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full font-bold">Đã phản hồi</span>
                            @else
                                <span class="inline-block text-xs bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full font-bold">Chưa phản hồi</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-slate-500 text-xs">
                            {{ $c->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.contact.detail', $c->id) }}"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 px-2.5 py-1.5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-reply text-[11px]"></i> Phản hồi
                                </a>
                                <a href="{{ route('admin.contact.delete', $c->id) }}"
                                    onclick="return confirm('Xóa liên hệ này?')"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 px-2.5 py-1.5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-trash text-[11px]"></i> Xóa
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <i class="fa-solid fa-envelope-open text-4xl text-slate-200 mb-3 block"></i>
                            <p class="text-slate-400 font-medium">Chưa có liên hệ nào</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
