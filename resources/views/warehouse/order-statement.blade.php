<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>교재주문내역서 - {{ $institution['name'] ?? '' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@300;400;500;700&display=swap" rel="stylesheet"/>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Noto Sans KR', sans-serif; font-size: 12px; color: #1e293b; margin: 0; padding: 24px; max-width: 960px; margin-left: auto; margin-right: auto; }
        @media print {
            @page { size: A4; margin: 8mm; }
            html, body { height: 100%; margin: 0; padding: 0; font-size: 8px; -webkit-print-color-adjust: exact; print-color-adjust: exact; overflow: hidden; }
            .no-print { display: none !important; }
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
            .legend dt { margin-top: 1px; font-size: 7px; }
            .master-table-section-title { font-size: 10px; margin-bottom: 4px; }
        }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; border-bottom: 2px solid #1e293b; padding-bottom: 10px; gap: 24px; }
        .brand { font-weight: 700; font-size: 15px; flex-shrink: 0; }
        .brand-sub { font-size: 9px; color: #64748b; margin-top: 2px; }
        .doc-title { font-size: 18px; font-weight: 700; text-align: right; margin-left: auto; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; background: #f8fafc; }
        .info-table td { padding: 5px 8px; border: 1px solid #cbd5e1; vertical-align: top; }
        .info-table .label { width: 70px; background: #f1f5f9; font-weight: 600; }
        .two-cols { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; }
        .product-col table { width: 100%; border-collapse: collapse; }
        .product-col th, .product-col td { padding: 4px 6px; border: 1px solid #cbd5e1; text-align: left; font-size: 11px; }
        .product-col th { background: #f1f5f9; font-weight: 600; }
        .product-col .qty { text-align: center; }
        .shipping-box { border: 1px solid #cbd5e1; padding: 8px; margin-bottom: 10px; }
        .shipping-box .title { font-weight: 700; margin-bottom: 6px; font-size: 12px; }
        .shipping-box .row { margin-bottom: 2px; }
        .release-row { display: flex; gap: 20px; margin-bottom: 10px; }
        .release-row span { font-weight: 600; }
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
        .master-table td.col-component {
            background: #dcfce7 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-size: 10px;
            white-space: nowrap;
            vertical-align: middle;
            text-align: center;
        }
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
        <a href="{{ route('warehouse.detail', $institution['id']) }}" class="btn-back">← 기관 상세로</a>
    </div>

    <div class="order-statement-content">
    <div class="header">
        <div class="brand">
            GrapeSEED Korea English
            <div class="brand-sub">Excellence for Children Everywhere</div>
        </div>
        <div class="doc-title">교재주문내역서</div>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">주문자</td>
            <td>{{ $institution['name'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">참조</td>
            <td></td>
        </tr>
    </table>

    <div class="master-table-wrap master-table-wrap--blank">
        <table class="master-table">
            <thead>
                <tr>
                    <th class="col-name">품명</th>
                    <th class="col-qty">총 수량</th>
                    <th class="col-component">SB</th>
                    <th class="col-component">WT</th>
                    <th class="col-component">RD/RD1</th>
                    <th class="col-component">RD2</th>
                    <th class="col-component">DVD</th>
                    <th class="col-component">CM</th>
                    <th class="col-inspect">검수</th>
                </tr>
            </thead>
            <tbody>
                @foreach($packingRows as $row)
                <tr>
                    <td class="col-name{{ str_contains($row['품명_원본'] ?? '', 'LittleSEED') ? ' col-name--wrap' : '' }}">{{ $row['품명_원본'] }}</td>
                    <td class="col-qty">{{ $row['총 수량'] }}</td>
                    <td class="{{ !empty($row['green_SB']) ? 'col-component' : '' }}"></td>
                    <td class="{{ !empty($row['green_WT']) ? 'col-component' : '' }}"></td>
                    <td class="{{ !empty($row['green_RD_RD1']) ? 'col-component' : '' }}"></td>
                    <td class="{{ !empty($row['green_RD2']) ? 'col-component' : '' }}"></td>
                    <td class="{{ !empty($row['green_DVD']) ? 'col-component' : '' }}"></td>
                    <td class="{{ !empty($row['green_CM']) ? 'col-component' : '' }}"></td>
                    <td class="col-inspect"><input type="checkbox" class="inspect-checkbox" aria-label="검수"></td>
                </tr>
                @endforeach
                @php $minPackingRows = 10; @endphp
                @for($i = count($packingRows); $i < $minPackingRows; $i++)
                <tr>
                    <td class="col-name">&nbsp;</td>
                    <td></td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                    <td class="col-inspect"><input type="checkbox" class="inspect-checkbox" aria-label="검수"></td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>

    <h3 class="master-table-section-title">포장 품목과 구성품 별 박스 수량</h3>
    <div class="master-table-wrap">
        <table class="master-table">
            <thead>
                <tr>
                    <th class="col-name">품명</th>
                    <th class="col-qty">총 수량</th>
                    <th class="col-component">SB</th>
                    <th class="col-component">WT</th>
                    <th class="col-component">RD/RD1</th>
                    <th class="col-component">RD2</th>
                    <th class="col-component">DVD</th>
                    <th class="col-component">CM</th>
                    <th class="col-inspect">검수</th>
                </tr>
            </thead>
            <tbody>
                @foreach($packingRows as $row)
                <tr>
                    <td class="col-name{{ str_contains($row['품명_원본'] ?? '', 'LittleSEED') ? ' col-name--wrap' : '' }}">{{ $row['품명_원본'] }}</td>
                    <td class="col-qty">{{ $row['총 수량'] }}</td>
                    @if(!empty($row['green_SB']))
                    <td class="col-component{{ ($row['SB_loose'] ?? 0) > 0 ? ' cell-has-loose' : '' }}">
                        <div class="cell-qty-block">
                            <div class="cell-qty-box">
                                @if(($row['SB_boxes'] ?? 0) > 0){{ $row['SB_boxes'] }} Box
                                @elseif(($row['SB_loose'] ?? 0) > 0)<span class="cell-loose-only">Loose</span>
                                @else—@endif
                            </div>
                            <div class="cell-qty-pcs">
                                @if(($row['SB_loose'] ?? 0) > 0)<span class="cell-pcs">({{ $row['SB_loose'] }}권)</span>
                                @else<span class="cell-pcs-empty">&nbsp;</span>@endif
                            </div>
                        </div>
                    </td>
                    @else<td></td>@endif
                    @if(!empty($row['green_WT']))
                    <td class="col-component{{ ($row['WT_loose'] ?? 0) > 0 ? ' cell-has-loose' : '' }}">
                        <div class="cell-qty-block">
                            <div class="cell-qty-box">
                                @if(($row['WT_boxes'] ?? 0) > 0){{ $row['WT_boxes'] }} Box
                                @elseif(($row['WT_loose'] ?? 0) > 0)<span class="cell-loose-only">Loose</span>
                                @else—@endif
                            </div>
                            <div class="cell-qty-pcs">
                                @if(($row['WT_loose'] ?? 0) > 0)<span class="cell-pcs">({{ $row['WT_loose'] }}권)</span>
                                @else<span class="cell-pcs-empty">&nbsp;</span>@endif
                            </div>
                        </div>
                    </td>
                    @else<td></td>@endif
                    @if(!empty($row['green_RD_RD1']))
                    <td class="col-component{{ ($row['RD_RD1_loose'] ?? 0) > 0 ? ' cell-has-loose' : '' }}">
                        <div class="cell-qty-block">
                            <div class="cell-qty-box">
                                @if(($row['RD_RD1_boxes'] ?? 0) > 0){{ $row['RD_RD1_boxes'] }} Box
                                @elseif(($row['RD_RD1_loose'] ?? 0) > 0)<span class="cell-loose-only">Loose</span>
                                @else—@endif
                            </div>
                            <div class="cell-qty-pcs">
                                @if(($row['RD_RD1_loose'] ?? 0) > 0)<span class="cell-pcs">({{ $row['RD_RD1_loose'] }}권)</span>
                                @else<span class="cell-pcs-empty">&nbsp;</span>@endif
                            </div>
                        </div>
                    </td>
                    @else<td></td>@endif
                    @if(!empty($row['green_RD2']))
                    <td class="col-component{{ ($row['RD2_loose'] ?? 0) > 0 ? ' cell-has-loose' : '' }}">
                        <div class="cell-qty-block">
                            <div class="cell-qty-box">
                                @if(($row['RD2_boxes'] ?? 0) > 0){{ $row['RD2_boxes'] }} Box
                                @elseif(($row['RD2_loose'] ?? 0) > 0)<span class="cell-loose-only">Loose</span>
                                @else—@endif
                            </div>
                            <div class="cell-qty-pcs">
                                @if(($row['RD2_loose'] ?? 0) > 0)<span class="cell-pcs">({{ $row['RD2_loose'] }}권)</span>
                                @else<span class="cell-pcs-empty">&nbsp;</span>@endif
                            </div>
                        </div>
                    </td>
                    @else<td></td>@endif
                    @if(!empty($row['green_DVD']))
                    <td class="col-component{{ ($row['DVD_loose'] ?? 0) > 0 ? ' cell-has-loose' : '' }}">
                        <div class="cell-qty-block">
                            <div class="cell-qty-box">
                                @if(($row['DVD_boxes'] ?? 0) > 0){{ $row['DVD_boxes'] }} Box
                                @elseif(($row['DVD_loose'] ?? 0) > 0)<span class="cell-loose-only">Loose</span>
                                @else—@endif
                            </div>
                            <div class="cell-qty-pcs">
                                @if(($row['DVD_loose'] ?? 0) > 0)<span class="cell-pcs">({{ $row['DVD_loose'] }}권)</span>
                                @else<span class="cell-pcs-empty">&nbsp;</span>@endif
                            </div>
                        </div>
                    </td>
                    @else<td></td>@endif
                    @if(!empty($row['green_CM']))
                    <td class="col-component{{ ($row['CM_loose'] ?? 0) > 0 ? ' cell-has-loose' : '' }}">
                        <div class="cell-qty-block">
                            <div class="cell-qty-box">
                                @if(($row['CM_boxes'] ?? 0) > 0){{ $row['CM_boxes'] }} Box
                                @elseif(($row['CM_loose'] ?? 0) > 0)<span class="cell-loose-only">Loose</span>
                                @else—@endif
                            </div>
                            <div class="cell-qty-pcs">
                                @if(($row['CM_loose'] ?? 0) > 0)<span class="cell-pcs">({{ $row['CM_loose'] }}권)</span>
                                @else<span class="cell-pcs-empty">&nbsp;</span>@endif
                            </div>
                        </div>
                    </td>
                    @else<td></td>@endif
                    <td class="col-inspect"><input type="checkbox" class="inspect-checkbox" aria-label="검수"></td>
                </tr>
                @endforeach
                @php $minPackingRows = 10; @endphp
                @for($i = count($packingRows); $i < $minPackingRows; $i++)
                <tr>
                    <td class="col-name">&nbsp;</td>
                    <td></td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                    <td class="col-inspect"><input type="checkbox" class="inspect-checkbox" aria-label="검수"></td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>

    <div class="footer-row">
        <div class="sign">
            <div class="sign-label">점검:</div>
            <div class="sign-line"></div>
        </div>
        <div class="sign">
            <div class="sign-label">포장:</div>
            <div class="sign-line"></div>
        </div>
        <div class="legend">
            <dl>
                <dt>SB = Student Book, Songbook</dt>
                <dt>WT = Writer, RD = Reader</dt>
                <dt>CM = Classroom Material</dt>
            </dl>
        </div>
    </div>
    </div>
</body>
</html>
