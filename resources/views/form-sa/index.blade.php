@extends('layouts.app')
@section('title', 'Form Service Advisor')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-bold text-slate-800">Form Service Advisor</h2>
            <p class="text-sm text-slate-500 mt-0.5">Daftar form penerimaan service</p>
        </div>
        <a href="{{ route('form-sa.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg px-5 py-2.5 transition-all shadow-sm">
            <i class="fas fa-plus mr-2"></i>Buat Form Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <table id="formSaTable" class="w-full text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-4 text-left text-slate-500 text-xs uppercase font-semibold tracking-wider">ID Form SA</th>
                    <th class="px-4 py-4 text-left text-slate-500 text-xs uppercase font-semibold tracking-wider">Customer</th>
                    <th class="px-4 py-4 text-left text-slate-500 text-xs uppercase font-semibold tracking-wider">No. Plat</th>
                    <th class="px-4 py-4 text-left text-slate-500 text-xs uppercase font-semibold tracking-wider">Waktu</th>
                    <th class="px-4 py-4 text-center text-slate-500 text-xs uppercase font-semibold tracking-wider w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($forms as $form)
                <tr class="border-b border-gray-100 hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-4 text-sm text-slate-700 font-mono">{{ $form->IDFormSA }}</td>
                    <td class="px-4 py-4 text-sm text-slate-700">{{ $form->customer->NamaCustomer ?? '-' }}</td>
                    <td class="px-4 py-4 text-sm text-slate-700 font-mono">{{ $form->NoPlat }}</td>
                    <td class="px-4 py-4 text-sm text-slate-500">{{ $form->WaktuFormSA->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-4 text-center">
                        @if(!$form->workOrder)
                        <button onclick="openGenerateWO('{{ $form->IDFormSA }}')"
                                class="text-xs bg-emerald-100 text-emerald-700 px-3 py-1.5 rounded-lg font-medium hover:bg-emerald-200 transition-colors">
                            <i class="fas fa-play mr-1"></i>Generate WO
                        </button>
                        @else
                        <a href="{{ route('work-order.show', $form->workOrder->IDWO) }}"
                           class="text-xs bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-md font-medium hover:bg-indigo-100 transition-colors">
                            <i class="fas fa-eye mr-1"></i>Lihat WO
                        </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Generate WO Modal -->
<div id="generateWOModal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-4">Generate Work Order</h3>
        <form id="generateWOForm" method="POST">
            @csrf
            <input type="hidden" id="generateFormSAId" name="id">
            <div class="mb-4">
                <label class="block text-xs font-medium text-slate-600 mb-1">Pilih Mekanik</label>
                <select name="IDMekanik" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Pilih Mekanik --</option>
                    @php $mekaniks = \App\Models\MasterMekanik::orderBy('NamaMekanik')->get(); @endphp
                    @foreach($mekaniks as $m)
                    <option value="{{ $m->id }}">{{ $m->NamaMekanik }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeGenerateWO()"
                        class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-lg transition-colors">Batal</button>
                <button type="submit"
                        class="px-5 py-2.5 text-sm bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-all shadow-sm">
                    Generate WO
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const table = $('#formSaTable').DataTable({
        pageLength: 25,
        language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ - _END_ dari _TOTAL_' }
    });

    // Global search wiring
    $('#globalSearchBar').on('keyup', function() {
        table.search(this.value).draw();
    });

    function openGenerateWO(id) {
        $('#generateFormSAId').val(id);
        $('#generateWOModal').removeClass('hidden');
    }

    function closeGenerateWO() {
        $('#generateWOModal').addClass('hidden');
        $('#generateWOForm')[0].reset();
    }

    $('#generateWOModal').on('click', function(e) {
        if (e.target === this) closeGenerateWO();
    });

    $('#generateWOForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#generateFormSAId').val();
        if (!id) return;

        Swal.fire({
            title: 'Generate Work Order?',
            text: 'WO akan dibuat dari Form ' + id,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            confirmButtonText: 'Ya, Generate!',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: '/form-sa/' + id + '/generate-wo',
                method: 'POST',
                data: $(this).serialize(),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend: () => Swal.showLoading(),
                success: (res) => {
                    Swal.fire({ icon: 'success', title: 'WO berhasil dibuat!', timer: 1000, showConfirmButton: false })
                    .then(() => { window.location.href = res.redirect_url; });
                },
                error: (xhr) => {
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: xhr.responseJSON?.message || 'Terjadi kesalahan' });
                }
            });
        });
    });
</script>
@endpush
