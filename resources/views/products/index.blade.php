@extends('layouts.app')

@section('title', 'จัดการสินค้า')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="text-xl font-bold text-slate-900">หน้าจัดการสินค้า</h1>
            <p class="mt-2 text-sm text-slate-600">
                เข้าสู่ระบบสำเร็จในชื่อ <span class="font-semibold text-slate-900">{{ auth()->user()->name }}</span>
                ({{ auth()->user()->username }})
            </p>
            <p class="mt-1 text-xs text-slate-400">
                (หน้านี้เป็นหน้าชั่วคราวสำหรับทดสอบ Auth — ตารางสินค้าและ Modal จะพัฒนาใน Step 5–7)
            </p>
        </div>
    </div>
@endsection
