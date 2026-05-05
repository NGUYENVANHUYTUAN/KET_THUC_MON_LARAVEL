@extends('admin.master')
@section('page-title', 'Xử lý đơn hàng')
@section('content')

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Xử lý đơn hàng</h1>
            <p class="text-slate-600 text-sm mt-1">Danh sách đơn hàng chưa được giao (Mới & Đang chuẩn bị)</p>
        </div>
    </div>

    @if(Session::has('thongbao'))
        <div class="bg-green-50 border border-green-300 text-green-800 rounded-lg px-4 py-3 flex items-center gap-2 text-sm font-medium">
            <i class="fa-solid fa-circle-check text-green-600"></i>
            {{ Session::get('thongbao') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
            <h2 class="font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-orange-600"></i>
                Đang chờ xử lý
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200">
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">Khách hàng</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">Ngày đặt</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-slate-700 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-slate-700 uppercase tracking-wider">Thao tác xử lý</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bills as $b)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-slate-500 font-mono text-xs font-semibold">#{{ $b->id }}</td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $b->full_name }}</p>
                                <p class="text-xs text-slate-500 font-medium">{{ $b->phone }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-700 text-xs font-semibold">{{ $b->date_order }}</td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $statusLabel = [
                                    'new' => ['text' => 'Chờ duyệt', 'class' => 'bg-blue-100 text-blue-800'],
                                    'processing' => ['text' => 'Đang đóng gói', 'class' => 'bg-yellow-100 text-yellow-800']
                                ];
                                $s = $b->status ?? 'new';
                            @endphp
                            <span class="text-xs px-2.5 py-1 rounded-full font-bold {{ $statusLabel[$s]['class'] }}">
                                {{ $statusLabel[$s]['text'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                @if($b->status == 'new')
                                <form action="{{ route('admin.bill.status', $b->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="processing">
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition-colors">
                                        <i class="fa-solid fa-check"></i> Duyệt đơn
                                    </button>
                                </form>
                                @elseif($b->status == 'processing')
                                <form action="{{ route('admin.bill.status', $b->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="shipping">
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition-colors">
                                        <i class="fa-solid fa-truck-fast"></i> Giao hàng
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('admin.bill.detail', $b->id) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-3 py-1.5 rounded-lg transition-colors">
                                    Xem chi tiết
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-500 font-medium font-bold">
                            <i class="fa-solid fa-circle-check text-4xl mb-3 block text-green-400"></i>
                            Đã xử lý xong tất cả đơn hàng!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
