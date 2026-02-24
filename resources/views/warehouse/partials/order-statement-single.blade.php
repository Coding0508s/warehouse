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
<h3 class="master-table-section-title">아래 초록색 셀에 박스 # 를 입력하세요.</h3>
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

<h3 class="master-table-section-title">포장해야될 품목 및 수량</h3>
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
