<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'GrapeSEED Warehouse Management')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@300;400;500;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#FF7F32",
                        secondary: "#6B21A8",
                        "background-light": "#F1F5F9",
                        "background-dark": "#0F172A",
                        "card-light": "#FFFFFF",
                        "card-dark": "#1E293B",
                        "header-dark": "#0F172A",
                        "accent-green": "#22C55E",
                    },
                    fontFamily: {
                        sans: ['Noto Sans KR', 'sans-serif'],
                    },
                    borderRadius: {
                        DEFAULT: "12px",
                    },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Noto Sans KR', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-100 min-h-screen transition-colors duration-200">
    {{-- 네비게이션: 물류센터 공통 상단 --}}
    <nav class="bg-header-dark text-white px-6 py-3 flex justify-between items-center shadow-md">
        <div class="flex items-center gap-4">
            <div class="bg-primary p-2 rounded-lg">
                <span class="material-icons-outlined text-white text-2xl">inventory_2</span>
            </div>
            <div>
                <h1 class="text-lg font-bold leading-tight">물류센터</h1>
                <p class="text-xs text-slate-400 font-light">Warehouse Management</p>
            </div>
        </div>
        <div class="flex items-center gap-6 text-sm">
            <a class="flex items-center gap-2 text-slate-300 hover:text-white transition-colors" href="{{ route('product-items.index') }}">
                <span class="material-icons-outlined text-lg">menu_book</span>
                교재 품목
            </a>
            <a class="flex items-center gap-2 text-slate-300 hover:text-white transition-colors" href="{{ route('warehouse.packing-history') }}">
                <span class="material-icons-outlined text-lg">history</span>
                포장 내역
            </a>
            <a class="flex items-center gap-2 text-slate-300 hover:text-white transition-colors" href="#">
                <span class="material-icons-outlined text-lg">settings</span>
                PIN 설정
            </a>
            <div class="h-6 w-px bg-slate-600 mx-2"></div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center">
                    <span class="material-icons-outlined text-slate-300">person</span>
                </div>
                <span class="font-medium">물류팀</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-primary hover:bg-orange-600 text-white px-4 py-2 rounded font-bold transition-colors">
                    로그아웃
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-6 space-y-6">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
