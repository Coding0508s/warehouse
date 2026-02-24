<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>교재주문내역서 ({{ count($statements) }}개 기관)</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@300;400;500;700&display=swap" rel="stylesheet"/>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Noto Sans KR', sans-serif; font-size: 12px; color: #1e293b; margin: 0; padding: 24px; max-width: 960px; margin-left: auto; margin-right: auto; }
        .statement-page { page-break-after: always; padding-bottom: 24px; }
        .statement-page:last-child { page-break-after: auto; }
        @media print {
            @page { size: A4; margin: 8mm; }
            body { padding: 0; margin: 0; font-size: 8px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .statement-page { page-break-after: always; padding: 0; height: 100vh; max-height: 100vh; overflow: hidden; box-sizing: border-box; }
            .statement-page:last-child { page-break-after: auto; }
            .order-statement-content { max-height: 100vh; overflow: hidden; padding: 0; }
            .header { margin-bottom: 4px; padding-bottom: 4px; border-bottom-width: 1px; }
            .brand { font-size: 10px; }
            .brand-sub { font-size: 7px; }
            .doc-title { font-size: 11px; }
            .info-table { margin-bottom: 6px; }
            .info-table td { padding: 2px 4px; font-size: 8px; }
            .info-table .label { width: 48px; }
            .master-table th, .master-table td { padding: 2px 4px; font-size: 7px; }
            .master-table .col-name { width: 20%; max-width: 120px; }
            .master-table td.col-name--wrap { white-space: normal; word-break: break-word; }
            .master-table .col-component { width: 56px; white-space: nowrap; }
            .master-table td.col-component { background: #dcfce7 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; white-space: nowrap; }
            .master-table td.col-component.cell-has-loose { background: #fef9c3 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .master-table tbody tr:nth-child(even) { background: #f8fafc !important; }
            .footer-row { margin-top: 4px; padding-top: 4px; font-size: 7px; }
            .footer-row .sign { width: 70px; }
            .footer-row .sign-line { height: 10px; }
            .legend { font-size: 7px; margin-top: 2px; }
            .legend dt { font-size: 7px; }
            .master-table-section-title { font-size: 10px; margin-bottom: 4px; }
        }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; border-bottom: 2px solid #1e293b; padding-bottom: 10px; gap: 24px; }
        .brand { font-weight: 700; font-size: 15px; flex-shrink: 0; }
        .brand-sub { font-size: 9px; color: #64748b; margin-top: 2px; }
        .doc-title { font-size: 18px; font-weight: 700; text-align: right; margin-left: auto; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; background: #f8fafc; }
        .info-table td { padding: 5px 8px; border: 1px solid #cbd5e1; vertical-align: top; }
        .info-table .label { width: 70px; background: #f1f5f9; font-weight: 600; }
        .master-table-wrap { margin-bottom: 0; }
        .master-table-wrap--blank { margin-bottom: 20px; }
        .master-table-wrap + .master-table-wrap { margin-top: 0; }
        .master-table-section-title { font-weight: 700; font-size: 14px; margin-bottom: 8px; color: #1e293b; }
        .master-table { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 11px; }
        .master-table th, .master-table td { padding: 6px 8px; border: 1px solid #cbd5e1; }
        .master-table th { background: #f1f5f9; font-weight: 600; text-align: center; }
        .master-table .col-name { text-align: left; min-width: 0; width: 22%; max-width: 160px; }
        .master-table td.col-name--wrap { white-space: normal; word-break: break-word; }
        .master-table .col-qty { text-align: center; width: 56px; }
        .master-table .col-component { width: 64px; min-width: 64px; text-align: center; white-space: nowrap; }
        .master-table tbody tr:nth-child(even) { background: #f8fafc; }
        .master-table tbody tr:nth-child(odd) { background: #fff; }
        .master-table td.col-component { background: #dcfce7 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; font-size: 10px; white-space: nowrap; vertical-align: middle; text-align: center; }
        .master-table td.col-component.cell-has-loose { background: #fef9c3 !important; }
        .master-table td.col-component .cell-qty-block { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0; min-height: 2.2em; }
        .master-table td.col-component .cell-qty-box { font-weight: 700; color: #0f172a; font-size: 11px; line-height: 1.3; min-width: 4em; text-align: left; }
        .master-table td.col-component .cell-qty-pcs { font-size: 9px; line-height: 1.2; min-height: 1.2em; min-width: 4em; text-align: left; }
        .master-table td.col-component .cell-pcs { color: #ea580c; font-weight: 500; }
        .master-table td.col-component .cell-pcs-empty { visibility: hidden; font-size: 9px; }
        .master-table td.col-component .cell-loose-only { font-weight: 700; color: #0f172a; }
        .master-table .col-inspect { width: 44px; text-align: center; vertical-align: middle; }
        .master-table .col-inspect .inspect-checkbox { width: 16px; height: 16px; cursor: pointer; accent-color: #1e293b; }
        .footer-row { display: flex; justify-content: space-between; margin-top: 16px; padding-top: 10px; border-top: 1px solid #cbd5e1; }
        .footer-row .sign { width: 100px; }
        .footer-row .sign-label { font-weight: 600; margin-bottom: 2px; font-size: 10px; }
        .footer-row .sign-line { border-bottom: 1px solid #1e293b; height: 18px; }
        .legend { font-size: 9px; color: #64748b; margin-top: 8px; }
        .legend dt { font-weight: 600; margin-top: 2px; }
        .btn-print { display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; background: #FF7F32; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-family: inherit; margin-bottom: 16px; }
        .btn-print:hover { background: #e66d22; }
        .btn-back { display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; background: #64748b; color: #fff; border: none; border-radius: 8px; font-weight: 500; cursor: pointer; font-family: inherit; margin-bottom: 16px; margin-left: 8px; text-decoration: none; }
        .btn-back:hover { background: #475569; color: #fff; }
    </style>
</head>
<body>
    <div class="no-print">
        <button type="button" class="btn-print" onclick="window.print();">🖨️ 인쇄하기</button>
        <a href="{{ route('warehouse.institutions') }}" class="btn-back">← 기관 목록으로</a>
        <p class="text-slate-500 text-sm mt-2">선택한 {{ count($statements) }}개 기관의 주문내역서를 한 번에 인쇄합니다. (기관별로 페이지가 나뉩니다.)</p>
    </div>

    @foreach($statements as $data)
    <div class="statement-page">
        @include('warehouse.partials.order-statement-single', $data)
    </div>
    @endforeach
</body>
</html>
