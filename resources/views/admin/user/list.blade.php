@extends('admin.master')
@section('page-title', 'Người dùng')
@section('content')

<div class="space-y-5">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Người dùng</h1>
            <p class="text-slate-500 text-sm mt-0.5">Quản lý tài khoản người dùng trong hệ thống</p>
        </div>
        <a href="{{ route('admin.user.add') }}"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm flex-shrink-0">
            <i class="fa-solid fa-plus text-xs"></i> Thêm người dùng
        </a>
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
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between gap-3">
            <h2 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-users text-purple-500"></i> Danh sách người dùng
            </h2>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">{{ count($users) }} người dùng</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left w-16">ID</th>
                        <th class="px-5 py-3 text-left">Người dùng</th>
                        <th class="px-5 py-3 text-left w-36">Điện thoại</th>
                        <th class="px-5 py-3 text-center w-28">Vai trò</th>
                        <th class="px-5 py-3 text-center w-36">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $u)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5 font-mono text-xs text-slate-400 font-semibold">#{{ $u->id }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 font-bold text-sm
                                    {{ $u->level == 1 ? 'bg-red-100 text-red-700' : ($u->level == 2 ? 'bg-purple-100 text-purple-700' : 'bg-slate-200 text-slate-600') }}">
                                    {{ strtoupper(substr($u->full_name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900 leading-tight">{{ $u->full_name }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $u->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600 font-medium">{{ $u->phone ?: '—' }}</td>
                        <td class="px-5 py-3.5 text-center">
                            @if($u->level == 1)
                                <span class="text-xs bg-red-100 text-red-700 border border-red-200 px-2.5 py-1 rounded-full font-bold">Admin</span>
                            @elseif($u->level == 2)
                                <span class="text-xs bg-purple-100 text-purple-700 border border-purple-200 px-2.5 py-1 rounded-full font-bold">Kỹ Thuật</span>
                            @else
                                <span class="text-xs bg-slate-100 text-slate-600 border border-slate-200 px-2.5 py-1 rounded-full font-bold">Khách Hàng</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.user.edit', $u->id) }}"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 px-2.5 py-1.5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-pen-to-square text-[11px]"></i> Sửa
                                </a>
                                <a href="{{ route('admin.user.delete', $u->id) }}"
                                    onclick="return confirm('Xóa người dùng {{ $u->full_name }}?')"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 px-2.5 py-1.5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-trash text-[11px]"></i> Xóa
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-16 text-center">
                            <i class="fa-solid fa-users text-4xl text-slate-200 mb-3 block"></i>
                            <p class="text-slate-400 font-medium">Chưa có người dùng nào</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
