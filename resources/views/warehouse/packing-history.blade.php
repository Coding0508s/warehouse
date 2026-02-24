@extends('layouts.app')

@section('title', '포장 내역 - GrapeSEED Warehouse')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">포장 내역</h1>
    <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">최근 포장 완료 내역입니다.</p>

    <div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="p-6 text-center text-slate-500 dark:text-slate-400">
            <span class="material-icons-outlined text-4xl mb-2">history</span>
            <p>포장 내역이 없습니다.</p>
            <p class="text-sm mt-1">포장 완료 처리된 주문이 여기에 표시됩니다.</p>
        </div>
    </div>
@endsection
