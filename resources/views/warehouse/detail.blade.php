@extends('layouts.app')

@section('title', 'GrapeSEED Warehouse Management - Detail')

@section('content')
    <div class="flex flex-wrap items-center gap-2 mb-4">
        <a class="inline-flex items-center gap-1 text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 transition-colors text-sm font-medium" href="{{ route('warehouse.institutions') }}">
            <span class="material-icons-outlined text-base">arrow_back_ios</span>
            기관 목록으로 돌아가기
        </a>
        <a class="inline-flex items-center gap-1 text-sm font-medium text-white bg-primary hover:bg-primary/90 px-3 py-2 rounded-lg transition-colors" href="{{ route('warehouse.order-statement', $institution['id']) }}" target="_blank" rel="noopener">
            <span class="material-icons-outlined text-base">print</span>
            교재주문내역서 인쇄
        </a>
    </div>

    {{-- 기관 헤더 카드 --}}
    <div class="bg-header-dark text-white rounded-xl p-6 flex justify-between items-center shadow-lg relative overflow-hidden">
        <div class="flex items-center gap-6 z-10">
            <div class="w-16 h-16 bg-primary rounded-xl flex items-center justify-center shadow-lg">
                <span class="material-icons-outlined text-4xl text-white">apartment</span>
            </div>
            <div>
                <h2 class="text-2xl font-bold">{{ $institution['name'] }}</h2>
                <p class="text-slate-400 mt-1 font-mono tracking-wider">{{ $institution['code'] }}</p>
            </div>
        </div>
        <div class="text-right z-10">
            <p class="text-slate-400 text-sm mb-1">포장 대기</p>
            <div class="flex items-end justify-end gap-1">
                <span class="text-4xl font-bold text-primary">{{ $totalQuantity }}</span>
                <span class="text-lg text-slate-300 pb-1">{{ isset($isSetOrder) && $isSetOrder ? '세트' : '개' }}</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            {{-- 제품 목록 테이블 --}}
            <div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="p-5 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                            <span class="material-icons-outlined text-lg">inventory_2</span>
                        </div>
                        <h3 class="font-bold text-lg">제품 목록</h3>
                    </div>
                    <span class="text-sm font-bold text-primary bg-orange-50 dark:bg-orange-900/20 px-3 py-1 rounded-full">{{ count($products) }}종 / {{ $totalQuantity }}{{ isset($isSetOrder) && $isSetOrder ? '세트' : '개' }}</span>
                </div>
                <div class="grid grid-cols-12 gap-4 px-6 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 border-b border-slate-100 dark:border-slate-700">
                    <div class="col-span-1 text-center">#</div>
                    <div class="col-span-3">품목코드</div>
                    <div class="col-span-4">품목명</div>
                    <div class="col-span-2 text-center">{{ isset($isSetOrder) && $isSetOrder ? '세트 수량' : '수량' }}</div>
                    <div class="col-span-2 text-center">박스번호 <span class="text-red-500">*</span></div>
                </div>
                @foreach($products as $index => $product)
                <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center border-b border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="col-span-1 text-center text-slate-400">{{ $index + 1 }}</div>
                    <div class="col-span-3">
                        <span class="bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs px-2 py-1 rounded font-mono">{{ $product['code'] }}</span>
                    </div>
                    <div class="col-span-4 font-medium">{{ $product['name'] }}</div>
                    <div class="col-span-2 text-center font-bold text-primary text-lg">{{ $product['quantity'] }}</div>
                    <div class="col-span-2 text-center">
                        <button type="button" class="w-full border border-slate-200 dark:border-slate-600 text-slate-500 dark:text-slate-400 text-sm py-1.5 rounded hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">번호 입력</button>
                    </div>
                </div>
                @endforeach
                <div class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center">
                    <div class="text-right w-full flex justify-end items-center gap-8">
                        <span class="font-bold text-lg">합계</span>
                        <span class="text-2xl font-bold text-primary">{{ $totalQuantity }}{{ isset($isSetOrder) && $isSetOrder ? '세트' : '개' }}</span>
                    </div>
                </div>
            </div>

            {{-- 박스 계산 결과: 드롭다운 스타일 (접기/펼치기) --}}
            <div class="bg-card-light dark:bg-card-dark rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                <details class="group" open>
                    <summary class="p-4 border-b border-slate-200 dark:border-slate-700 list-none cursor-pointer flex items-center gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <span class="material-icons-outlined text-slate-400 group-open:rotate-180 transition-transform select-none">expand_more</span>
                        <div>
                            <h3 class="font-bold text-slate-800 dark:text-white">박스 계산 결과 (세트별)</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Unit 1~2: SB만 / Unit 3~10: SB·WT / 11~15: +RD / 16~20: +RD1·RD2 / 21~40: +RD</p>
                        </div>
                    </summary>
                <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @forelse($boxSummaryBySet as $setLabel => $items)
                    @php
                        $setQty = $items[0]['total'] ?? 0;
                        $setLabelPart = str_replace(' Set', ' Student Set', $setLabel);
                    @endphp
                    <button type="button" class="box-card-trigger text-left border border-slate-200 dark:border-slate-600 rounded-lg p-3 min-w-0 flex flex-col cursor-pointer hover:border-primary/50 hover:shadow-md transition-all focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:focus:ring-offset-background-dark overflow-x-auto" data-modal-index="{{ $loop->index }}">
                        <div class="font-semibold text-slate-800 dark:text-white mb-1.5 text-sm leading-tight whitespace-nowrap">
                            {{ $setLabelPart }}<span class="text-primary font-bold ml-2">{{ $setQty }} set</span>
                        </div>
                        <ul class="space-y-1 text-sm leading-tight min-w-max">
                            @foreach($items as $item)
                            <li class="flex justify-start items-center gap-2 flex-nowrap whitespace-nowrap">
                                <span class="text-slate-600 dark:text-slate-300 shrink-0">
                                    {{ $item['short_label'] ?? $item['component_label'] ?? '' }}
                                    <span class="text-slate-400 dark:text-slate-500 text-xs ml-1">(1박스/{{ $item['items_per_box'] ?? '-' }}권)</span>
                                </span>
                                @if(($item['loose'] ?? 0) > 0)
                                    <span class="font-medium text-primary shrink-0">{{ $item['full_boxes'] }}박스 + 낱권 {{ $item['loose'] }}권</span>
                                @else
                                    <span class="font-medium text-primary shrink-0">{{ $item['total_boxes'] }}박스</span>
                                @endif
                            </li>
                            @endforeach
                        </ul>
                    </button>
                    @empty
                    <p class="text-slate-500 dark:text-slate-400 text-sm col-span-full">계산할 품목이 없습니다.</p>
                    @endforelse
                </div>
                {{-- 모달용 숨김 콘텐츠 (그리드 밖에 배치) --}}
                <div class="hidden" id="box-modal-contents">
                    @foreach($boxSummaryBySet ?? [] as $setLabel => $items)
                    @php
                        $setQty = $items[0]['total'] ?? 0;
                        $setLabelPart = str_replace(' Set', ' Student Set', $setLabel);
                    @endphp
                    <div id="box-modal-content-{{ $loop->index }}" data-modal-title="{{ $setLabelPart }} {{ $setQty }} set">
                        <div class="space-y-4">
                            <p class="text-sm text-slate-600 dark:text-slate-400">세트 수량 <span class="font-bold text-primary">{{ $setQty }}</span>개 기준, 품목별 박스당 수량으로 나눈 계산 결과입니다.</p>
                            <ul class="space-y-3 text-sm">
                                @foreach($items as $item)
                                @php
                                    $perBox = (int)($item['items_per_box'] ?? 0);
                                    $total = (int)($item['total'] ?? 0);
                                    $full = $perBox > 0 ? (int)floor($total / $perBox) : 0;
                                    $loose = $perBox > 0 ? $total % $perBox : 0;
                                @endphp
                                <li class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 flex flex-wrap items-baseline gap-x-2 gap-y-1">
                                    <span class="font-semibold text-slate-800 dark:text-white">{{ $item['short_label'] ?? $item['component_label'] ?? '' }} (1박스/{{ $perBox }}권)</span>
                                    <span class="text-slate-600 dark:text-slate-400">
                                        {{ $total }} ÷ {{ $perBox }} = <span class="font-medium text-primary">{{ $full }}박스</span> + 낱권 <span class="font-medium text-primary">{{ $loose }}권</span>
                                    </span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endforeach
                </div>
                </details>
            </div>

            {{-- 박스 계산 과정 모달 --}}
            <div id="box-calculation-modal" class="fixed inset-0 z-50 hidden" aria-hidden="true">
                <div class="fixed inset-0 bg-black/50" id="box-modal-backdrop"></div>
                <div class="fixed inset-0 flex items-center justify-center p-4 pointer-events-none">
                    <div class="bg-card-light dark:bg-card-dark rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 w-full max-w-lg max-h-[85vh] overflow-hidden pointer-events-auto flex flex-col" role="dialog" aria-modal="true" aria-labelledby="box-modal-title">
                        <div class="p-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between shrink-0">
                            <h4 id="box-modal-title" class="font-bold text-lg text-slate-800 dark:text-white">계산 과정</h4>
                            <button type="button" class="box-modal-close p-1 rounded hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors" aria-label="닫기">
                                <span class="material-icons-outlined text-slate-600 dark:text-slate-300">close</span>
                            </button>
                        </div>
                        <div class="p-4 overflow-y-auto flex-1" id="box-modal-body"></div>
                    </div>
                </div>
            </div>
            <script>
            (function() {
                var modal = document.getElementById('box-calculation-modal');
                var titleEl = document.getElementById('box-modal-title');
                var bodyEl = document.getElementById('box-modal-body');
                var backdrop = document.getElementById('box-modal-backdrop');
                function openModal(index) {
                    var content = document.getElementById('box-modal-content-' + index);
                    if (!content) return;
                    titleEl.textContent = content.getAttribute('data-modal-title') || '계산 과정';
                    bodyEl.innerHTML = content.innerHTML;
                    modal.classList.remove('hidden');
                    modal.setAttribute('aria-hidden', 'false');
                }
                function closeModal() {
                    modal.classList.add('hidden');
                    modal.setAttribute('aria-hidden', 'true');
                }
                document.querySelectorAll('.box-card-trigger').forEach(function(btn) {
                    btn.addEventListener('click', function() { openModal(btn.getAttribute('data-modal-index')); });
                });
                backdrop.addEventListener('click', closeModal);
                document.querySelectorAll('.box-modal-close').forEach(function(btn) {
                    btn.addEventListener('click', closeModal);
                });
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
                });
            })();
            </script>
        </div>

        {{-- 배송 정보 --}}
        <div class="lg:col-span-1">
            <div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 sticky top-6">
                <div class="p-5 border-b border-slate-100 dark:border-slate-700 flex items-center gap-2 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600 dark:text-green-400">
                        <span class="material-icons-outlined text-lg">local_shipping</span>
                    </div>
                    <h3 class="font-bold text-lg">배송 정보</h3>
                </div>
                <div class="p-6 space-y-6">
                    <form action="{{ route('warehouse.complete-packing', $institution['id']) }}" method="POST">
                        @csrf
                        <div>
                            <label class="block text-sm font-bold mb-2">송장번호 <span class="text-red-500">*</span></label>
                            <input name="tracking_number" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-shadow dark:text-white placeholder-slate-400" placeholder="택배 송장번호 입력" type="text" value="{{ old('tracking_number') }}"/>
                            @error('tracking_number')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                            <div class="mt-2 text-xs text-slate-400 flex items-center gap-1">
                                <span>CJ 12자리 / 우체국 13자리 /</span>
                                <a class="text-primary hover:underline font-medium" href="#">퀵배송</a>
                            </div>
                        </div>
                        <div class="h-px bg-slate-100 dark:bg-slate-700 my-4"></div>
                        <div class="bg-slate-50 dark:bg-slate-800/50 rounded-lg p-4 space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500 dark:text-slate-400">기관명</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200 text-right">{{ $institution['name'] }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500 dark:text-slate-400">제품 종류</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200">{{ count($products) }}종</span>
                            </div>
                            <div class="border-t border-dashed border-slate-200 dark:border-slate-600 my-2"></div>
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-slate-600 dark:text-slate-300">총 수량</span>
                                <span class="text-xl font-bold text-primary">{{ $totalQuantity }}개</span>
                            </div>
                        </div>
                        <button type="submit" class="w-full mt-4 bg-accent-green hover:bg-green-600 text-white font-bold py-4 rounded-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                            <span class="material-icons-outlined">check</span>
                            포장 완료
                        </button>
                    </form>
                    <p class="text-xs text-center text-slate-400">
                        포장 완료 시 상태가 '배송중'으로 변경됩니다.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
