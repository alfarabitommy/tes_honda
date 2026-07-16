@extends('layouts.app')

@section('title', 'Master Jasa')

@section('content')
   <div class="flex items-center justify-between mb-6">
       <div>
           <h2 class="text-lg font-bold text-slate-800">Master Jasa</h2>
           <p class="text-sm text-slate-500 mt-0.5">Kelola data jasa perbaikan bengkel</p>
       </div>
       <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg px-5 py-2.5 transition-all shadow-sm inline-flex items-center gap-2 text-sm">
           <i class="fas fa-plus"></i> Tambah Jasa
       </button>
   </div>

   <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

<table id="jasaTable" class="min-w-full">
               <thead>
                   <tr>
                       <th>ID Job</th>
                       <th>Kode Motor</th>
                       <th>Keterangan</th>
                       <th>Harga</th>
                       <th style="width:100px">Aksi</th>
                   </tr>
               </thead>
           </table>
   </div>

   <!-- Modal -->
   <div id="jasaModal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center">
       <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
           <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
               <h3 id="modalTitle" class="text-lg font-semibold text-slate-800">Tambah Jasa</h3>
               <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
           </div>
           <form id="jasaForm" class="p-6 space-y-4">
               <input type="hidden" id="editId" name="editId" value="">

               <div>
                   <label class="block text-xs font-medium text-slate-600 mb-1">ID Job</label>
                   <input type="text" id="IDJob" name="IDJob" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 00000BL063" required>
               </div>

               <div>
                   <label class="block text-xs font-medium text-slate-600 mb-1">Kode Motor</label>
                   <input type="text" id="KodeMotor" name="KodeMotor" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: BL-063" required>
               </div>

               <div>
                   <label class="block text-xs font-medium text-slate-600 mb-1">Keterangan</label>
                   <input type="text" id="Keterangan" name="Keterangan" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Deskripsi jasa" required>
               </div>

               <div>
                   <label class="block text-xs font-medium text-slate-600 mb-1">Harga</label>
                   <input type="number" id="Harga" name="Harga" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="0" min="0" required>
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
       table = $('#jasaTable').DataTable({
           processing: true,
           serverSide: false,
           ajax: '{{ route("master-jasa.data") }}',
           columns: [
               { data: 'IDJob' },
               { data: 'KodeMotor' },
               { data: 'Keterangan' },
               { data: 'Harga', render: function(d) { return 'Rp ' + Number(d).toLocaleString('id-ID'); } },
               { data: null, orderable: false, render: function(row) {
                   return `
                       <div class="flex gap-1.5">
                           <button onclick="editJasa('${row.IDJob}')" class="btn-action bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200">
                               <i class="fas fa-edit text-xs"></i>
                           </button>
                           <button onclick="deleteJasa('${row.IDJob}')" class="btn-action bg-red-50 text-red-600 hover:bg-red-100 border border-red-200">
                               <i class="fas fa-trash text-xs"></i>
                           </button>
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
       $('#jasaForm')[0].reset();
       $('#editId').val('');
       $('#modalTitle').text('Tambah Jasa');
       $('#saveBtn').text('Simpan');
       $('#IDJob').prop('readonly', false);
       $('#jasaModal').removeClass('hidden');
   }

   function closeModal() {
       $('#jasaModal').addClass('hidden');
   }

   function showLoading() { $('#loadingOverlay').removeClass('hidden'); }
   function hideLoading() { $('#loadingOverlay').addClass('hidden'); }

   function editJasa(id) {
       showLoading();
       $.get('{{ route("master-jasa.data") }}', function(res) {
           const data = res.data.find(d => d.IDJob === id);
           if (!data) { hideLoading(); return; }
           $('#editId').val(data.IDJob);
           $('#IDJob').val(data.IDJob).prop('readonly', true);
           $('#KodeMotor').val(data.KodeMotor);
           $('#Keterangan').val(data.Keterangan);
           $('#Harga').val(data.Harga);
           $('#modalTitle').text('Edit Jasa');
           $('#saveBtn').text('Update');
           $('#jasaModal').removeClass('hidden');
           hideLoading();
       }).fail(function() { hideLoading(); Swal.fire('Error', 'Gagal memuat data', 'error'); });
   }

   $('#jasaForm').on('submit', function(e) {
       e.preventDefault();
       showLoading();

       const id = $('#editId').val();
       const url = id ? '{{ route("master-jasa.update", ":id") }}'.replace(':id', id) : '{{ route("master-jasa.store") }}';
       const method = id ? 'PUT' : 'POST';

       $.ajax({
           url: url,
           method: method,
           data: $(this).serialize(),
           success: function(res) {
               closeModal();
               table.ajax.reload();
               Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
           },
           error: function(xhr) {
               const errors = xhr.responseJSON?.errors;
               let msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
               if (errors) {
                   msg = Object.values(errors).flat().join('<br>');
               }
               Swal.fire({ icon: 'error', title: 'Gagal', html: msg });
           },
           complete: hideLoading
       });
   });

   function deleteJasa(id) {
       Swal.fire({
           title: 'Hapus data ini?',
           text: 'Data yang dihapus tidak dapat dikembalikan.',
           icon: 'warning',
           showCancelButton: true,
           confirmButtonColor: '#dc2626',
           cancelButtonColor: '#6b7280',
           confirmButtonText: 'Ya, hapus!',
           cancelButtonText: 'Batal'
       }).then((result) => {
           if (result.isConfirmed) {
               showLoading();
               $.ajax({
                   url: '{{ route("master-jasa.destroy", ":id") }}'.replace(':id', id),
                   method: 'DELETE',
                   success: function(res) {
                       table.ajax.reload();
                       Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
                   },
                   error: function() {
                       Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menghapus data' });
                   },
                   complete: hideLoading
               });
           }
       });
   }

   // Close modal on outside click
   $('#jasaModal').on('click', function(e) {
       if (e.target === this) closeModal();
   });
</script>
@endpush

