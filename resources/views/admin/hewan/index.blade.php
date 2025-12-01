@extends('layouts.admin')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Data Hewan</h2>
            <p class="text-sm text-gray-500 mt-1">Daftar hewan yang tersedia untuk diadopsi</p>
        </div>
        <a href="{{ route('admin.hewan.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg transition shadow-sm hover:shadow focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Tambah Hewan
        </a>
    </div>

    <div class="p-6">
        @if(session('success'))
            <div class="mb-6 p-3 bg-green-50 text-green-700 rounded-lg border border-green-200 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if($hewan->isEmpty())
            <div class="text-center py-12">
                <div class="w-16 h-16 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-800">Belum ada data hewan</h3>
                <p class="text-gray-500 mt-1">Mulai tambahkan hewan yang tersedia untuk diadopsi.</p>
                <a href="{{ route('admin.hewan.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">+ Tambah Hewan Pertama</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table id="example" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gender</th>    
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ras</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Umur</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                           <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($hewan as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-4 whitespace-nowrap text-gray-600">{{ $loop->iteration }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" 
                                         alt="{{ $item->nama }}" 
                                         class="w-12 h-12 rounded-lg object-cover border border-gray-200 shadow-sm">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap font-medium text-gray-800">{{ $item->nama }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-gray-600">{{ $item->jenis }}</td>
                             <td class="px-4 py-4 whitespace-nowrap text-gray-600">{{ $item->gender }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-gray-600">{{ $item->ras }}</td>
                          <!-- Kolom Umur (hanya umur) -->
<td class="px-4 py-4 whitespace-nowrap text-gray-600">{{ $item->umur }}</td>

<!-- Kolom Status (baru) -->
<td class="px-4 py-4 whitespace-nowrap">
    <form action="{{ route('admin.hewan.update-status', $item->id) }}" method="POST" class="inline">
        @csrf
        <input type="hidden" name="status" value="tersedia">
        <button type="submit" class="text-xs px-2 py-1 rounded {{ $item->status == 'tersedia' ? 'bg-green-100 text-green-800 font-bold' : 'bg-gray-200 text-gray-600' }}">
            Tersedia
        </button>
    </form>
    <form action="{{ route('admin.hewan.update-status', $item->id) }}" method="POST" class="inline ml-1">
        @csrf
        <input type="hidden" name="status" value="sudah diadopsi">
        <button type="submit" class="text-xs px-2 py-1 rounded {{ $item->status == 'sudah diadopsi' ? 'bg-red-100 text-red-800 font-bold' : 'bg-gray-200 text-gray-600' }}">
            Sudah Diadopsi
        </button>
    </form>
</td>

<!-- Kolom Aksi (tetap) -->
<td class="px-4 py-4 whitespace-nowrap text-sm">
    <a href="{{ route('admin.hewan.edit', $item) }}" class="text-blue-600 hover:text-blue-800 font-medium mr-3">Edit</a>
    <form action="{{ route('admin.hewan.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data hewan ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
    </form>
</td>

                            
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>


<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<style>
div.dataTables_length label {
    width: auto;
    float: left;
    text-align: left;
    margin-right: 1rem;
}
div.dataTables_filter label {
    float: right;
    width: auto;
}
div.dataTables_info {
    padding-top: 8px;
}
div.dataTables_paginate {
    float: right;
    margin: 0;
}
table {
    margin: 1em 0;
    clear: both;
}
</style>

<script>
$(document).ready(function() {
    $('#example').DataTable({
        "dom": "<'row'<'col-sm-6'l><'col-sm-6'f>>" +
               "<'row'<'col-sm-12'tr>>" +
               "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada data",
            "paginate": {
                "previous": "‹ Sebelumnya",
                "next": "Berikutnya ›"
            }
        },
        "columnDefs": [
    { "orderable": false, "targets": [0, 1, -2, -1] } // Nonaktifkan sorting di: No, Foto, Status, Aksi
]
    });

    $.extend($.fn.dataTableExt.oStdClasses, {
        "sSortAsc": "header headerSortDown",
        "sSortDesc": "header headerSortUp",
        "sSortable": "header"
    });
});
</script>

@endsection