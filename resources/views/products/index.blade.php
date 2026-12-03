{{-- resources/views/products/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Products</h1>
        @can('create products')
            <a href="{{ route('products.create') }}"
               class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-slate-700">
                + เพิ่มสินค้า
            </a>
        @endcan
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">ยังไม่มีสินค้า</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>

</div>
@endsection