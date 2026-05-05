@extends('admin.master')
@section('page-title', 'Dashboard')
@section('content')

<div class="space-y-8 pb-10">
    {{-- Header Section --}}
    <div class="relative overflow-hidden bg-gradient-to-r from-slate-900 to-slate-800 rounded-3xl p-8 shadow-2xl">
        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
            <div>
                <h1 class="text-3xl font-extrabold text-white tracking-tight">Quản Lý Doanh Thu & Đơn Hàng</h1>
                <p class="text-slate-400 mt-2 text-lg">Hệ thống ghi nhận <span class="text-emerald-400 font-bold">chỉ đơn hàng đã giao</span> mới được tính vào doanh thu thực tế.</p>
                <div class="flex items-center gap-3 mt-4">
                    <button onclick="window.location.reload()" class="flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-xl text-sm font-bold transition-all border border-white/5">
                        <i class="fa-solid fa-rotate"></i> Làm mới
                    </button>
                    <button onclick="exportDashboardData()" class="flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-bold transition-all border border-blue-400/50 shadow-lg shadow-blue-500/20">
                        <i class="fa-solid fa-file-export"></i> Xuất số lượng
                    </button>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/10 text-center min-w-[220px]">
                <p class="text-slate-300 text-xs font-bold uppercase tracking-wider mb-1">Tổng Doanh Thu Thực Thu</p>
                <p class="text-3xl font-black text-emerald-400">{{ number_format($totalRevenue) }}₫</p>
            </div>
        </div>
        {{-- Decorative blobs --}}
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl"></div>
    </div>

    {{-- Top Quick Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-amber-50 rounded-2xl p-4 border border-amber-100 flex items-center gap-3">
            <div class="w-10 h-10 bg-white text-amber-600 rounded-xl flex items-center justify-center text-lg shadow-sm">
                <i class="fa-solid fa-spinner"></i>
            </div>
            <div>
                <p class="text-slate-500 text-[10px] font-bold uppercase">Mới</p>
                <p class="text-xl font-black text-slate-900">{{ $newOrdersCount }}</p>
            </div>
        </div>
        <div class="bg-indigo-50 rounded-2xl p-4 border border-indigo-100 flex items-center gap-3">
            <div class="w-10 h-10 bg-white text-indigo-600 rounded-xl flex items-center justify-center text-lg shadow-sm">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <div>
                <p class="text-slate-500 text-[10px] font-bold uppercase">Chuẩn bị</p>
                <p class="text-xl font-black text-slate-900">{{ $processingOrdersCount }}</p>
            </div>
        </div>
        <div class="bg-sky-50 rounded-2xl p-4 border border-sky-100 flex items-center gap-3">
            <div class="w-10 h-10 bg-white text-sky-600 rounded-xl flex items-center justify-center text-lg shadow-sm">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div>
                <p class="text-slate-500 text-[10px] font-bold uppercase">Đang giao</p>
                <p class="text-xl font-black text-slate-900">{{ $shippingOrdersCount }}</p>
            </div>
        </div>
        <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-100 flex items-center gap-3">
            <div class="w-10 h-10 bg-white text-emerald-600 rounded-xl flex items-center justify-center text-lg shadow-sm">
                <i class="fa-solid fa-check-double"></i>
            </div>
            <div>
                <p class="text-slate-500 text-[10px] font-bold uppercase">Xong</p>
                <p class="text-xl font-black text-slate-900">{{ $completedOrdersCount }}</p>
            </div>
        </div>
        <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 flex items-center gap-3 lg:col-span-1">
            <div class="w-10 h-10 bg-white text-slate-600 rounded-xl flex items-center justify-center text-lg shadow-sm">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <div>
                <p class="text-slate-500 text-[10px] font-bold uppercase">Sản phẩm</p>
                <p class="text-xl font-black text-slate-900">{{ $productCount }}</p>
            </div>
        </div>
    </div>

    {{-- Main Activity Row (3 Columns: New, Processing, Shipping) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Section: New Orders --}}
        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between px-2">
                <h2 class="text-sm font-black text-slate-800 flex items-center gap-2">
                    <span class="w-1.5 h-4 bg-amber-500 rounded-full"></span>
                    Đơn hàng mới
                </h2>
                <a href="{{ route('admin.bill.list') }}" class="text-[10px] font-bold text-amber-600 hover:underline">Tất cả</a>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-50">
                        @forelse($newOrdersList as $order)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-3 py-3">
                                <p class="text-xs font-bold text-slate-800">#{{ $order->id }}</p>
                                <p class="text-[9px] text-slate-400">{{ $order->date_order }}</p>
                            </td>
                            <td class="px-3 py-3 text-xs font-bold text-slate-700">{{ number_format($order->total) }}₫</td>
                            <td class="px-3 py-3 text-right">
                                <form action="{{ route('admin.bill.status', $order->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" 
                                        class="text-[9px] font-bold border rounded-lg px-1.5 py-1 bg-amber-50 border-amber-200 text-amber-700 focus:outline-none cursor-pointer">
                                        <option value="new" selected>Mới</option>
                                        <option value="processing">Chuẩn bị</option>
                                        <option value="shipping">Giao hàng</option>
                                        <option value="completed">Xong</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-3 py-8 text-center text-[10px] text-slate-300 italic">Trống</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Section: Processing Orders --}}
        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between px-2">
                <h2 class="text-sm font-black text-slate-800 flex items-center gap-2">
                    <span class="w-1.5 h-4 bg-indigo-500 rounded-full"></span>
                    Đang chuẩn bị
                </h2>
                <a href="{{ route('admin.bill.list') }}" class="text-[10px] font-bold text-indigo-600 hover:underline">Tất cả</a>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-50">
                        @forelse($processingOrdersList as $order)
                        <tr class="hover:bg-indigo-50/20 transition-colors">
                            <td class="px-3 py-3">
                                <p class="text-xs font-bold text-slate-800">#{{ $order->id }}</p>
                                <p class="text-[9px] text-slate-400">{{ $order->date_order }}</p>
                            </td>
                            <td class="px-3 py-3 text-xs font-bold text-indigo-700">{{ number_format($order->total) }}₫</td>
                            <td class="px-3 py-3 text-right">
                                <form action="{{ route('admin.bill.status', $order->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" 
                                        class="text-[9px] font-bold border rounded-lg px-1.5 py-1 bg-indigo-600 text-white border-indigo-700 cursor-pointer">
                                        <option value="processing" selected>Chuẩn bị</option>
                                        <option value="shipping">Giao hàng</option>
                                        <option value="completed">Xong</option>
                                        <option value="new">Hủy</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-3 py-8 text-center text-[10px] text-slate-300 italic">Trống</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Section: Shipping Orders --}}
        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between px-2">
                <h2 class="text-sm font-black text-slate-800 flex items-center gap-2">
                    <span class="w-1.5 h-4 bg-sky-500 rounded-full"></span>
                    Đang giao hàng
                </h2>
                <a href="{{ route('admin.bill.list') }}" class="text-[10px] font-bold text-sky-600 hover:underline">Tất cả</a>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-50">
                        @forelse($shippingOrdersList as $order)
                        <tr class="hover:bg-sky-50/20 transition-colors">
                            <td class="px-3 py-3">
                                <p class="text-xs font-bold text-slate-800">#{{ $order->id }}</p>
                                <p class="text-[9px] text-slate-400">{{ $order->date_order }}</p>
                            </td>
                            <td class="px-3 py-3 text-xs font-bold text-sky-700">{{ number_format($order->total) }}₫</td>
                            <td class="px-3 py-3 text-right">
                                <form action="{{ route('admin.bill.status', $order->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" 
                                        class="text-[9px] font-bold border rounded-lg px-1.5 py-1 bg-sky-500 text-white border-sky-600 cursor-pointer">
                                        <option value="shipping" selected>Đang giao</option>
                                        <option value="completed">Xong</option>
                                        <option value="processing">Về Chuẩn bị</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-3 py-8 text-center text-[10px] text-slate-300 italic">Trống</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Bottom Row: Completed Orders (Full Width) --}}
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between px-2 border-b border-slate-200 pb-2">
            <h2 class="text-xl font-black text-slate-800 flex items-center gap-2">
                <span class="w-2.5 h-7 bg-emerald-500 rounded-full"></span>
                Lịch sử đơn hàng đã giao thành công
            </h2>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Đã ghi nhận doanh thu</p>
        </div>
        <div class="bg-emerald-50/20 rounded-3xl shadow-sm border border-emerald-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-emerald-50 border-b border-emerald-100">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-emerald-700 uppercase tracking-widest">Mã Đơn</th>
                            <th class="px-6 py-4 text-xs font-bold text-emerald-700 uppercase tracking-widest">Ngày giao</th>
                            <th class="px-6 py-4 text-xs font-bold text-emerald-700 uppercase tracking-widest">Doanh thu</th>
                            <th class="px-6 py-4 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-100">
                        @forelse($completedOrdersList as $order)
                        <tr class="hover:bg-emerald-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-slate-900">#{{ $order->id }} / COD</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500 font-medium">{{ $order->date_order }}</td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-black text-emerald-700">+{{ number_format($order->total) }}₫</p>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <form action="{{ route('admin.bill.status', $order->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" 
                                            class="text-xs font-bold border-2 rounded-xl px-3 py-1.5 bg-white border-emerald-200 text-emerald-700 cursor-pointer">
                                            <option value="completed" selected>Hoàn thành</option>
                                            <option value="shipping">Giao lại</option>
                                        </select>
                                    </form>
                                    <a href="{{ route('admin.bill.detail', $order->id) }}" class="w-10 h-10 inline-flex items-center justify-center bg-white border border-emerald-100 rounded-2xl text-emerald-500 hover:scale-110 transition-all shadow-sm">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-6 py-12 text-center text-sm text-slate-300 italic">Trống</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="px-8 py-4 bg-slate-950 rounded-3xl text-center border border-slate-800 shadow-xl">
        <p class="text-xs text-slate-500 leading-relaxed font-bold uppercase tracking-widest italic flex items-center justify-center gap-3">
            <i class="fa-solid fa-shield-halved text-emerald-500"></i>
            Hệ thống quản lý doanh thu shop Tuân - {{ date('Y') }}
        </p>
    </div>
</div>

<script>
function exportDashboardData() {
    alert("Hệ thống đang khởi tạo dữ liệu xuất báo cáo... Vui lòng đợi trong giây lát.");
    let csvContent = "\uFEFFMã Đơn,Ngày Đặt,Doanh Thu\n";
    @foreach($completedOrdersList as $order)
        csvContent += "{{ $order->id }},{{ $order->date_order }},{{ $order->total }}\n";
    @endforeach
    
    var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    var link = document.createElement("a");
    var url = URL.createObjectURL(blob);
    link.setAttribute("href", url);
    link.setAttribute("download", "bao_cao_doanh_thu_" + new Date().toLocaleDateString() + ".csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

@endsection
