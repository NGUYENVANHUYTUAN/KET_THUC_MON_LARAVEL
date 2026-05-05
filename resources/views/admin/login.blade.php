<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        {{-- Logo / Brand --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-2xl shadow-lg mb-4">
                <i class="fa-solid fa-store text-white text-2xl"></i>
            </div>
            <h1 class="text-white text-2xl font-bold">Admin Panel</h1>
            <p class="text-slate-400 text-sm mt-1">Hệ thống quản trị bán hàng</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-slate-900 text-xl font-bold mb-1">Đăng nhập</h2>
            <p class="text-slate-600 text-sm mb-6">Nhập thông tin tài khoản để tiếp tục</p>

            @if(count($errors) > 0)
                <div class="bg-red-50 border border-red-300 text-red-800 rounded-lg px-4 py-3 mb-5 text-sm">
                    <div class="flex items-center gap-2 mb-1">
                        <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                        <span class="font-bold">Có lỗi xảy ra:</span>
                    </div>
                    @foreach($errors->all() as $err)
                        <p class="ml-5 text-red-700">{{ $err }}</p>
                    @endforeach
                </div>
            @endif

            @if(Session::has('thongbao'))
                <div class="bg-red-50 border border-red-300 text-red-800 rounded-lg px-4 py-3 mb-5 text-sm flex items-center gap-2 font-medium">
                    <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                    {{ Session::get('thongbao') }}
                </div>
            @endif

            <form action="{{ route('admin.postLogin') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">Email</label>
                    <div class="relative">
                        <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                        <input type="email" name="email" placeholder="admin@example.com" autofocus
                            class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            value="{{ old('email') }}">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">Mật khẩu</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                        <input type="password" name="password" placeholder="••••••••"
                            class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2 text-sm shadow-sm">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Đăng nhập
                </button>
            </form>
        </div>

        <p class="text-center text-slate-500 text-xs mt-6">
            &copy; {{ date('Y') }} Admin Panel. All rights reserved.
        </p>
    </div>

</body>
</html>
