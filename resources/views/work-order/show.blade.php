@extends('layouts.app')
@section('title', 'WO: ' . $wo->IDWO)

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-5">
        <a href="{{ route('work-order.index') }}" class="text-sm text-slate-500 hover:text-slate-700">
            <i class="fas fa-arrow-left mr-1"></i>Kembali ke daftar
        </a>
    </div>

    <!-- WO Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5" id="woHeader">
        <div class="flex items-start justify-between">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <h2 class="text-lg font-bold text-slate-800 font-mono">{{ $wo->IDWO }}</h2>
                    <span id="woStatus" class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                        {{ $wo->StatusWO === 'Open' ? 'bg-amber-100 text-amber-700 ' : 'bg-emerald-100 text-emerald-700 ' }}">
                        {{ $wo->StatusWO }}
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-x-8 gap-y-1 text-sm">
                    <div><span class="text-slate-500">Customer:</span> <span class="text-slate-800 font-medium">{{ $wo->formSA?->customer?->NamaCustomer ?? '-' }}</span></div>
                    <div><span class="text-slate-500">Mekanik:</span> <span class="text-slate-800 font-medium">{{ $wo->mekanik?->NamaMekanik ?? '-' }}</span></div>
                    <div><span class="text-slate-500">Waktu:</span> <span class="text-slate-800">{{ $wo->WaktuWO->format('d/m/Y H:i') }}</span></div>
                    <div><span class="text-slate-500">No. Plat:</span> <span class="text-slate-800 font-mono">{{ $wo->formSA?->NoPlat ?? '-' }}</span></div>
                    <div><span class="text-slate-500">Keluhan:</span> <span class="text-slate-800">{{ Str::limit($wo->formSA?->KeluhanKonsumen ?? '-', 50) }}</span></div>
                </div>
            </div>
            <div class="text-right">
                <div class="text-xs text-slate-400 uppercase tracking-wide">Total</div>
                <div id="woTotalText" class="text-2xl font-bold text-slate-800 mt-0.5 font-mono">Rp {{ number_format($wo->TotalBayarKeseluruhan, 0, ',', '.') }}</div>
                <div class="flex gap-2 mt-1 text-xs">
                    <span class="text-slate-500">Jasa: <span id="woTotalJasa" class="font-mono text-slate-700">Rp {{ number_format($wo->TotalBayarJasa, 0, ',', '.') }}</span></span>
                    <span class="text-slate-300">|</span>
                    <span class="text-slate-500">Part: <span id="woTotalPart" class="font-mono text-slate-700">Rp {{ number_format($wo->TotalBayarPart, 0, ',', '.') }}</span></span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-5">
        <!-- LEFT: Detail Table -->
        <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-800 text-sm">Detail Penanganan</h3>
                <span id="detailCount" class="text-xs font-medium text-slate-600">{{ $wo->details->count() }} item</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm" id="detailTable">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-2.5 text-left text-slate-500 text-xs uppercase font-semibold tracking-wider">Jenis</th>
                            <th class="px-4 py-2.5 text-left text-slate-500 text-xs uppercase font-semibold tracking-wider">Deskripsi</th>
                            <th class="px-4 py-2.5 text-center text-slate-500 text-xs uppercase font-semibold tracking-wider">Qty</th>
                            <th class="px-4 py-2.5 text-right text-slate-500 text-xs uppercase font-semibold tracking-wider">Biaya</th>
                        </tr>
                    </thead>
                    <tbody id="detailBody">
                        @forelse($wo->details as $d)
                        <tr class="border-b border-gray-100">
                            <td class="px-4 py-2.5">
                                <span class="text-xs px-2 py-0.5 rounded {{ $d->JenisPenanganan === 'Jasa' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                    {{ $d->JenisPenanganan }}
                                </span>
                            </td>
                            <td class="px-4 py-2.5 text-slate-700">{{ $d->Deskripsi }}</td>
                            <td class="px-4 py-2.5 text-center text-slate-500">{{ $d->Qty ?? '-' }}</td>
                            <td class="px-4 py-2.5 text-right font-mono text-slate-700">Rp {{ number_format($d->Biaya, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr id="detailEmpty">
                            <td colspan="4" class="px-4 py-8 text-center text-slate-400 text-sm">Belum ada detail penanganan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RIGHT: Actions Panel -->
        <div class="space-y-4">
            @if($wo->StatusWO === 'Open')
            <!-- Add Jasa -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-tools text-blue-500 text-xs"></i>Tambah Jasa
                </h4>
                <form id="addJasaForm" class="space-y-3">
                    <div>
                        <label class="text-xs font-medium text-slate-600">Deskripsi Jasa</label>
                        <select name="Deskripsi" class="w-full border border-gray-200 rounded-lg px-2.5 py-2 text-sm">
                            <option value="">-- Pilih Jasa --</option>
                            @foreach($jasas as $j)
                            <option value="{{ $j->Keterangan }}" data-harga="{{ $j->Harga }}">{{ $j->Keterangan }} (Rp {{ number_format($j->Harga, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="text-xs font-medium text-slate-600">Biaya</label>
                            <input type="number" name="Biaya" required min="1"
                                   class="w-full border border-gray-200 rounded-lg px-2.5 py-2 text-sm" placeholder="Rp">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-600">Tipe Unit</label>
                            <input type="text" name="TipeUnit" required
                                   class="w-full border border-gray-200 rounded-lg px-2.5 py-2 text-sm" placeholder="e.g. Supra X">
                        </div>
                    </div>
                    <input type="hidden" name="IDMekanik" value="{{ $wo->IDMekanik }}">
                    <button type="submit" id="btnAddJasa"
                            class="w-full py-2.5 text-sm bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-all shadow-sm disabled:opacity-50">
                        <i class="fas fa-plus mr-1"></i>Tambah Jasa
                    </button>
                </form>
            </div>

            <!-- Add Part -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-cog text-purple-500 text-xs"></i>Tambah Part
                </h4>
                <form id="addPartForm" class="space-y-3">
                    <div>
                        <label class="text-xs font-medium text-slate-600">Part</label>
                        <select name="PartNumber" class="w-full border border-gray-200 rounded-lg px-2.5 py-2 text-sm">
                            <option value="">-- Pilih Part --</option>
                            @foreach($parts as $p)
                            <option value="{{ $p->PartNumber }}" data-harga="{{ $p->Harga }}" data-stock="{{ $p->QtyStock }}">
                                {{ $p->PartNumber }} — {{ $p->NamaPart }} (Stok: {{ $p->QtyStock }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="text-xs font-medium text-slate-600">Qty</label>
                            <input type="number" name="Qty" required min="1"
                                   class="w-full border border-gray-200 rounded-lg px-2.5 py-2 text-sm" placeholder="1">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-600">Harga</label>
                            <input type="text" id="partHargaDisplay" readonly
                                   class="w-full border border-gray-200 rounded-lg px-2.5 py-2 text-sm bg-slate-50 text-slate-500" value="-">
                        </div>
                    </div>
                    <input type="hidden" name="Deskripsi" id="partDeskripsi">
                    <button type="submit" id="btnAddPart"
                            class="w-full py-2.5 text-sm bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-all shadow-sm disabled:opacity-50">
                        <i class="fas fa-plus mr-1"></i>Tambah Part
                    </button>
                </form>
            </div>

            <!-- Complete WO -->
            <button id="btnCompleteWO"
                    class="w-full py-2.5 text-sm bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-all shadow-sm">
                <i class="fas fa-check mr-1"></i>Selesaikan Work Order
            </button>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const WO_ID = '{{ $wo->IDWO }}';

    // ── Jasa: price auto-fill ──
    $('[name="Deskripsi"]').on('change', function() {
        const harga = $('option:selected', this).data('harga');
        $('[name="Biaya"]').val(harga || '');
    });

    // ── Part: price auto-fill ──
    $('[name="PartNumber"]').on('change', function() {
        const opt = $('option:selected', this);
        const harga = opt.data('harga');
        const nama = opt.text().split(' — ')[1]?.split(' (')[0] || '';
        $('#partHargaDisplay').val(harga ? 'Rp ' + harga.toLocaleString('id-ID') : '-');
        $('[name="Deskripsi"]').val(nama);
    });

    // ── Add Jasa (AJAX) ──
    $('#addJasaForm').on('submit', function(e) {
        e.preventDefault();
        const btn = $('#btnAddJasa');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Menyimpan...');

        $.post('/work-order/' + WO_ID + '/add-jasa', $(this).serialize())
            .done(function(res) {
                refreshUI(res.wo);
                $('#addJasaForm')[0].reset();
                Swal.fire({ icon: 'success', title: 'Jasa ditambahkan', toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
            })
            .fail(function(xhr) { Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Error' }); })
            .always(function() { btn.prop('disabled', false).html('<i class="fas fa-plus mr-1"></i>Tambah Jasa'); });
    });

    // ── Add Part (AJAX) ──
    $('#addPartForm').on('submit', function(e) {
        e.preventDefault();
        const btn = $('#btnAddPart');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Menyimpan...');

        $.post('/work-order/' + WO_ID + '/add-part', $(this).serialize())
            .done(function(res) {
                refreshUI(res.wo);
                $('#addPartForm')[0].reset();
                $('#partHargaDisplay').val('-');
                Swal.fire({ icon: 'success', title: 'Part ditambahkan', toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
            })
            .fail(function(xhr) { Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Error' }); })
            .always(function() { btn.prop('disabled', false).html('<i class="fas fa-plus mr-1"></i>Tambah Part'); });
    });

    // ── Complete WO (AJAX) ──
    $('#btnCompleteWO').on('click', function() {
        Swal.fire({
            title: 'Selesaikan WO?',
            text: 'Status akan berubah menjadi Selesai dan stok part akan difinalisasi.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Selesaikan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#059669',
        }).then(function(result) {
            if (!result.isConfirmed) return;

            const btn = $('#btnCompleteWO');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Memproses...');

            $.post('/work-order/' + WO_ID + '/complete')
                .done(function(res) {
                    refreshUI(res.wo);
                    // Remove action panels
                    $('#addJasaForm, #addPartForm, #btnCompleteWO').remove();
                    Swal.fire({ icon: 'success', title: 'WO Selesai', text: res.message });
                })
                .fail(function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Error' });
                    btn.prop('disabled', false).html('<i class="fas fa-check mr-1"></i>Selesaikan Work Order');
                });
        });
    });

    // ── Refresh UI after AJAX ──
    function refreshUI(wo) {
        // Totals
        $('#woTotalText').text('Rp ' + Number(wo.total_bayar_keseluruhan || wo.TotalBayarKeseluruhan || 0).toLocaleString('id-ID'));
        $('#woTotalJasa').text('Rp ' + Number(wo.total_bayar_jasa || wo.TotalBayarJasa || 0).toLocaleString('id-ID'));
        $('#woTotalPart').text('Rp ' + Number(wo.total_bayar_part || wo.TotalBayarPart || 0).toLocaleString('id-ID'));

        // Status
        if (wo.StatusWO === 'Selesai' || wo.status_wo === 'Selesai') {
            $('#woStatus').removeClass('bg-amber-100 text-amber-700')
                .addClass('bg-emerald-100 text-emerald-700').text('Selesai');
        }

        // Detail table
        const details = wo.details || [];
        let rows = '';
        details.forEach(function(d) {
            const badge = d.JenisPenanganan === 'Jasa'
                ? '<span class="text-xs px-2 py-0.5 rounded bg-blue-100 text-blue-700">Jasa</span>'
                : '<span class="text-xs px-2 py-0.5 rounded bg-purple-100 text-purple-700">Part</span>';
            rows += '<tr class="border-b border-gray-100">'
                + '<td class="px-4 py-2.5">' + badge + '</td>'
                + '<td class="px-4 py-2.5 text-slate-700">' + (d.Deskripsi || d.deskripsi || '') + '</td>'
                + '<td class="px-4 py-2.5 text-center text-slate-500">' + (d.Qty || d.qty || '-') + '</td>'
                + '<td class="px-4 py-2.5 text-right font-mono text-slate-700">Rp ' + Number(d.Biaya || d.biaya || 0).toLocaleString('id-ID') + '</td>'
                + '</tr>';
        });
        $('#detailBody').html(rows || '<tr id="detailEmpty"><td colspan="4" class="px-4 py-8 text-center text-slate-400 text-sm">Belum ada detail penanganan</td></tr>');
        $('#detailCount').text(details.length + ' item');
    }
</script>
@endpush
