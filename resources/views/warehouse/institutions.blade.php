@extends('layouts.app')

@section('title', '포장 대기 목록 - GrapeSEED Warehouse')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">포장 대기 목록</h1>
    <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">CS팀에서 승인된 주문을 확인하고 포장을 진행하세요.</p>

    @if(session('success'))
        <div class="mb-4 p-4 bg-accent-green/20 text-green-800 dark:text-green-200 rounded-lg border border-green-200 dark:border-green-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- 요약 카드 3개 --}}
    <div class="grid gap-4 md:grid-cols-3 mb-6">
        <div class="bg-card-light dark:bg-card-dark rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-slate-500 dark:text-slate-400 text-sm font-medium">대기 기관</span>
                <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                    <span class="material-icons-outlined text-blue-600 dark:text-blue-400 text-xl">apartment</span>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $stats['waiting_institutions'] ?? 0 }}</p>
            <div class="mt-2 h-1.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                <div class="h-full bg-blue-500 rounded-full" style="width: {{ min(100, (($stats['waiting_institutions'] ?? 0) / 10) * 100) }}%"></div>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5">포장 대기중인 기관</p>
        </div>
        <div class="bg-card-light dark:bg-card-dark rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-slate-500 dark:text-slate-400 text-sm font-medium">총 주문건수</span>
                <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                    <span class="material-icons-outlined text-green-600 dark:text-green-400 text-xl">shopping_bag</span>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $stats['total_orders'] ?? 0 }}</p>
            <div class="mt-2 h-1.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                <div class="h-full bg-green-500 rounded-full" style="width: {{ min(100, (($stats['total_orders'] ?? 0) / 20) * 100) }}%"></div>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5">처리 대기중인 주문</p>
        </div>
        <div class="bg-card-light dark:bg-card-dark rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-slate-500 dark:text-slate-400 text-sm font-medium">총 수량</span>
                <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                    <span class="material-icons-outlined text-purple-600 dark:text-purple-400 text-xl">inventory_2</span>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $stats['total_quantity'] ?? 0 }}</p>
            <div class="mt-2 h-1.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                <div class="h-full bg-purple-500 rounded-full" style="width: {{ min(100, (($stats['total_quantity'] ?? 0) / 500) * 100) }}%"></div>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5">포장 대기 교재 수량</p>
        </div>
    </div>

    {{-- 검색 + 정렬 + 교재 주문내역서 --}}
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <input type="text" id="search-institutions" placeholder="기관코드 또는 기관명으로 검색..." class="flex-1 min-w-[200px] px-4 py-2.5 border border-slate-200 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-800 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-primary focus:border-primary">
        <select id="sort-institutions" class="px-4 py-2.5 border border-slate-200 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-primary">
            <option value="qty_desc">물량 많은 순</option>
            <option value="qty_asc">물량 적은 순</option>
            <option value="name">기관명 순</option>
            <option value="code">기관코드 순</option>
        </select>
        <div class="flex items-center gap-2">
            <input type="date" id="filter-date-from" class="px-3 py-2.5 border border-slate-200 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-800 dark:text-white text-sm focus:ring-2 focus:ring-primary focus:border-primary" title="시작일">
            <span class="text-slate-400 dark:text-slate-500 text-sm">~</span>
            <input type="date" id="filter-date-to" class="px-3 py-2.5 border border-slate-200 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-800 dark:text-white text-sm focus:ring-2 focus:ring-primary focus:border-primary" title="종료일">
        </div>
        <button type="button" id="btn-search" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary text-white font-medium rounded-lg hover:bg-primary/90 transition-colors">
            <span class="material-icons-outlined text-lg">search</span>
            검색
        </button>
        <button type="button" id="btn-order-statement" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary text-white font-medium rounded-lg hover:bg-primary/90 transition-colors">
            <span class="material-icons-outlined text-lg">print</span>
            교재 주문내역서
        </button>
    </div>

    {{-- 테이블 --}}
    <div class="bg-card-light dark:bg-card-dark rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 w-12">
                            <input type="checkbox" id="select-all" class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary" aria-label="전체 선택">
                        </th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">기관코드</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">기관명</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">주문건수</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">총 수량</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">최초 주문일</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-right">작업</th>
                    </tr>
                </thead>
                <tbody id="institutions-tbody">
                    @foreach($institutions as $inst)
                    <tr class="inst-row border-b border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors" data-code="{{ $inst['code'] }}" data-name="{{ $inst['name'] }}" data-qty="{{ $inst['total_quantity'] }}" data-date="{{ $inst['order_date'] ?? '' }}">
                        <td class="px-4 py-3">
                            <input type="checkbox" class="inst-check w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary" value="{{ $inst['id'] }}" aria-label="{{ $inst['name'] }} 선택">
                        </td>
                        <td class="px-4 py-3 font-mono text-sm text-slate-700 dark:text-slate-300">{{ $inst['code'] }}</td>
                        <td class="px-4 py-3 font-medium text-slate-800 dark:text-white">{{ $inst['name'] }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-400">{{ $inst['order_count'] }}건</td>
                        <td class="px-4 py-3 font-bold text-primary text-lg">{{ $inst['total_quantity'] }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-400">{{ $inst['order_date'] ?? '-' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('warehouse.detail', $inst['id']) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary/90 transition-colors">
                                포장하기 <span class="material-icons-outlined text-base">chevron_right</span>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        (function () {
            var selectAll = document.getElementById('select-all');
            var checkboxes = document.querySelectorAll('.inst-check');
            var tbody = document.getElementById('institutions-tbody');
            var searchInput = document.getElementById('search-institutions');
            var sortSelect = document.getElementById('sort-institutions');
            var dateFrom = document.getElementById('filter-date-from');
            var dateTo = document.getElementById('filter-date-to');
            var rows = Array.from(document.querySelectorAll('.inst-row'));

            function parseDate(str) {
                if (!str) return null;
                var s = (str + '').replace(/\./g, '-').trim();
                var m = s.match(/^(\d{4})-(\d{1,2})-(\d{1,2})/);
                return m ? new Date(parseInt(m[1], 10), parseInt(m[2], 10) - 1, parseInt(m[3], 10)) : null;
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    checkboxes.forEach(function (cb) {
                        var row = cb.closest('tr');
                        if (row && !row.classList.contains('hidden')) cb.checked = selectAll.checked;
                    });
                });
            }

            function filterAndSort() {
                var q = (searchInput.value || '').trim().toLowerCase();
                var sort = sortSelect.value;
                var from = dateFrom && dateFrom.value ? parseDate(dateFrom.value) : null;
                var to = dateTo && dateTo.value ? parseDate(dateTo.value) : null;
                if (to) to.setHours(23, 59, 59, 999);
                rows.forEach(function (tr) {
                    var code = (tr.dataset.code || '').toLowerCase();
                    var name = (tr.dataset.name || '').toLowerCase();
                    var show = !q || code.indexOf(q) !== -1 || name.indexOf(q) !== -1;
                    if (show && (from || to)) {
                        var rowDate = parseDate(tr.dataset.date || '');
                        if (!rowDate) show = false;
                        else {
                            if (from && rowDate < from) show = false;
                            if (to && rowDate > to) show = false;
                        }
                    }
                    tr.classList.toggle('hidden', !show);
                });
                var visible = rows.filter(function (tr) { return !tr.classList.contains('hidden'); });
                visible.sort(function (a, b) {
                    if (sort === 'qty_desc') return (parseInt(b.dataset.qty, 10) || 0) - (parseInt(a.dataset.qty, 10) || 0);
                    if (sort === 'qty_asc') return (parseInt(a.dataset.qty, 10) || 0) - (parseInt(b.dataset.qty, 10) || 0);
                    if (sort === 'name') return (a.dataset.name || '').localeCompare(b.dataset.name || '');
                    if (sort === 'code') return (a.dataset.code || '').localeCompare(b.dataset.code || '');
                    return 0;
                });
                visible.forEach(function (tr) { tbody.appendChild(tr); });
            }

            document.getElementById('btn-search').addEventListener('click', filterAndSort);
            searchInput.addEventListener('keydown', function (e) { if (e.key === 'Enter') filterAndSort(); });
            sortSelect.addEventListener('change', filterAndSort);
            if (dateFrom) dateFrom.addEventListener('change', filterAndSort);
            if (dateTo) dateTo.addEventListener('change', filterAndSort);

            document.getElementById('btn-order-statement').addEventListener('click', function () {
                var checked = document.querySelectorAll('.inst-check:checked');
                var visibleChecked = Array.from(checked).filter(function (cb) {
                    var row = cb.closest('tr');
                    return row && !row.classList.contains('hidden');
                });
                if (visibleChecked.length === 0) {
                    alert('교재 주문내역서를 인쇄할 기관을 선택해 주세요.');
                    return;
                }
                var ids = visibleChecked.map(function (el) { return el.value; });
                var url = '{{ route("warehouse.order-statements") }}?ids=' + ids.join(',');
                window.open(url, '_blank', 'noopener,noreferrer');
            });
        })();
    </script>
@endsection
