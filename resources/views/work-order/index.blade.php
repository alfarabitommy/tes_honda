@extends('layouts.app')
@section('title', 'Work Order')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-bold text-slate-800">Work Order</h2>
                <p class="text-sm text-slate-500 mt-0.5">Daftar work order bengkel</p>
        </div>
    </div>

    <!-- Status tabs -->
    <div class="flex gap-1 mb-6 bg-slate-100 rounded-lg p-1 w-fit text-sm" id="statusTabs">
        <button data-filter="all" class="tab-btn px-4 py-2 rounded-md font-medium transition-colors bg-white text-slate-800 shadow-sm">All</button>
        <button data-filter="Open" class="tab-btn px-4 py-2 rounded-md font-medium transition-colors text-slate-500 hover:text-slate-700">Open</button>
        <button data-filter="Selesai" class="tab-btn px-4 py-2 rounded-md font-medium transition-colors text-slate-500 hover:text-slate-700">Selesai</button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <table id="woTable" class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold tracking-wider">
                <tr>
                    <th class="px-4 py-4 text-left">ID WO</th>
                    <th class="px-4 py-4 text-left">Customer</th>
                    <th class="px-4 py-4 text-left">Mekanik</th>
                    <th class="px-4 py-4 text-left">Waktu</th>
                    <th class="px-4 py-4 text-right">Total</th>
                    <th class="px-4 py-4 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $wo)
                <tr class="border-b border-gray-100 hover:bg-slate-50 transition-colors cursor-pointer"
                    onclick="window.location='{{ route('work-order.show', $wo->IDWO) }}'"
                    data-status="{{ $wo->StatusWO }}">
                    <td class="px-4 py-4 text-sm text-slate-700 font-mono">{{ $wo->IDWO }}</td>
                    <td class="px-4 py-4 text-sm text-slate-700">{{ $wo->formSA?->customer?->NamaCustomer ?? '-' }}</td>
                    <td class="px-4 py-4 text-sm text-slate-700">{{ $wo->mekanik?->NamaMekanik ?? '-' }}</td>
                    <td class="px-4 py-4 text-sm text-slate-500">{{ $wo->WaktuWO->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-4 text-sm text-slate-700 font-mono text-right">Rp {{ number_format($wo->TotalBayarKeseluruhan, 0, ',', '.') }}</td>
                    <td class="px-4 py-4 text-center">
                        @if($wo->StatusWO === 'Open')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Open</span>
                        @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Selesai</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const table = $('#woTable').DataTable({
        pageLength: 25,
        language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ - _END_ dari _TOTAL_' },
        order: [[3, 'desc']]
    });

    // Global search wiring
    $('#globalSearchBar').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Status tab filtering
    $('.tab-btn').on('click', function() {
        const filter = $(this).data('filter');
        $('.tab-btn').removeClass('bg-white text-slate-800 shadow-sm').addClass('text-slate-500');
        $(this).addClass('bg-white text-slate-800 shadow-sm').removeClass('text-slate-500');

        if (filter === 'all') {
            $.fn.dataTable.ext.search.pop();
            table.draw();
        } else {
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                return $(table.row(dataIndex).node()).data('status') === filter;
            });
            table.draw();
        }
    });
</script>
@endpush
