@extends('layouts.app')

@section('title', '교재 품목 관리 - GrapeSEED Warehouse')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">교재 품목 관리</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">SB, Writer, Reader, Goods별로 품목을 조회·수정·삭제할 수 있습니다.</p>
        </div>
        <a href="{{ route('product-items.create') }}" class="inline-flex items-center gap-2 bg-primary hover:bg-orange-600 text-white font-bold px-4 py-2.5 rounded-lg shadow transition-colors">
            <span class="material-icons-outlined text-lg">add</span>
            품목 등록
        </a>
    </div>

    <form method="GET" action="{{ route('product-items.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <label for="category" class="text-sm font-medium text-slate-600 dark:text-slate-400">분류 필터</label>
        <select name="category" id="category" onchange="this.form.submit()" class="rounded-lg border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            <option value="">전체</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </form>

    @if(session('success'))
        <div class="mb-4 p-4 bg-accent-green/20 text-green-800 dark:text-green-200 rounded-lg border border-green-200 dark:border-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-slate-700 flex items-center gap-2 bg-slate-50/50 dark:bg-slate-800/50">
            <div class="w-8 h-8 rounded-full bg-secondary/20 flex items-center justify-center text-secondary">
                <span class="material-icons-outlined text-lg">menu_book</span>
            </div>
            <h2 class="font-bold text-lg">품목 목록</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-xs font-semibold text-slate-500 dark:text-slate-400 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                        <th class="px-6 py-3 w-12">#</th>
                        <th class="px-6 py-3">품목코드</th>
                        <th class="px-6 py-3">품목명</th>
                        <th class="px-6 py-3 text-center">박스당 수량</th>
                        <th class="px-6 py-3">분류 (카테고리)</th>
                        <th class="px-6 py-3 text-right w-40">관리</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr class="border-b border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="px-6 py-4 text-slate-400">{{ $items->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 text-sm px-2 py-1 rounded font-mono">{{ $item->code }}</span>
                        </td>
                        <td class="px-6 py-4 font-medium">{{ $item->name }}</td>
                        <td class="px-6 py-4 text-center font-bold text-primary">{{ $item->items_per_box }}</td>
                        <td class="px-6 py-4 text-slate-500 dark:text-slate-400">{{ $item->productCategory?->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-right flex justify-end gap-2">
                            <a href="{{ route('product-items.edit', $item) }}" class="inline-flex items-center gap-1 text-sm text-secondary hover:underline">수정</a>
                            <form action="{{ route('product-items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('이 품목을 삭제할까요?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 dark:text-red-400 hover:underline">삭제</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                            등록된 품목이 없습니다. <a href="{{ route('product-items.create') }}" class="text-primary font-medium hover:underline">품목 등록</a>에서 추가하세요.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700">
            {{ $items->links() }}
        </div>
        @endif
    </div>
@endsection
