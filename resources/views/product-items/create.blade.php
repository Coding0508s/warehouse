@extends('layouts.app')

@section('title', '품목 등록 - GrapeSEED Warehouse')

@section('content')
    <a href="{{ route('product-items.index') }}" class="inline-flex items-center gap-1 text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 transition-colors text-sm font-medium mb-4">
        <span class="material-icons-outlined text-base">arrow_back_ios</span>
        품목 목록으로
    </a>

    <div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden max-w-2xl">
        <div class="p-5 border-b border-slate-100 dark:border-slate-700 flex items-center gap-2 bg-slate-50/50 dark:bg-slate-800/50">
            <div class="w-8 h-8 rounded-full bg-secondary/20 flex items-center justify-center text-secondary">
                <span class="material-icons-outlined text-lg">add_circle_outline</span>
            </div>
            <h1 class="font-bold text-lg">품목 등록</h1>
        </div>
        <form action="{{ route('product-items.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            <div>
                <label for="code" class="block text-sm font-bold mb-2">품목코드 <span class="text-red-500">*</span></label>
                <input type="text" name="code" id="code" value="{{ old('code') }}" required
                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:text-white"
                    placeholder="예: U01S-SSET-400"/>
                @error('code')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="name" class="block text-sm font-bold mb-2">품목명 <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:text-white"
                    placeholder="예: Unit 1 Student Set"/>
                @error('name')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="product_category_id" class="block text-sm font-bold mb-2">분류 (카테고리) <span class="text-red-500">*</span></label>
                <select name="product_category_id" id="product_category_id" required
                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:text-white">
                    <option value="">선택하세요</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('product_category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('product_category_id')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-slate-400">LS SongBook & GS SB, Writers, Readers, Goods 중 선택.</p>
            </div>
            <div>
                <label for="items_per_box" class="block text-sm font-bold mb-2">박스당 수량 (권/개) <span class="text-red-500">*</span></label>
                <input type="number" name="items_per_box" id="items_per_box" value="{{ old('items_per_box', 20) }}" min="1" max="999" required
                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:text-white"/>
                @error('items_per_box')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-slate-400">한 박스에 들어가는 권수 또는 개수(calculateboxes.html의 quantity와 동일).</p>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-primary hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition-colors">등록</button>
                <a href="{{ route('product-items.index') }}" class="flex-1 bg-slate-200 dark:bg-slate-600 hover:bg-slate-300 dark:hover:bg-slate-500 text-slate-800 dark:text-white font-bold py-3 rounded-lg text-center transition-colors">취소</a>
            </div>
        </form>
    </div>
@endsection
