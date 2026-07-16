@extends('layouts.app')
@section('title', 'Buat Form Service Advisor')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('form-sa.index') }}" class="text-sm text-slate-500 hover:text-slate-700 transition-colors">
            <i class="fas fa-arrow-left mr-1"></i>Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-bold text-slate-800 mb-6">Buat Form Service Advisor</h2>

        <div class="mb-6 bg-slate-50 rounded-xl px-5 py-3 border border-gray-100">
            <span class="text-xs text-slate-500 uppercase tracking-wider">ID Form</span>
            <p class="font-mono text-sm text-slate-800 mt-0.5">{{ $idPreview }}</p>
        </div>

        <form action="{{ route('form-sa.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Customer</label>
                <select name="IDCustomer" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Pilih Customer --</option>
                    @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->NamaCustomer }} — {{ $c->NoPolisi }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">No. Plat</label>
                <input type="text" name="NoPlat" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Contoh: B 1234 XYZ">
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Keluhan Konsumen</label>
                <textarea name="KeluhanKonsumen" required rows="4"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Deskripsikan keluhan..."></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('form-sa.index') }}"
                   class="px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-100 rounded-lg transition-colors">Batal</a>
                <button type="submit"
                        class="px-5 py-2.5 text-sm bg-primary text-white rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-save mr-1.5"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
