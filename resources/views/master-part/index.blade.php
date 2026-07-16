@extends('layouts.app')

@section('title', 'Master Part')

@section('content')
   <div class="flex items-center justify-between mb-6">
       <div>
           <h2 class="text-lg font-bold text-slate-800">Master Part</h2>
           <p class="text-sm text-slate-500 mt-0.5">Kelola data spare part bengkel</p>
       </div>
       <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg px-5 py-2.5 transition-all shadow-sm inline-flex items-center gap-2 text-sm">
           <i class="fas fa-plus"></i> Tambah Part
       </button>
   </div>

   <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

<table id="partTable" class="min-w-full">
               <thead>
                   <tr>
                       <th>Part Number</th>
                       <th>Nama Part</th>
                       <th>Harga</th>
                       <th>Qty Stock</th>
                       <th>Qty RFS</th>
                       <th>Qty Book</th>
                       <th style="width:100px">Aksi</th>
                   </tr>
               </thead>
           </table>
       </div>
   </div>

   <!-- Modal Part -->
   <div id="partModal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center">
       <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
           <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
               <h3 id="modalTitle" class="text-lg font-semibold text-slate-800">Tambah Part</h3>
               <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
           </div>
           <form id="partForm" class="p-6 space-y-4">
               <input type="hidden" id="editId" name="editId" value="">

               <div>
                   <label class="block text-xs font-medium text-slate-600 mb-1">Part Number</label>
                   <input type="text" id="PartNumber" name="PartNumber" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 42711K59A12" required>
               </div>

               <div>
                   <label class="block text-xs font-medium text-slate-600 mb-1">Nama Part</label>
                   <input type="text" id="NamaPart" name="NamaPart" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Nama spare part" required>
               </div>

               <div>
                   <label class="block text-xs font-medium text-slate-600 mb-1">Harga</label>
                   <input type="number" id="Harga" name="Harga" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="0" min="0" required>
               </div>

               <div class="grid grid-cols-3 gap-4">
                   <div>
                       <label class="block text-xs font-medium text-slate-600 mb-1">Qty Stock</label>
                       <input type="number" id="QtyStock" name="QtyStock" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="0" min="0" required>
                   </div>
                   <div>
                       <label class="block text-xs font-medium text-slate-600 mb-1">Qty RFS</label>
                       <input type="number" id="QtyRFS" name="QtyRFS" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="0" min="0" required>
                   </div>
                   <div>
                       <label class="block text-xs font-medium text-slate-600 mb-1">Qty Book</label>
                       <input type="number" id="QtyBook" name="QtyBook" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="0" min="0" required>
                   </div>
       

               <div class="flex justify-end gap-3 pt-2">
                   <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">Batal</button>
                   <button type="submit" id="saveBtn" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition-colors">Simpan</button>
               </div>
           </form>
       </div>
   </div>

   <div id="loadingOverlay" class="fixed inset-0 z-40 hidden bg-black/10 flex items-center justify-center">
       <div class="bg-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3">
           <i class="fas fa-spinner fa-spin text-indigo-600"></i>
           <span class="text-sm text-slate-700">Memproses...</span>
       </div>
   </div>
@endsection

@push('scripts')
<script>
   let table;

   $(document).ready(function() {
       table = $('#partTable').DataTable({
           processing: true,
           serverSide: false,
           ajax: '{{ route("master-part.data") }}',
           columns: [
               { data: 'PartNumber' },
               { data: 'NamaPart' },
               { data: 'Harga', render: function(d) { return 'Rp ' + Number(d).toLocaleString('id-ID'); } },
               { data: 'QtyStock' },
               { data: 'QtyRFS' },
               { data: 'QtyBook' },
               { data: null, orderable: false, render: function(row) {
                   return `
                       <div class="flex gap-1.5">
                           <button onclick="editPart('${row.PartNumber}')" class="btn-action bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200"><i class="fas fa-edit text-xs"></i></button>
                           <button onclick="deletePart('${row.PartNumber}')" class="btn-action bg-red-50 text-red-600 hover:bg-red-100 border border-red-200"><i class="fas fa-trash text-xs"></i></button>
                       </div>
                   `;
               } }
           ],
           language: { url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' },
           order: [[0, 'asc']],
           pageLength: 25,
       });
   });

   // Global search wiring
   $('#globalSearchBar').on('keyup', function() {
       table.search(this.value).draw();
   });

   function openModal() {
       $('#partForm')[0].reset(); $('#editId').val('');
       $('#modalTitle').text('Tambah Part'); $('#saveBtn').text('Simpan');
       $('#PartNumber').prop('readonly', false);
       $('#partModal').removeClass('hidden');
   }

   function closeModal() { $('#partModal').addClass('hidden'); }
   function showLoading() { $('#loadingOverlay').removeClass('hidden'); }
   function hideLoading() { $('#loadingOverlay').addClass('hidden'); }

   function editPart(id) {
       showLoading();
       $.get('{{ route("master-part.data") }}', function(res) {
           const data = res.data.find(d => d.PartNumber === id);
           if (!data) { hideLoading(); return; }
           $('#editId').val(data.PartNumber);
           $('#PartNumber').val(data.PartNumber).prop('readonly', true);
           $('#NamaPart').val(data.NamaPart);
           $('#Harga').val(data.Harga);
           $('#QtyStock').val(data.QtyStock);
           $('#QtyRFS').val(data.QtyRFS);
           $('#QtyBook').val(data.QtyBook);
           $('#modalTitle').text('Edit Part'); $('#saveBtn').text('Update');
           $('#partModal').removeClass('hidden');
           hideLoading();
       }).fail(function() { hideLoading(); Swal.fire('Error', 'Gagal memuat data', 'error'); });
   }

   $('#partForm').on('submit', function(e) {
       e.preventDefault();
       showLoading();
       const id = $('#editId').val();
       const url = id ? '{{ route("master-part.update", ":id") }}'.replace(':id', id) : '{{ route("master-part.store") }}';
       const method = id ? 'PUT' : 'POST';

       $.ajax({
           url: url, method: method, data: $(this).serialize(),
           success: function(res) {
               closeModal(); table.ajax.reload();
               Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
           },
           error: function(xhr) {
               const errors = xhr.responseJSON?.errors;
               let msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
               if (errors) msg = Object.values(errors).flat().join('<br>');
               Swal.fire({ icon: 'error', title: 'Gagal', html: msg });
           },
           complete: hideLoading
       });
   });

   function deletePart(id) {
       Swal.fire({
           title: 'Hapus data ini?', text: 'Data yang dihapus tidak dapat dikembalikan.',
           icon: 'warning', showCancelButton: true,
           confirmButtonColor: '#dc2626', cancelButtonColor: '#6b7280',
           confirmButtonText: 'Ya, hapus!', cancelButtonText: 'Batal'
       }).then((result) => {
           if (result.isConfirmed) {
               showLoading();
               $.ajax({
                   url: '{{ route("master-part.destroy", ":id") }}'.replace(':id', id), method: 'DELETE',
                   success: function(res) {
                       table.ajax.reload();
                       Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
                   },
                   error: function() { Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menghapus data' }); },
                   complete: hideLoading
               });
           }
       });
   }

   $('#partModal').on('click', function(e) { if (e.target === this) closeModal(); });
</script>
@endpush
