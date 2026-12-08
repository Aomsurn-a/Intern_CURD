@extends('layouts.storefront')

@section('title', 'สินค้า')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <h1 class="mb-6 text-xl font-bold text-slate-900">สินค้า</h1>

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
                        <td class="break-words px-4 py-3 font-medium text-slate-900">{{ $product->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right font-medium tabular-nums text-slate-900">
                            {{ number_format($product->price, 2) }}
                        </td>
                        <td class="break-words px-4 py-3 text-slate-600">{{ $product->description }}</td>
                        <td class="break-words px-4 py-3 text-slate-500">{{ $product->sub_description }}</td>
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
