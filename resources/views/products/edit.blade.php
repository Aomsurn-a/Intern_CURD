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
        @include('products.partials.edit-form', ['product' => $product])
    </div>
</div>
@endsection
