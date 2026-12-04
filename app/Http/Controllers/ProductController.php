<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkDeleteProductsRequest;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with('media')   // โหลดรูปพร้อมกัน กัน N+1
            ->orderBy('id')                        // ใหม่สุดก่อน
            ->paginate(10);                   // หน้าละ 10 แถว

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = Product::create([
            'name' => $request->string('name')->toString(),
            'price' => $request->input('price'),
            'description' => $request->input('description'),
            'sub_description' => $request->input('sub_description'),
            'created_by' => $request->user()?->id,
        ]);

        if ($request->hasFile('image')) {
            $product->addMediaFromRequest('image')->toMediaCollection('image');
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'เพิ่มสินค้าเรียบร้อยแล้ว');
    }

        public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update([
            'name' => $request->string('name')->toString(),
            'price' => $request->input('price'),
            'description' => $request->input('description'),
            'sub_description' => $request->input('sub_description'),
        ]);

        if ($request->hasFile('image')) {
            $product->clearMediaCollection('image');
            $product->addMediaFromRequest('image')->toMediaCollection('image');
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'แก้ไขสินค้าเรียบร้อยแล้ว');
    }

    public function bulkDelete(BulkDeleteProductsRequest $request): RedirectResponse
    {
        $deletedCount = Product::destroy($request->validated('products'));

        return redirect()
            ->route('products.index')
            ->with('success', "ลบสินค้า {$deletedCount} รายการเรียบร้อยแล้ว");
    }
}
