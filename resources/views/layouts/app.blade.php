<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AHASS Menara Agung')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        sidebar: '#ffffff',
                    }
                }
            }
        }
    </script>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables CSS + JS CDN -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .sidebar-link { transition: all 0.15s ease; }
        .sidebar-link:hover { background: #f8fafc; }
        .sidebar-link.active { background: #eff6ff; color: #1d4ed8; font-weight: 600; border-radius: 0.75rem; }
        .dataTables_wrapper { font-size: 0.875rem; }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 0.5rem 0.75rem; font-size: 0.875rem;
        }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 0.375rem 0.5rem; font-size: 0.875rem;
        }
        table.dataTable thead th {
            font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;
            background: #f8fafc; color: #64748b; border-bottom: 1px solid #f1f5f9;
        }
        table.dataTable tbody td {
            padding-top: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;
            font-size: 0.875rem; color: #334155;
        }
        table.dataTable.no-footer { border-bottom: none; }
        .dataTables_paginate .paginate_button {
            border-radius: 0.5rem !important; border: 1px solid #e2e8f0 !important;
            padding: 0.375rem 0.75rem !important; margin: 0 0.125rem !important;
        }
        .dataTables_paginate .paginate_button.current {
            background: #2563eb !important; color: white !important; border-color: #2563eb !important;
        }
        .dataTables_filter { display: none; }
    </style>

    @stack('styles')
</head>
<body class="bg-slate-50 min-h-screen">

    <!-- Top Navbar -->
    <header class="fixed top-0 inset-x-0 z-40 bg-white border-b border-gray-100 h-16 flex items-center justify-between px-6 ml-64">
        <div class="relative w-72">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input type="text" id="globalSearchBar" placeholder="Cari..."
                   class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-gray-200 rounded-full text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:border-blue-400 focus:bg-white">
        </div>
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-600">Admin</span>
            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-white text-xs"></i>
            </div>
        </div>
    </header>

    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-100 z-50 flex flex-col">
        <div class="flex items-center px-6 py-5 border-b border-gray-100">
            <span class="font-black text-2xl tracking-tight text-slate-800">AHASS <span class="text-blue-600">MENARA AGUNG</span></span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-500 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home w-5 text-center {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                <span>Dashboard</span>
            </a>

            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider px-2 mb-3 mt-3">Master Data</p>

            <a href="{{ route('master-jasa.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-500 {{ request()->routeIs('master-jasa*') ? 'active' : '' }}">
                <i class="fas fa-tools w-5 text-center {{ request()->routeIs('master-jasa*') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                <span>Master Jasa</span>
            </a>

            <a href="{{ route('master-part.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-500 {{ request()->routeIs('master-part*') ? 'active' : '' }}">
                <i class="fas fa-cogs w-5 text-center {{ request()->routeIs('master-part*') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                <span>Master Part</span>
            </a>

            <a href="{{ route('master-mekanik.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-500 {{ request()->routeIs('master-mekanik*') ? 'active' : '' }}">
                <i class="fas fa-user-gear w-5 text-center {{ request()->routeIs('master-mekanik*') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                <span>Master Mekanik</span>
            </a>

            <a href="{{ route('master-customer.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-500 {{ request()->routeIs('master-customer*') ? 'active' : '' }}">
                <i class="fas fa-users w-5 text-center {{ request()->routeIs('master-customer*') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                <span>Master Customer</span>
            </a>

            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider px-2 mb-3 mt-6">Transaction</p>

            <a href="{{ route('form-sa.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-500 {{ request()->routeIs('form-sa*') ? 'active' : '' }}">
                <i class="fas fa-file-alt w-5 text-center {{ request()->routeIs('form-sa*') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                <span>Form Service Advisor</span>
            </a>

            <a href="{{ route('work-order.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-500 {{ request()->routeIs('work-order*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list w-5 text-center {{ request()->routeIs('work-order*') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                <span>Work Order</span>
            </a>
        </nav>

        <div class="px-4 py-4 border-t border-gray-100 text-xs text-slate-400">
            &copy; {{ date('Y') }} AHASS Menara Agung
        </div>
    </aside>

    <!-- Main Content -->
    <main class="ml-64 pt-20 p-8">
        @yield('content')
    </main>

    <!-- Global CSRF setup for AJAX -->
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
