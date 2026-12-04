{{-- resources/views/products/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'แก้ไขสินค้า')

@section('content')
<div class="mx-auto max-w-2xl px-4 py-8 sm:px-6">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">แก้ไขสินค้า</h1>
        <a href="{{ route('products.index') }}"
           class="text-sm font-medium text-slate-600 hover:text-slate-900">
            &larr; กลับหน้ารายการสินค้า
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium text-slate-700">รูปสินค้า</label>
                @if ($product->hasMedia('image'))
                    <img src="{{ $product->getFirstMediaUrl('image') }}"
                         alt="{{ $product->name }}"
                         class="mb-3 h-24 w-24 rounded-lg border border-slate-200 object-cover">
                @endif
                <input type="file"
                       id="image"
                       name="image"
                       accept="image/*"
                       class="block w-full rounded-lg border border-slate-300 text-sm text-slate-600 file:mr-4 file:rounded-l-lg file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                @error('image')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">
                    ชื่อสินค้า <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $product->name) }}"
                       required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price" class="mb-1.5 block text-sm font-medium text-slate-700">
                    ราคา <span class="text-red-500">*</span>
                </label>
                <input type="number"
                       id="price"
                       name="price"
                       value="{{ old('price', $product->price) }}"
                       step="0.01"
                       min="0"
                       required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
                @error('price')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">รายละเอียด</label>
                <textarea id="description"
                          name="description"
                          rows="3"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="sub_description" class="mb-1.5 block text-sm font-medium text-slate-700">รายละเอียดย่อย</label>
                <textarea id="sub_description"
                          name="sub_description"
                          rows="2"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">{{ old('sub_description', $product->sub_description) }}</textarea>
                @error('sub_description')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('products.index') }}"
                   data-product-modal-close
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    ยกเลิก
                </a>
                <button type="submit"
                        class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-medium text-white transition-colors hover:bg-slate-700">
                    บันทึกการแก้ไข
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
