@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-100 via-indigo-100 to-purple-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg border-b-2 border-pink-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <!-- Logo dan Nama Toko -->
                    <div class="flex-shrink-0 flex items-center">
                        <div class="h-10 w-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-lg">IC</span>
                        </div>
                        <h1 class="ml-3 text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                            Ilmaa Collections
                        </h1>
                    </div>
                </div>

                <!-- User Info -->
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-700">Admin</p>
                        <p class="text-xs text-gray-500">Panel Administrator</p>
                    </div>
                    <div class="h-8 w-8 bg-gradient-to-r from-pink-400 to-purple-500 rounded-full flex items-center justify-center">
                        <span class="text-white text-sm font-semibold">A</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <div class="min-h-screen bg-gradient-to-br from-pink-100 via-purple-100 to-indigo-100 py-10 px-4">
                <div class="max-w-5xl mx-auto bg-white shadow-lg rounded-2xl p-6">
                    <h2 class="text-2xl font-semibold text-indigo-600 mb-6">Manajemen Kategori</h2>

                    <!-- Header Section with Add Button -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <div class="flex items-center text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            <span class="text-sm font-medium">Kelola kategori produk Anda</span>
                        </div>
                        <a href="{{ route('admin.kategori.create') }}"
                           class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-semibold px-6 py-2.5 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Kategori
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Custom DataTable Controls -->
                    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-4">
                        <!-- Entries per page -->
                        <div class="flex items-center space-x-3">
                            <label class="text-sm font-medium text-gray-600">Tampilkan</label>
                            <select id="entriesSelect" class="border border-gray-300 rounded-lg pl-3 pr-8 py-1.5 text-sm bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                            <span class="text-sm text-gray-600">kategori per halaman</span>
                        </div>

                        <!-- Search -->
                        <div class="flex items-center space-x-3">
                            <label class="text-sm font-medium text-gray-600">Cari Kategori:</label>
                            <div class="relative">
                                <input type="search" id="searchInput" placeholder="Masukkan nama kategori..." 
                                       class="border border-gray-300 rounded-lg pl-10 pr-4 py-1.5 text-sm bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent w-64">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Kategori -->
                    <div class="overflow-x-auto shadow-sm rounded-lg border border-gray-200">
                        <table id="kategoriTable" class="w-full border-collapse text-sm text-left text-gray-700">
                            <thead class="bg-gradient-to-r from-indigo-50 to-purple-50 text-indigo-700">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">No</th>
                                    <th class="px-6 py-4 font-semibold">Nama Kategori</th>
                                    <th class="px-6 py-4 font-semibold">Tanggal Dibuat</th>
                                    <th class="px-6 py-4 font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($kategoris as $kategori)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-6 py-4 font-medium text-gray-500">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div class="h-8 w-8 bg-gradient-to-r from-pink-100 to-purple-100 rounded-lg flex items-center justify-center mr-3">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                                    </svg>
                                                </div>
                                                <span class="font-medium text-gray-900">{{ $kategori->nama }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-gray-500">
                                            {{ $kategori->created_at ? $kategori->created_at->format('d M Y') : '-' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-3">
                                                <!-- Tombol Edit -->
                                                <a href="{{ route('admin.kategori.edit', $kategori) }}"
                                                   class="inline-flex items-center px-3 py-2 bg-indigo-100 text-indigo-700 hover:bg-indigo-200 rounded-lg text-xs font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                    </svg>
                                                    Edit
                                                </a>

                                                <!-- Tombol Hapus -->
                                                <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini? Semua produk dalam kategori ini akan terpengaruh.');" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex items-center px-3 py-2 bg-red-100 text-red-600 hover:bg-red-200 rounded-lg text-xs font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-12">
                                            <div class="flex flex-col items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                                </svg>
                                                <p class="text-gray-500 text-sm font-medium">Belum ada kategori tersedia</p>
                                                <p class="text-gray-400 text-xs mt-1">Tambahkan kategori pertama Anda</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Custom Pagination -->
                    <div class="flex flex-col sm:flex-row justify-between items-center mt-6 gap-4">
                        <div class="text-sm text-gray-600" id="tableInfo">
                            <!-- Info akan diisi oleh JavaScript -->
                        </div>
                        <div class="flex items-center space-x-1" id="tablePagination">
                            <!-- Pagination akan diisi oleh JavaScript -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 mt-auto">
                <div class="max-w-7xl mx-auto py-6 px-8">
                    <div class="flex flex-col md:flex-row justify-center items-center text-center">
                        <div>
                            <p class="text-sm text-gray-600">
                                © 2025 Ilmaa Collections. All rights reserved.
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                Admin Panel v1.0 
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</div>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<style>
    /* Hide default DataTables controls */
    #kategoriTable_length,
    #kategoriTable_filter,
    #kategoriTable_info,
    #kategoriTable_paginate {
        display: none;
    }
    
    /* Custom pagination styles */
    .pagination-btn {
        @apply px-3 py-1.5 text-sm border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition-colors duration-150;
    }
    
    .pagination-btn.active {
        @apply bg-indigo-500 text-white border-indigo-500 hover:bg-indigo-600;
    }
    
    .pagination-btn.disabled {
        @apply bg-gray-100 text-gray-400 cursor-not-allowed hover:bg-gray-100;
    }
</style>

<script>
    $(document).ready(function () {
        // Initialize DataTable
        var table = $('#kategoriTable').DataTable({
            "language": {
                "search": "",
                "lengthMenu": "",
                "zeroRecords": "Kategori tidak ditemukan",
                "info": "",
                "infoEmpty": "",
                "infoFiltered": "",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "›",
                    "previous": "‹"
                }
            },
            "columnDefs": [
                { "orderable": false, "targets": [0, 3] }
            ],
            "pageLength": 10,
            "dom": 'rt',
            "order": [[ 1, 'asc' ]]
        });

        // Custom search
        $('#searchInput').on('keyup', function () {
            table.search(this.value).draw();
            updateTableInfo();
            updateRowNumbers();
        });

        // Custom entries per page
        $('#entriesSelect').on('change', function () {
            table.page.len(parseInt(this.value)).draw();
            updateTableInfo();
            updatePagination();
            updateRowNumbers();
        });

        // Update table info
        function updateTableInfo() {
            var info = table.page.info();
            var infoText = '';
            
            if (info.recordsDisplay > 0) {
                infoText = `Menampilkan ${info.start + 1} sampai ${info.end} dari ${info.recordsDisplay} kategori`;
                if (info.recordsTotal !== info.recordsDisplay) {
                    infoText += ` (difilter dari ${info.recordsTotal} total kategori)`;
                }
            } else {
                infoText = 'Tidak ada kategori tersedia';
            }
            
            $('#tableInfo').text(infoText);
        }

        // Update pagination with numbering fix
        function updatePagination() {
            var info = table.page.info();
            var pagination = $('#tablePagination');
            pagination.empty();

            if (info.pages <= 1) return;

            // Previous button
            var prevBtn = $('<button class="pagination-btn rounded-l-lg">‹ Sebelumnya</button>');
            if (info.page === 0) prevBtn.addClass('disabled');
            else prevBtn.on('click', function () { 
                table.page('previous').draw(false); 
                updateTableInfo(); 
                updatePagination(); 
                updateRowNumbers();
            });
            pagination.append(prevBtn);

            // Page numbers
            var start = Math.max(0, info.page - 2);
            var end = Math.min(info.pages - 1, info.page + 2);

            for (var i = start; i <= end; i++) {
                var pageBtn = $(`<button class="pagination-btn">${i + 1}</button>`);
                if (i === info.page) pageBtn.addClass('active');
                else pageBtn.on('click', (function(page) {
                    return function() { 
                        table.page(page).draw(false); 
                        updateTableInfo(); 
                        updatePagination(); 
                        updateRowNumbers();
                    };
                })(i));
                pagination.append(pageBtn);
            }

            // Next button
            var nextBtn = $('<button class="pagination-btn rounded-r-lg">Selanjutnya ›</button>');
            if (info.page === info.pages - 1) nextBtn.addClass('disabled');
            else nextBtn.on('click', function () { 
                table.page('next').draw(false); 
                updateTableInfo(); 
                updatePagination(); 
                updateRowNumbers();
            });
            pagination.append(nextBtn);
        }

        // Function to update row numbers based on current page
        function updateRowNumbers() {
            var info = table.page.info();
            $('#kategoriTable tbody tr').each(function(index) {
                if (!$(this).find('td').hasClass('dataTables_empty')) {
                    var rowNumber = info.start + index + 1;
                    $(this).find('td:first-child').text(rowNumber);
                }
            });
        }

        // Initial update
        updateTableInfo();
        updatePagination();
        updateRowNumbers();

        // Update on table redraw
        table.on('draw', function () {
            updateTableInfo();
            updatePagination();
            updateRowNumbers();
        });
    });
</script>
@endsection