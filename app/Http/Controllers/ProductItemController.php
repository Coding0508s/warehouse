<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use App\Models\ProductItem;
use Illuminate\Http\Request;

/**
 * 교재 품목 관리 (CRUD) - calculateboxes.html 구조 반영
 * 카테고리: littleseed, writers, readers, materials / 박스당 수량 = quantity
 */
class ProductItemController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductItem::with('productCategory')->orderBy('product_category_id')->orderBy('code');

        if ($request->filled('category')) {
            $query->where('product_category_id', $request->category);
        }

        $items = $query->paginate(20)->withQueryString();
        $categories = ProductCategory::orderBy('sort_order')->get();

        return view('product-items.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = ProductCategory::orderBy('sort_order')->get();
        return view('product-items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:product_items,code',
            'name' => 'required|string|max:255',
            'items_per_box' => 'required|integer|min:1|max:999',
            'product_category_id' => 'required|exists:product_categories,id',
        ], [
            'code.required' => '품목코드를 입력해주세요.',
            'code.unique' => '이미 사용 중인 품목코드입니다.',
            'name.required' => '품목명을 입력해주세요.',
            'items_per_box.required' => '박스당 수량(권/개)을 입력해주세요.',
            'product_category_id.required' => '분류(카테고리)를 선택해주세요.',
        ]);

        ProductItem::create($validated);

        return redirect()
            ->route('product-items.index')
            ->with('success', '품목이 등록되었습니다.');
    }

    public function edit(ProductItem $productItem)
    {
        $categories = ProductCategory::orderBy('sort_order')->get();
        return view('product-items.edit', ['item' => $productItem, 'categories' => $categories]);
    }

    public function update(Request $request, ProductItem $productItem)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:product_items,code,' . $productItem->id,
            'name' => 'required|string|max:255',
            'items_per_box' => 'required|integer|min:1|max:999',
            'product_category_id' => 'required|exists:product_categories,id',
        ], [
            'code.required' => '품목코드를 입력해주세요.',
            'code.unique' => '이미 사용 중인 품목코드입니다.',
            'name.required' => '품목명을 입력해주세요.',
            'product_category_id.required' => '분류(카테고리)를 선택해주세요.',
        ]);

        $productItem->update($validated);

        return redirect()
            ->route('product-items.index')
            ->with('success', '품목이 수정되었습니다.');
    }

    public function destroy(ProductItem $productItem)
    {
        $productItem->delete();
        return redirect()
            ->route('product-items.index')
            ->with('success', '품목이 삭제되었습니다.');
    }
}
