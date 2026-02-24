<?php

namespace App\Http\Controllers;

use App\Models\ProductItem;
use Illuminate\Http\Request;

/**
 * 물류센터(웨어하우스) 화면 컨트롤러
 * - 기관 목록, 기관 상세(제품 목록 + 박스 계산 + 배송 정보), 포장 완료 처리
 */
class WarehouseController extends Controller
{
    /** 박스당 기본 수량 (권/개) - 품목별로 다르게 설정 가능 */
    private const DEFAULT_ITEMS_PER_BOX = 20;

    /** 카테고리 slug → 표시 라벨 (SB, Writer, Reader, Goods) */
    private const CATEGORY_LABELS = [
        'littleseed' => 'SB',
        'writers' => 'Writer',
        'readers' => 'Reader',
        'materials' => 'Goods',
    ];

    /**
     * 세트 품목 구성 (Student Set 기준)
     * Unit 1~2: SongBook만 (Writer 없음)
     * Unit 3~10: SB, Writer
     * Unit 11~15: SB, Writer, Reader
     * Unit 16~20: SB, Writer, Reader 1, Reader 2
     * Unit 21~40: SB, Writer, Reader
     */
    /**
     * 세트 구성: 박스 계산용으로 SB, WT(Writer), RD(Reader) 품목 코드 반환.
     * Unit 1~2: SB만 / Unit 3~10: SB+WT / Unit 11~15: SB+WT+RD / Unit 16~20: SB+WT+RD1+RD2 / Unit 21~40: SB+WT+RD
     */
    private function getSetComponents(int $unit): array
    {
        $n = $unit;
        if ($n < 1 || $n > 40) {
            return [];
        }
        $u = str_pad((string) $n, 2, '0', STR_PAD_LEFT);
        if ($n <= 2) {
            return [['code' => "U{$u}S-SB-400", 'label' => 'SB']];
        }
        $components = [
            ['code' => "U{$u}S-SB-400", 'label' => 'SB'],
            ['code' => "U{$u}S-WT-400", 'label' => 'Writer'],
        ];
        if ($n >= 11 && $n <= 15) {
            $components[] = ['code' => "U{$u}S-RD-400", 'label' => 'Reader'];
        } elseif ($n >= 16 && $n <= 20) {
            $components[] = ['code' => "U{$u}S-RD1-400", 'label' => 'Reader 1'];
            $components[] = ['code' => "U{$u}S-RD2-400", 'label' => 'Reader 2'];
        } elseif ($n >= 21 && $n <= 40) {
            $components[] = ['code' => "U{$u}S-RD-400", 'label' => 'Reader'];
        }
        return $components;
    }

    /**
     * 제품 목록 표시용: 기관 세트 주문을 "Unit N Student Set" 한 줄씩만 표시.
     * 각 (unit, set_quantity)당 한 줄, 품목명은 "Unit N Student Set"으로 통일.
     */
    private function buildSetLevelDisplayProducts(array $setOrders): array
    {
        $rows = [];
        foreach ($setOrders as $order) {
            $unit = (int) ($order['unit'] ?? 0);
            $qty = (int) ($order['set_quantity'] ?? 0);
            if ($unit < 1 || $unit > 40 || $qty < 1) {
                continue;
            }
            $u = str_pad((string) $unit, 2, '0', STR_PAD_LEFT);
            $code = "U{$u}S-SB-400";
            $rows[] = ['code' => $code, 'quantity' => $qty];
        }
        $result = [];
        foreach ($rows as $row) {
            $unitNum = preg_match('/U(\d+)S-SB/', $row['code'], $m) ? (int) $m[1] : 0;
            $result[] = [
                'code' => $row['code'],
                'name' => "Unit {$unitNum} Student Set",
                'quantity' => $row['quantity'],
            ];
        }
        return $result;
    }

    /** 세트 주문을 품목별로 전개 (합산하지 않고 각 세트·품목마다 한 줄씩 → 품목별로 각각 계산) */
    private function expandSetOrdersToComponents(array $setOrders): array
    {
        $allCodes = [];
        $rows = [];
        foreach ($setOrders as $order) {
            $unit = (int) ($order['unit'] ?? 0);
            $qty = (int) ($order['set_quantity'] ?? 0);
            if ($unit < 1 || $unit > 40 || $qty < 1) {
                continue;
            }
            $setLabel = 'Unit ' . $unit . ' Set';
            foreach ($this->getSetComponents($unit) as $c) {
                $code = $c['code'];
                $allCodes[$code] = true;
                $rows[] = [
                    'code' => $code,
                    'quantity' => $qty,
                    'set_label' => $setLabel,
                    'component_label' => $this->getComponentLabel($code),
                ];
            }
        }
        $productItems = ProductItem::with('productCategory')->whereIn('code', array_keys($allCodes))->get()->keyBy('code');
        $products = [];
        foreach ($rows as $row) {
            $code = $row['code'];
            $pi = $productItems[$code] ?? null;
            $products[] = [
                'code' => $code,
                'name' => $pi ? $pi->name : $code,
                'quantity' => $row['quantity'],
                'items_per_box' => $pi ? $pi->items_per_box : self::DEFAULT_ITEMS_PER_BOX,
                'component_label' => $row['component_label'],
                'set_label' => $row['set_label'],
            ];
        }
        return $products;
    }

    private function getComponentLabel(string $code): string
    {
        if (str_contains($code, '-SB-')) {
            return 'SB';
        }
        if (str_contains($code, '-WT-')) {
            return 'Writer';
        }
        if (str_contains($code, '-RD1-')) {
            return 'Reader 1';
        }
        if (str_contains($code, '-RD2-')) {
            return 'Reader 2';
        }
        if (str_contains($code, '-RD-')) {
            return 'Reader';
        }
        return '기타';
    }

    /**
     * 기관 목록 페이지 (포장 대기 목록)
     */
    public function institutions()
    {
        $raw = $this->getSampleInstitutions();
        $institutions = [];
        $totalOrders = 0;
        $totalQuantity = 0;
        foreach ($raw as $inst) {
            $orderCount = count($inst['products']);
            $qty = isset($inst['products'][0]['set_quantity'])
                ? array_sum(array_column($inst['products'], 'set_quantity'))
                : 0;
            $lsOrders = $inst['littleseed_orders'] ?? [];
            $orderCount += count($lsOrders);
            foreach ($lsOrders as $o) {
                $qty += (int) ($o['quantity'] ?? 0);
            }
            $totalOrders += $orderCount;
            $totalQuantity += $qty;
            $institutions[] = [
                'id' => $inst['id'],
                'name' => $inst['name'],
                'code' => $inst['code'],
                'order_count' => $orderCount,
                'total_quantity' => $qty,
                'order_date' => $inst['order_date'] ?? '2026-02-19',
            ];
        }
        usort($institutions, fn ($a, $b) => ($b['total_quantity'] <=> $a['total_quantity']));
        $stats = [
            'waiting_institutions' => count($institutions),
            'total_orders' => $totalOrders,
            'total_quantity' => $totalQuantity,
        ];
        return view('warehouse.institutions', compact('institutions', 'stats'));
    }

    /**
     * 기관 상세(물류 상세) 페이지
     * 제품 목록, 박스 계산 요약, 배송 정보
     */
    public function detail(string $id)
    {
        $institutions = $this->getSampleInstitutions();
        $institution = collect($institutions)->firstWhere('id', $id);

        if (!$institution) {
            abort(404, '기관을 찾을 수 없습니다.');
        }

        $rawProducts = $institution['products'];
        $littleseedOrders = $institution['littleseed_orders'] ?? [];
        $littleseedRaw = $this->expandLittleSEEDOrders($littleseedOrders);
        $isSetOrder = !empty($rawProducts) && isset($rawProducts[0]['unit']) && isset($rawProducts[0]['set_quantity']);
        $products = $isSetOrder
            ? $this->expandSetOrdersToComponents($rawProducts)
            : $this->enrichProductsWithItemsPerBox($rawProducts);

        // LittleSEED 그룹 주문 전개: 1&2 50 → LS1 50, LS2 50 … 박스 계산용으로 병합
        if (!empty($littleseedRaw)) {
            $littleseedEnriched = $this->enrichProductsWithItemsPerBox($littleseedRaw);
            foreach ($littleseedEnriched as &$item) {
                $num = preg_match('/LS(\d+)S-SB/', $item['code'] ?? '', $m) ? (int) $m[1] : 0;
                $item['component_label'] = $num ? 'LS' . $num : 'LS';
                $item['set_label'] = $this->getLittleSEEDSetLabel($num);
            }
            $products = array_merge($products, $littleseedEnriched);
        }

        // 제품 목록: 세트 주문이면 세트 단위만 표시. LittleSEED는 그룹 단위(1&2 50) 한 줄씩
        $displayProducts = $isSetOrder
            ? $this->buildSetLevelDisplayProducts($rawProducts)
            : $products;
        if (!empty($littleseedOrders) && $isSetOrder) {
            $orderSort = ['1&2' => 1, '3&4' => 2, '5&6' => 3, '7&8' => 4];
            usort($littleseedOrders, fn ($a, $b) => ($orderSort[$a['group'] ?? ''] ?? 99) <=> ($orderSort[$b['group'] ?? ''] ?? 99));
            $littleseedForDisplay = array_map(fn ($o) => [
                'code' => 'LS' . ($o['group'] ?? ''),
                'name' => 'LittleSEED ' . ($o['group'] ?? ''),
                'quantity' => (int) ($o['quantity'] ?? 0),
                'set_label' => null,
            ], $littleseedOrders);
            $displayProducts = array_merge($displayProducts, $littleseedForDisplay);
        }
        $totalQuantity = array_sum(array_column($displayProducts, 'quantity'));

        // 박스 계산: 세트(Unit N Set) 단위로 그룹 → "Unit N SET 수량 SB/Writer ?박스 + 낱권" 형태로 표시
        $boxSummary = $this->calculateBoxSummary($products);
        $totalBoxes = array_sum(array_column($boxSummary, 'total_boxes'));
        $boxSummaryBySet = $this->groupBoxSummaryBySet($boxSummary);

        return view('warehouse.detail', [
            'institution' => $institution,
            'products' => $displayProducts,
            'totalQuantity' => $totalQuantity,
            'isSetOrder' => $isSetOrder,
            'boxSummaryBySet' => $boxSummaryBySet,
            'totalBoxes' => $totalBoxes,
        ]);
    }

    /**
     * 교재주문내역서 인쇄용 페이지 (기관 1개)
     */
    public function orderStatement(string $id)
    {
        $institutions = $this->getSampleInstitutions();
        $institution = collect($institutions)->firstWhere('id', $id);

        if (!$institution) {
            abort(404, '기관을 찾을 수 없습니다.');
        }

        $data = $this->buildOrderStatementData($institution);
        return view('warehouse.order-statement', $data);
    }

    /**
     * 교재주문내역서 한 번에 인쇄 (선택한 기관 여러 개를 한 문서로)
     */
    public function orderStatements(Request $request)
    {
        $ids = $request->query('ids', '');
        $ids = array_filter(array_map('trim', explode(',', $ids)));
        if (empty($ids)) {
            abort(400, '기관을 선택해 주세요.');
        }

        $institutions = $this->getSampleInstitutions();
        $statements = [];
        foreach ($ids as $id) {
            $institution = collect($institutions)->firstWhere('id', $id);
            if ($institution) {
                $statements[] = $this->buildOrderStatementData($institution);
            }
        }
        if (empty($statements)) {
            abort(404, '선택한 기관을 찾을 수 없습니다.');
        }

        return view('warehouse.order-statements', ['statements' => $statements]);
    }

    /** 기관 하나에 대한 주문내역서 데이터 반환 */
    private function buildOrderStatementData(array $institution): array
    {
        $rawProducts = $institution['products'];
        $littleseedOrders = $institution['littleseed_orders'] ?? [];
        $littleseedRaw = $this->expandLittleSEEDOrders($littleseedOrders);
        $isSetOrder = !empty($rawProducts) && isset($rawProducts[0]['unit']) && isset($rawProducts[0]['set_quantity']);
        $products = $isSetOrder
            ? $this->expandSetOrdersToComponents($rawProducts)
            : $this->enrichProductsWithItemsPerBox($rawProducts);

        if (!empty($littleseedRaw)) {
            $littleseedEnriched = $this->enrichProductsWithItemsPerBox($littleseedRaw);
            foreach ($littleseedEnriched as &$item) {
                $num = preg_match('/LS(\d+)S-SB/', $item['code'] ?? '', $m) ? (int) $m[1] : 0;
                $item['component_label'] = $num ? 'LS' . $num : 'LS';
                $item['set_label'] = $this->getLittleSEEDSetLabel($num);
            }
            $products = array_merge($products, $littleseedEnriched);
        }

        $displayProducts = $isSetOrder
            ? $this->buildSetLevelDisplayProducts($rawProducts)
            : $products;
        if (!empty($littleseedOrders) && $isSetOrder) {
            $orderSort = ['1&2' => 1, '3&4' => 2, '5&6' => 3, '7&8' => 4];
            usort($littleseedOrders, fn ($a, $b) => ($orderSort[$a['group'] ?? ''] ?? 99) <=> ($orderSort[$b['group'] ?? ''] ?? 99));
            $littleseedForDisplay = array_map(fn ($o) => [
                'code' => 'LS' . ($o['group'] ?? ''),
                'name' => 'LittleSEED ' . ($o['group'] ?? ''),
                'quantity' => (int) ($o['quantity'] ?? 0),
                'set_label' => null,
            ], $littleseedOrders);
            $displayProducts = array_merge($displayProducts, $littleseedForDisplay);
        }

        $boxSummary = $this->calculateBoxSummary($products);
        $totalBoxes = array_sum(array_column($boxSummary, 'total_boxes'));
        $boxSummaryBySet = $this->groupBoxSummaryBySet($boxSummary);
        $packingRows = $this->buildPackingRowsForOrderStatement($displayProducts, $boxSummaryBySet);

        return [
            'institution' => $institution,
            'products' => $displayProducts,
            'boxSummaryBySet' => $boxSummaryBySet,
            'totalBoxes' => $totalBoxes,
            'packingRows' => $packingRows,
        ];
    }

    /** 포장품목 테이블용 행: 품명, 총 수량, SB, WT, RD/RD1, RD2, DVD, CM */
    private function buildPackingRowsForOrderStatement(array $displayProducts, array $boxSummaryBySet): array
    {
        // 전체 박스가 없고 부분만 있으면 "낱권 N권"만 표시 (예: 20권 주문 시 "1박스+20권"→70권 오해 방지)
            $format = function ($item) {
                $full = (int) ($item['full_boxes'] ?? 0);
                $loose = (int) ($item['loose'] ?? 0);
                if ($full > 0) {
                    return $loose > 0 ? $full . '박스 + ' . $loose . '권' : $full . '박스';
                }
                return $loose > 0 ? $loose . '권' : '-';
            };

        $rows = [];
        foreach ($displayProducts as $p) {
            $name = $p['name'] ?? '';
            $totalQty = (int) ($p['quantity'] ?? 0);
            $key = str_contains($name, ' Student Set') ? str_replace(' Student Set', ' Set', $name) : $name;
            $items = $boxSummaryBySet[$key] ?? [];

            // 수량 검증(개발 시): 구성품 total = 총 수량, full_boxes*items_per_box+loose = total
            if (config('app.debug') && !empty($items)) {
                $first = $items[0];
                $compTotal = (int) ($first['total'] ?? 0);
                $calc = ((int) ($first['full_boxes'] ?? 0)) * ((int) ($first['items_per_box'] ?? 0)) + ((int) ($first['loose'] ?? 0));
                if ($compTotal !== $totalQty || $calc !== $compTotal) {
                    \Log::warning('Order statement quantity check', ['row_name' => $name, 'totalQty' => $totalQty, 'component_total' => $compTotal, 'full*perBox+loose' => $calc]);
                }
            }

            $byLabel = [];
            foreach ($items as $item) {
                $short = $item['short_label'] ?? '';
                if (!isset($byLabel[$short])) {
                    $byLabel[$short] = $item;
                }
            }

            $sbItem = $byLabel['SB'] ?? null;
            if ($sbItem !== null) {
                $sbText = $format($sbItem);
            } elseif (!empty($items)) {
                $parts = array_map($format, $items);
                // LittleSEED는 그룹이므로 동일한 박스 정보를 한 번만 표시
                if (str_contains($name, 'LittleSEED')) {
                    $unique = array_values(array_unique($parts));
                    $sbText = $unique[0] ?? '-';
                } else {
                    $sbText = implode(' / ', $parts);
                }
            } else {
                $sbText = '-';
            }

            $shortLabels = array_keys($byLabel);
            $hasSB = isset($byLabel['SB']) || !empty(preg_grep('/^LS\d+$/', $shortLabels));
            $hasWT = isset($byLabel['WT']);
            $hasRD_RD1 = isset($byLabel['RD']) || isset($byLabel['RD1']);
            $hasRD2 = isset($byLabel['RD2']);

            $getItem = fn ($key, $default = null) => $byLabel[$key] ?? $default;
            $sbDisplayItem = $sbItem ?? (!empty($items) ? $items[0] : null);
            $wtItem = $getItem('WT', ['full_boxes' => 0, 'loose' => 0]);
            $rdItem = $getItem('RD', $getItem('RD1', ['full_boxes' => 0, 'loose' => 0]));
            $rd2Item = $getItem('RD2', ['full_boxes' => 0, 'loose' => 0]);

            $toBoxesLoose = fn ($item) => [
                'boxes' => (int) ($item['full_boxes'] ?? 0),
                'loose' => (int) ($item['loose'] ?? 0),
            ];
            $sbBl = $sbDisplayItem ? $toBoxesLoose($sbDisplayItem) : ['boxes' => 0, 'loose' => 0];

            // 아래 테이블(포장 품목)용: 품명에 박스당 권수 포함. 위 테이블용: 품명_원본
            $perBox = !empty($items) ? (int) ($items[0]['items_per_box'] ?? 0) : 0;
            $nameWithPerBox = $perBox > 0 ? $name . ' (' . $perBox . '권/박스)' : $name;

            $rows[] = [
                '품명' => $nameWithPerBox,
                '품명_원본' => $name,
                '총 수량' => $totalQty,
                'SB' => $sbText,
                'WT' => $format($wtItem),
                'RD/RD1' => $format($rdItem),
                'RD2' => $format($rd2Item),
                'DVD' => '-',
                'CM' => '-',
                'SB_boxes' => $sbBl['boxes'],
                'SB_loose' => $sbBl['loose'],
                'WT_boxes' => $toBoxesLoose($wtItem)['boxes'],
                'WT_loose' => $toBoxesLoose($wtItem)['loose'],
                'RD_RD1_boxes' => $toBoxesLoose($rdItem)['boxes'],
                'RD_RD1_loose' => $toBoxesLoose($rdItem)['loose'],
                'RD2_boxes' => $toBoxesLoose($rd2Item)['boxes'],
                'RD2_loose' => $toBoxesLoose($rd2Item)['loose'],
                'DVD_boxes' => 0,
                'DVD_loose' => 0,
                'CM_boxes' => 0,
                'CM_loose' => 0,
                'green_WT' => $hasWT,
                'green_RD_RD1' => $hasRD_RD1,
                'green_RD2' => $hasRD2,
                'green_SB' => $hasSB,
                'green_DVD' => false,
                'green_CM' => false,
            ];
        }
        return $rows;
    }

    /**
     * 주문 품목에 교재 품목(ProductItem)의 박스당 수량(items_per_box)을 붙임.
     * product['code']로 ProductItem 조회 후 있으면 items_per_box 사용.
     */
    private function enrichProductsWithItemsPerBox(array $products): array
    {
        $codes = array_filter(array_unique(array_column($products, 'code')));
        $productItems = ProductItem::with('productCategory')->whereIn('code', $codes)->get()->keyBy('code');

        foreach ($products as &$product) {
            $code = $product['code'] ?? null;
            if ($code && isset($productItems[$code])) {
                $pi = $productItems[$code];
                $product['items_per_box'] = $pi->items_per_box;
                $product['category_slug'] = $pi->productCategory?->slug;
                $product['category_label'] = self::CATEGORY_LABELS[$pi->productCategory?->slug ?? ''] ?? $pi->productCategory?->name ?? '기타';
            }
        }
        return $products;
    }

    /** 박스 요약을 세트(Unit N Set) 단위로 그룹, 각 품목에 짧은 라벨(SB/Writer 등) 부여 */
    private function groupBoxSummaryBySet(array $boxSummary): array
    {
        $grouped = [];
        foreach ($boxSummary as $item) {
            $setLabel = $item['set_label'] ?? '기타';
            if (!isset($grouped[$setLabel])) {
                $grouped[$setLabel] = [];
            }
            $item['short_label'] = $this->getShortLabel($item['component_label'] ?? '');
            $grouped[$setLabel][] = $item;
        }
        // Unit 번호 순 정렬 (Unit 1 Set, Unit 5 Set, ...), LittleSEED 1&2, 3&4, 5&6, 7&8은 맨 뒤 순서로
        uksort($grouped, function ($a, $b) {
            $littleOrder = ['LittleSEED 1&2' => 1, 'LittleSEED 3&4' => 2, 'LittleSEED 5&6' => 3, 'LittleSEED 7&8' => 4, 'LittleSEED' => 5];
            $aIsLittle = isset($littleOrder[$a]);
            $bIsLittle = isset($littleOrder[$b]);
            if ($aIsLittle && $bIsLittle) {
                return $littleOrder[$a] <=> $littleOrder[$b];
            }
            if ($aIsLittle) {
                return 1;
            }
            if ($bIsLittle) {
                return -1;
            }
            preg_match('/Unit (\d+)/', $a, $ma);
            preg_match('/Unit (\d+)/', $b, $mb);
            $na = (int) ($ma[1] ?? 0);
            $nb = (int) ($mb[1] ?? 0);
            return $na <=> $nb;
        });
        return $grouped;
    }

    /** LittleSEED 그룹(1&2, 3&4 등) → 품목 코드 배열 */
    private const LITTLESEED_GROUP_CODES = [
        '1&2' => ['LS1S-SB-400', 'LS2S-SB-400'],
        '3&4' => ['LS3S-SB-400', 'LS4S-SB-400'],
        '5&6' => ['LS5S-SB-400', 'LS6S-SB-400'],
        '7&8' => ['LS7S-SB-400', 'LS8S-SB-400'],
    ];

    /** LittleSEED: 1&2, 3&4, 5&6, 7&8 그룹 라벨 반환 */
    private function getLittleSEEDSetLabel(int $num): string
    {
        if ($num < 1 || $num > 8) {
            return 'LittleSEED';
        }
        $group = (int) ceil($num / 2);
        $low = $group * 2 - 1;
        $high = $group * 2;
        return "LittleSEED {$low}&{$high}";
    }

    /** LittleSEED 그룹 주문(1&2 50 등)을 품목별 배열로 전개 */
    private function expandLittleSEEDOrders(array $orders): array
    {
        $products = [];
        foreach ($orders as $order) {
            $group = $order['group'] ?? '';
            $qty = (int) ($order['quantity'] ?? 0);
            $codes = self::LITTLESEED_GROUP_CODES[$group] ?? [];
            foreach ($codes as $code) {
                $products[] = ['code' => $code, 'quantity' => $qty];
            }
        }
        return $products;
    }

    private function getShortLabel(string $componentLabel): string
    {
        return match ($componentLabel) {
            'SongBook' => 'SB',
            'SB' => 'SB',
            'Writer' => 'WT',
            'Reader' => 'RD',
            'Reader 1' => 'RD1',
            'Reader 2' => 'RD2',
            default => $componentLabel,
        };
    }

    /**
     * 포장 내역 페이지 (목업)
     */
    public function packingHistory()
    {
        return view('warehouse.packing-history');
    }

    /**
     * 포장 완료 처리 (송장 입력 후 상태 변경)
     */
    public function completePacking(Request $request, string $id)
    {
        $request->validate([
            'tracking_number' => 'required|string|min:10|max:20',
        ], [
            'tracking_number.required' => '송장번호를 입력해주세요.',
            'tracking_number.min' => '송장번호는 10자 이상 입력해주세요.',
        ]);

        // 실제로는 DB 업데이트 등 처리
        return redirect()
            ->route('warehouse.institutions')
            ->with('success', '포장 완료 처리되었습니다. 상태가 배송중으로 변경됩니다.');
    }

    /**
     * 품목별 박스 요약 계산 (교재 품목의 items_per_box 사용)
     * - full box: 박스당 수량만큼 채워진 박스
     * - partial: 나머지가 있어서 1박스 더 필요한 경우
     * - loose(낱권): 나머지 개수
     * - 검증: full_boxes * items_per_box + loose = quantity (항상 성립)
     */
    private function calculateBoxSummary(array $products): array
    {
        $summary = [];
        foreach ($products as $product) {
            $qty = (int) $product['quantity'];
            $perBox = (int) ($product['items_per_box'] ?? self::DEFAULT_ITEMS_PER_BOX);
            $fullBoxes = $perBox > 0 ? (int) floor($qty / $perBox) : 0;
            $remainder = $perBox > 0 ? $qty % $perBox : 0;
            $partialBoxes = $remainder > 0 ? 1 : 0;
            $summary[] = [
                'name' => $product['name'] ?? $product['code'] ?? '',
                'set_label' => $product['set_label'] ?? null,
                'total' => $qty,
                'total_boxes' => $fullBoxes + $partialBoxes,
                'full_boxes' => $fullBoxes,
                'partial_boxes' => $partialBoxes,
                'loose' => $remainder,
                'items_per_box' => $perBox,
                'component_label' => $product['component_label'] ?? $product['category_label'] ?? '기타',
                'category_label' => $product['category_label'] ?? '기타',
            ];
        }
        return $summary;
    }

    /**
     * 샘플 기관 데이터 (추후 DB/모델로 교체 가능)
     */
    private function getSampleInstitutions(): array
    {
        return [
            [
                'id' => '1',
                'name' => '안산 단원 청아유치원',
                'code' => '1348029388',
                'products' => [
                    ['unit' => 1, 'set_quantity' => 85],
                    ['unit' => 5, 'set_quantity' => 90],
                ],
                'littleseed_orders' => [
                    ['group' => '1&2', 'quantity' => 50],
                    ['group' => '3&4', 'quantity' => 20],
                ],
            ],
            [
                'id' => '2',
                'name' => '서울 강남 영어학원',
                'code' => '1348029399',
                'products' => [
                    ['unit' => 1, 'set_quantity' => 150],
                ],
                'littleseed_orders' => [
                    ['group' => '1&2', 'quantity' => 40],
                    ['group' => '3&4', 'quantity' => 35],
                    ['group' => '5&6', 'quantity' => 30],
                ],
            ],
            [
                'id' => '3',
                'name' => '부산 해운대 그레이프시드 센터',
                'code' => '1348029401',
                'products' => [
                    ['unit' => 2, 'set_quantity' => 65],
                    ['unit' => 5, 'set_quantity' => 70],
                    ['unit' => 8, 'set_quantity' => 55],
                    ['unit' => 12, 'set_quantity' => 80],
                    ['unit' => 18, 'set_quantity' => 60],
                    ['unit' => 25, 'set_quantity' => 65],
                    ['unit' => 32, 'set_quantity' => 50],
                ],
                'littleseed_orders' => [
                    ['group' => '1&2', 'quantity' => 20],
                    ['group' => '3&4', 'quantity' => 25],
                    ['group' => '5&6', 'quantity' => 15],
                ],
            ],
            [
                'id' => '4',
                'name' => '대구 수성 키즈잉글리시',
                'code' => '1348029402',
                'products' => [
                    ['unit' => 1, 'set_quantity' => 80],
                    ['unit' => 4, 'set_quantity' => 65],
                    ['unit' => 7, 'set_quantity' => 70],
                    ['unit' => 11, 'set_quantity' => 55],
                    ['unit' => 16, 'set_quantity' => 65],
                    ['unit' => 22, 'set_quantity' => 55],
                    ['unit' => 35, 'set_quantity' => 40],
                ],
            ],
            [
                'id' => '5',
                'name' => '인천 연수 영어도서관',
                'code' => '1348029403',
                'products' => [
                    ['unit' => 3, 'set_quantity' => 55],
                    ['unit' => 6, 'set_quantity' => 45],
                    ['unit' => 10, 'set_quantity' => 40],
                    ['unit' => 15, 'set_quantity' => 45],
                    ['unit' => 19, 'set_quantity' => 35],
                    ['unit' => 28, 'set_quantity' => 30],
                    ['unit' => 38, 'set_quantity' => 25],
                ],
            ],
            [
                'id' => '6',
                'name' => '광주 서구 그레이프잉글리시',
                'code' => '1348029404',
                'products' => [
                    ['unit' => 1, 'set_quantity' => 80],
                    ['unit' => 5, 'set_quantity' => 65],
                    ['unit' => 9, 'set_quantity' => 45],
                    ['unit' => 14, 'set_quantity' => 50],
                    ['unit' => 20, 'set_quantity' => 35],
                    ['unit' => 26, 'set_quantity' => 40],
                    ['unit' => 40, 'set_quantity' => 25],
                ],
            ],
            [
                'id' => '7',
                'name' => '대전 유성 초등영어교실',
                'code' => '1348029405',
                'products' => [
                    ['unit' => 2, 'set_quantity' => 55],
                    ['unit' => 6, 'set_quantity' => 45],
                    ['unit' => 11, 'set_quantity' => 50],
                    ['unit' => 17, 'set_quantity' => 40],
                    ['unit' => 21, 'set_quantity' => 35],
                    ['unit' => 30, 'set_quantity' => 30],
                    ['unit' => 36, 'set_quantity' => 25],
                ],
            ],
        ];
    }
}
