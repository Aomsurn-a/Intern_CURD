{{-- resources/views/products/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Products</h1>
        <div class="flex items-center gap-2">
            @can('delete products')
                <form id="bulk-delete-form" action="{{ route('products.bulk-delete') }}" method="POST" class="contents">
                    @csrf
                    <button type="submit"
                            data-bulk-delete-button
                            hidden
                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700">
                        <span class="icon-[akar-icons--trash-can] mr-1 inline-block size-4 align-middle" aria-hidden="true"></span>
                        ลบสินค้าที่เลือก (<span data-bulk-delete-count>0</span>)
                    </button>
                </form>
            @endcan
            @can('create products')
                <a href="{{ route('products.create') }}"
                   data-product-modal-link
                   data-product-modal-title="เพิ่มสินค้า"
                   class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-slate-700">
                    + เพิ่มสินค้า
                </a>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full table-fixed text-left text-sm">
            <thead class="bg-slate-100 text-xs font-semibold uppercase tracking-wide text-slate-600">
                <tr>
                    <th class="w-16 px-4 py-3 text-center">ID</th>
                    <th class="w-24 px-4 py-3 text-center">รูป</th>
                    <th class="w-48 px-4 py-3">ชื่อ</th>
                    <th class="w-32 px-4 py-3 text-right">ราคา</th>
                    <th class="w-1/4 px-4 py-3">รายละเอียด</th>
                    <th class="w-1/4 px-4 py-3">รายละเอียดย่อย</th>
                    @canany(['edit products', 'delete products'])
                        <th class="w-24 px-4 py-3 text-center">จัดการ</th>
                    @endcanany
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-200">
                @forelse ($products as $product)
                    <tr class="transition-colors hover:bg-slate-50/80">
                        <td class="px-4 py-3 text-center text-slate-500">{{ $product->id }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-center">
                                @if ($product->hasMedia('image'))
                                    <img src="{{ $product->getFirstMediaUrl('image') }}"
                                         alt="{{ $product->name }}"
                                         class="h-12 w-12 rounded-lg border border-slate-200 object-cover">
                                @else
                                    <div class="flex h-12 w-12 items-center justify-center rounded-lg border border-dashed border-slate-200 bg-slate-50 text-[11px] text-slate-400">
                                        ไม่มีรูป
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 font-medium text-slate-900 break-words">{{ $product->name }}</td>
                        <td class="px-4 py-3 text-right font-medium tabular-nums text-slate-900 whitespace-nowrap">
                            {{ number_format($product->price, 2) }}
                        </td>
                        <td class="px-4 py-3 text-slate-600 break-words">{{ $product->description }}</td>
                        <td class="px-4 py-3 text-slate-500 break-words">{{ $product->sub_description }}</td>
                        @canany(['edit products', 'delete products'])
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @can('delete products')
                                        <input type="checkbox"
                                               form="bulk-delete-form"
                                               name="products[]"
                                               value="{{ $product->id }}"
                                               data-product-delete-checkbox
                                               aria-label="เลือก {{ $product->name }} เพื่อลบ"
                                               class="h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                                    @endcan
                                    @can('edit products')
                                        <a href="{{ route('products.edit', $product) }}"
                                           data-product-modal-link
                                           data-product-modal-title="แก้ไขสินค้า"
                                           title="แก้ไขสินค้า"
                                           aria-label="แก้ไขสินค้า {{ $product->name }}"
                                           class="inline-flex items-center justify-center rounded-lg px-3 py-1 text-sm font-medium text-slate-900 transition-colors hover:bg-slate-100">
                                            <span class="icon-[andrsrxn--edit] text-lg" aria-hidden="true"></span>
                                        </a>
                                    @endcan
                                </div>
                            </td>
                        @endcanany
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->canAny(['edit products', 'delete products']) ? 7 : 6 }}" class="px-4 py-8 text-center text-slate-500">ยังไม่มีสินค้า</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>

    <dialog id="product-modal"
            aria-labelledby="product-modal-title"
            class="m-auto max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-slate-950/60">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h2 id="product-modal-title" class="text-lg font-bold text-slate-900"></h2>
            <button type="button"
                    data-product-modal-close
                    aria-label="ปิดหน้าต่าง"
                    class="rounded-lg px-2 py-1 text-xl leading-none text-slate-500 hover:bg-slate-100 hover:text-slate-900">
                &times;
            </button>
        </div>
        <p id="product-modal-status" class="hidden px-6 pt-4 text-sm text-red-600" role="alert"></p>
        <div id="product-modal-content" class="p-6"></div>
    </dialog>

    <dialog id="bulk-delete-confirmation"
            aria-labelledby="bulk-delete-confirmation-title"
            aria-describedby="bulk-delete-confirmation-message"
            class="m-auto w-full max-w-md rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-slate-950/60">
        <div class="p-6">
            <h2 id="bulk-delete-confirmation-title" class="text-lg font-bold text-slate-900">
                ยืนยันการลบสินค้า
            </h2>
            <p id="bulk-delete-confirmation-message" class="mt-2 text-sm text-slate-600">
                คุณต้องการลบสินค้า <span data-bulk-delete-confirmation-count class="font-semibold text-slate-900">0</span>
                รายการใช่หรือไม่? การดำเนินการนี้ไม่สามารถย้อนกลับได้
            </p>
        </div>
        <div class="flex justify-end gap-3 rounded-b-2xl bg-slate-50 px-6 py-4">
            <button type="button"
                    data-bulk-delete-cancel
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-white">
                ยกเลิก
            </button>
            <button type="button"
                    data-bulk-delete-confirm
                    class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700">
                ลบสินค้า
            </button>
        </div>
    </dialog>

</div>
@endsection