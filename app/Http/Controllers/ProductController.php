<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkDeleteProductsRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with('media')   // โหลดรูปพร้อมกัน กัน N+1
            ->orderBy('id')                        // ใหม่สุดก่อน
            ->paginate(10);                   // หน้าละ 10 แถว

        return view('products.index', compact('products'));
    }

    public function create(Request $request): View
    {
        return view($request->ajax() ? 'products.partials.create-form' : 'products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse|JsonResponse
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

        $message = 'เพิ่มสินค้าเรียบร้อยแล้ว';

        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);

            return response()->json(['message' => $message]);
        }

        return redirect()
            ->route('products.index')
            ->with('success', $message);
    }

    public function edit(Request $request, Product $product): View
    {
        $product->loadMissing('media');

        return view(
            $request->ajax() ? 'products.partials.edit-form' : 'products.edit',
            compact('product'),
        );
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse|JsonResponse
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

        $message = 'แก้ไขสินค้าเรียบร้อยแล้ว';

        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);

            return response()->json(['message' => $message]);
        }

        return redirect()
            ->route('products.index')
            ->with('success', $message);
    }

    public function bulkDelete(BulkDeleteProductsRequest $request): RedirectResponse
    {
        $products = Product::whereKey($request->validated('products'))
            ->get();
        $deletedCount = 0;

        foreach ($products as $product) {
            if ($product->delete()) {
                $deletedCount++;
            }
        }

        return redirect()
            ->route('products.index')
            ->with('success', "ลบสินค้า {$deletedCount} รายการเรียบร้อยแล้ว");
    }
}
