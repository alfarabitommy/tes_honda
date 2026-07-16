@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div>
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-lg font-bold text-slate-800">Dashboard</h1>
        <p class="text-sm text-slate-500 mt-1">Ringkasan bengkel hari ini</p>
    </div>

    <!-- Top Row: KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Pendapatan -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0c1.11 0 2.08-.402 2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Pendapatan</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">Rp {{ number_format($revenueMonth, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-1">Bulan ini</p>
            </div>
        </div>

        <!-- Card 2: WO Aktif -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">WO Aktif</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $activeWOCount }}</p>
                <p class="text-xs text-slate-400 mt-1">Sedang dikerjakan</p>
            </div>
        </div>

        <!-- Card 3: WO Selesai -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">WO Selesai</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $completedWOMonthCount }}</p>
                <p class="text-xs text-slate-400 mt-1">Bulan ini</p>
            </div>
        </div>

        <!-- Card 4: Stok Menipis -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-rose-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Stok Menipis</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $lowStockParts->count() }}</p>
                <p class="text-xs text-slate-400 mt-1">Qty ≤ 5</p>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Data Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <!-- Left Panel: Recent Active WOs -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-base font-semibold text-slate-800 mb-4">Work Order Aktif</h2>
            @if($recentActiveWOs->isNotEmpty())
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold tracking-wider">
                        <th class="text-left py-3 px-3 rounded-l-lg">ID WO</th>
                        <th class="text-left py-3 px-3">Customer</th>
                        <th class="text-left py-3 px-3">Mekanik</th>
                        <th class="text-left py-3 px-3 rounded-r-lg">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentActiveWOs as $wo)
                    <tr class="border-b border-gray-100 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                        <td class="py-3 px-3 font-mono text-xs">{{ $wo->IDWO }}</td>
                        <td class="py-3 px-3">{{ $wo->formSA->customer->NamaCustomer ?? '-' }}</td>
                        <td class="py-3 px-3">{{ $wo->mekanik->NamaMekanik ?? '-' }}</td>
                        <td class="py-3 px-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Open</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="text-center py-12">
                <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5h6"/>
                </svg>
                <p class="text-sm text-slate-400">Tidak ada WO aktif</p>
            </div>
            @endif
        </div>

        <!-- Right Panel: Low Stock Parts -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-base font-semibold text-slate-800 mb-4">Peringatan Stok Tipis</h2>
            @if($lowStockParts->isNotEmpty())
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold tracking-wider">
                        <th class="text-left py-3 px-3 rounded-l-lg">Part Number</th>
                        <th class="text-left py-3 px-3">Nama Part</th>
                        <th class="text-left py-3 px-3 rounded-r-lg">Qty RFS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lowStockParts as $part)
                    <tr class="border-b border-gray-100 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                        <td class="py-3 px-3 font-mono text-xs">{{ $part->PartNumber }}</td>
                        <td class="py-3 px-3">{{ $part->NamaPart }}</td>
                        <td class="py-3 px-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-700">{{ $part->QtyRFS }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="text-center py-12">
                <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm text-slate-400">Semua stok aman</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
