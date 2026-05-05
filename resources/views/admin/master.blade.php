<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Bán Hàng</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .nav-link {
            display: flex; align-items: center; gap: 0.625rem;
            padding: 0.5rem 0.875rem; border-radius: 0.5rem;
            color: #cbd5e1; font-size: 0.8125rem; font-weight: 500;
            transition: background 0.15s, color 0.15s; width: 100%; text-align: left;
        }
        .nav-link:hover { background: #334155; color: #f1f5f9; }
        .nav-link.active { background: #2563eb; color: #ffffff; }
        .submenu { display: none; }
        .submenu.open { display: block; }
        .arrow { transition: transform 0.2s ease; flex-shrink: 0; }
        .arrow.open { transform: rotate(90deg); }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 99px; }
        input, textarea, select { color: #0f172a; }
        input::placeholder, textarea::placeholder { color: #94a3b8; }
    </style>
    @yield('css')
</head>
<body class="bg-slate-100 antialiased">
<div class="flex h-screen overflow-hidden">

    {{-- ═══ SIDEBAR ═══ --}}
    <aside id="sidebar" class="w-60 bg-slate-900 flex flex-col flex-shrink-0 overflow-y-auto z-30">

        {{-- Brand --}}
        <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-700/60">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-store text-white text-xs"></i>
            </div>
            <div class="min-w-0">
                <p class="text-white font-bold text-sm leading-tight truncate">Admin Panel</p>
                <p class="text-slate-400 text-[11px] truncate">Quản trị bán hàng</p>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-3 space-y-0.5 overflow-y-auto">

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high w-4 text-center text-blue-400 text-xs"></i>
                <span>Dashboard</span>
            </a>

            <div class="border-t border-slate-700/40 my-2"></div>

            {{-- Category --}}
            <div>
                <button onclick="toggleMenu('m-cat','a-cat')" class="nav-link justify-between">
                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-tags w-4 text-center text-yellow-400 text-xs"></i>
                        <span>Danh mục</span>
                    </span>
                    <i id="a-cat" class="fa-solid fa-chevron-right arrow text-[10px] text-slate-500"></i>
                </button>
                <div id="m-cat" class="submenu mt-0.5 ml-3 pl-3 border-l border-slate-700 space-y-0.5">
                    <a href="{{ route('admin.getCateList') }}"
                        class="nav-link {{ request()->routeIs('admin.getCateList') ? 'active' : '' }}">
                        <i class="fa-solid fa-list w-4 text-center text-slate-500 text-xs"></i> Danh sách
                    </a>
                    <a href="{{ route('admin.getCateAdd') }}"
                        class="nav-link {{ request()->routeIs('admin.getCateAdd') ? 'active' : '' }}">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-500 text-xs"></i> Thêm mới
                    </a>
                </div>
            </div>

            {{-- Product --}}
            <div>
                <button onclick="toggleMenu('m-pro','a-pro')" class="nav-link justify-between">
                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-box w-4 text-center text-green-400 text-xs"></i>
                        <span>Sản phẩm</span>
                    </span>
                    <i id="a-pro" class="fa-solid fa-chevron-right arrow text-[10px] text-slate-500"></i>
                </button>
                <div id="m-pro" class="submenu mt-0.5 ml-3 pl-3 border-l border-slate-700 space-y-0.5">
                    <a href="{{ route('admin.product.list') }}"
                        class="nav-link {{ request()->routeIs('admin.product.list') ? 'active' : '' }}">
                        <i class="fa-solid fa-list w-4 text-center text-slate-500 text-xs"></i> Danh sách
                    </a>
                    <a href="{{ route('admin.product.add') }}"
                        class="nav-link {{ request()->routeIs('admin.product.add') ? 'active' : '' }}">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-500 text-xs"></i> Thêm mới
                    </a>
                </div>
            </div>

            {{-- Slide --}}
            <div>
                <button onclick="toggleMenu('m-sli','a-sli')" class="nav-link justify-between">
                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-images w-4 text-center text-cyan-400 text-xs"></i>
                        <span>Slide</span>
                    </span>
                    <i id="a-sli" class="fa-solid fa-chevron-right arrow text-[10px] text-slate-500"></i>
                </button>
                <div id="m-sli" class="submenu mt-0.5 ml-3 pl-3 border-l border-slate-700 space-y-0.5">
                    <a href="{{ route('admin.slide.list') }}"
                        class="nav-link {{ request()->routeIs('admin.slide.list') ? 'active' : '' }}">
                        <i class="fa-solid fa-list w-4 text-center text-slate-500 text-xs"></i> Danh sách
                    </a>
                    <a href="{{ route('admin.slide.add') }}"
                        class="nav-link {{ request()->routeIs('admin.slide.add') ? 'active' : '' }}">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-500 text-xs"></i> Thêm mới
                    </a>
                </div>
            </div>

            {{-- User --}}
            <div>
                <button onclick="toggleMenu('m-usr','a-usr')" class="nav-link justify-between">
                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-users w-4 text-center text-purple-400 text-xs"></i>
                        <span>Người dùng</span>
                    </span>
                    <i id="a-usr" class="fa-solid fa-chevron-right arrow text-[10px] text-slate-500"></i>
                </button>
                <div id="m-usr" class="submenu mt-0.5 ml-3 pl-3 border-l border-slate-700 space-y-0.5">
                    <a href="{{ route('admin.user.list') }}"
                        class="nav-link {{ request()->routeIs('admin.user.list') ? 'active' : '' }}">
                        <i class="fa-solid fa-list w-4 text-center text-slate-500 text-xs"></i> Danh sách
                    </a>
                    <a href="{{ route('admin.user.add') }}"
                        class="nav-link {{ request()->routeIs('admin.user.add') ? 'active' : '' }}">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-500 text-xs"></i> Thêm mới
                    </a>
                </div>
            </div>

            {{-- Bill --}}
            <div>
                <button onclick="toggleMenu('m-bil','a-bil')" class="nav-link justify-between">
                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-receipt w-4 text-center text-orange-400 text-xs"></i>
                        <span>Đơn hàng</span>
                    </span>
                    <i id="a-bil" class="fa-solid fa-chevron-right arrow text-[10px] text-slate-500"></i>
                </button>
                <div id="m-bil" class="submenu mt-0.5 ml-3 pl-3 border-l border-slate-700 space-y-0.5">
                    <a href="{{ route('admin.bill.list') }}"
                        class="nav-link {{ request()->routeIs('admin.bill.list') ? 'active' : '' }}">
                        <i class="fa-solid fa-list w-4 text-center text-slate-500 text-xs"></i> Danh sách
                    </a>
                    <a href="{{ route('admin.bill.process') }}"
                        class="nav-link {{ request()->routeIs('admin.bill.process') ? 'active' : '' }}">
                        <i class="fa-solid fa-gears w-4 text-center text-slate-500 text-xs"></i> Xử lý đơn
                    </a>
                </div>
            </div>

            {{-- Coupon --}}
            <div>
                <button onclick="toggleMenu('m-cou','a-cou')" class="nav-link justify-between">
                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-ticket w-4 text-center text-pink-400 text-xs"></i>
                        <span>Mã giảm giá</span>
                    </span>
                    <i id="a-cou" class="fa-solid fa-chevron-right arrow text-[10px] text-slate-500"></i>
                </button>
                <div id="m-cou" class="submenu mt-0.5 ml-3 pl-3 border-l border-slate-700 space-y-0.5">
                    <a href="{{ route('admin.coupon.list') }}"
                        class="nav-link {{ request()->routeIs('admin.coupon.list') ? 'active' : '' }}">
                        <i class="fa-solid fa-list w-4 text-center text-slate-500 text-xs"></i> Danh sách
                    </a>
                    <a href="{{ route('admin.coupon.add') }}"
                        class="nav-link {{ request()->routeIs('admin.coupon.add') ? 'active' : '' }}">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-500 text-xs"></i> Thêm mới
                    </a>
                </div>
            </div>

            {{-- Contact --}}
            <a href="{{ route('admin.contact.list') }}"
                class="nav-link {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope w-4 text-center text-sky-400 text-xs"></i>
                <span>Liên hệ</span>
            </a>

            <div class="border-t border-slate-700/40 my-2"></div>

            {{-- Store link --}}
            <a href="{{ route('banhang.index') }}" target="_blank" class="nav-link">
                <i class="fa-solid fa-arrow-up-right-from-square w-4 text-center text-emerald-400 text-xs"></i>
                <span>Xem trang bán hàng</span>
            </a>

            {{-- Logout --}}
            <a href="{{ route('admin.getLogout') }}"
                class="nav-link" style="color:#fca5a5"
                onmouseover="this.style.background='rgba(127,29,29,0.3)';this.style.color='#fca5a5'"
                onmouseout="this.style.background='';this.style.color='#fca5a5'">
                <i class="fa-solid fa-right-from-bracket w-4 text-center text-red-400 text-xs"></i>
                <span>Đăng xuất</span>
            </a>
        </nav>

        {{-- User footer --}}
        <div class="px-4 py-3 border-t border-slate-700/60 flex items-center gap-3">
            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0 text-white text-xs font-bold">
                {{ strtoupper(substr(Auth::user()->full_name ?? 'A', 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white text-xs font-semibold truncate">{{ Auth::user()->full_name ?? 'Admin' }}</p>
                <p class="text-slate-400 text-[11px] truncate">{{ Auth::user()->email ?? '' }}</p>
            </div>
        </div>
    </aside>

    {{-- ═══ MAIN ═══ --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        {{-- Topbar --}}
        <header class="bg-white border-b border-slate-200 px-5 h-14 flex items-center justify-between flex-shrink-0 gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button onclick="toggleSidebar()"
                    class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition-colors flex-shrink-0">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <nav class="hidden sm:flex items-center gap-1.5 text-sm min-w-0">
                    <span class="text-slate-400">Admin</span>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
                    <span class="text-slate-800 font-semibold truncate">@yield('page-title', 'Tổng quan')</span>
                </nav>
            </div>

            <div class="flex items-center gap-2 flex-shrink-0">
                <div class="relative group">
                    <button class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                        <div class="w-7 h-7 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                            {{ strtoupper(substr(Auth::user()->full_name ?? 'A', 0, 1)) }}
                        </div>
                        <span class="hidden lg:block text-sm font-semibold text-slate-700 max-w-[120px] truncate">
                            {{ Auth::user()->full_name ?? 'Admin' }}
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                    </button>
                    <div class="absolute right-0 top-full mt-1 w-44 bg-white rounded-xl shadow-xl border border-slate-200 py-1 invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-all duration-150 z-50">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-xs font-bold text-slate-800 truncate">{{ Auth::user()->full_name ?? 'Admin' }}</p>
                            <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email ?? '' }}</p>
                        </div>
                        <a href="{{ route('admin.getLogout') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 font-medium mt-1">
                            <i class="fa-solid fa-right-from-bracket text-xs"></i> Đăng xuất
                        </a>
                    </div>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 overflow-y-auto p-5 lg:p-6">
            @yield('content')
        </main>
    </div>
</div>

<script>
function toggleMenu(menuId, arrowId) {
    document.getElementById(menuId).classList.toggle('open');
    document.getElementById(arrowId).classList.toggle('open');
}
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('hidden');
}
document.addEventListener('DOMContentLoaded', function () {
    const path = window.location.pathname;
    const map = {
        '/admin/category': ['m-cat', 'a-cat'],
        '/admin/product':  ['m-pro', 'a-pro'],
        '/admin/slide':    ['m-sli', 'a-sli'],
        '/admin/user':     ['m-usr', 'a-usr'],
        '/admin/bill':     ['m-bil', 'a-bil'],
        '/admin/coupon':   ['m-cou', 'a-cou'],
    };
    for (const [prefix, [mId, aId]] of Object.entries(map)) {
        if (path.startsWith(prefix)) {
            document.getElementById(mId).classList.add('open');
            document.getElementById(aId).classList.add('open');
        }
    }
});
</script>
@yield('script')
</body>
</html>
