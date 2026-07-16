# UI/UX Overhaul — GXON HR Dashboard Style

> **For Hermes:** Execute tasks sequentially, verify each before proceeding.

**Goal:** Redesign all Blade views to match the "GXON HR Dashboard" aesthetic (clean SaaS, slate-50 bg, white cards, blue-600 accent) without breaking any jQuery AJAX logic, DataTables init, or endpoint URLs.

**Architecture:** Tailwind CDN (no build step). Color palette switch: `indigo` → `blue-600`, dark sidebar → white sidebar, `rounded-lg` → `rounded-2xl` cards.

**Tech Stack:** Laravel Blade, Tailwind CDN, jQuery, DataTables 1.13.8, SweetAlert2, Font Awesome 6.

---

## Invariants — DO NOT TOUCH

- All `<form id="...">` attributes — exact string match
- All `<button id="...">` / `<a id="...">` attributes — exact string match
- All `$.ajax(...)` calls and `$.post(...)` calls — URLs, methods, data
- All DataTable init blocks — table IDs, column configs, AJAX URLs, language config
- All route helper calls (`{{ route(...) }}`) — path names, parameters
- All `@push('scripts')` / `@endpush` boundaries
- All `$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': ... } })` in layout
- All `$('#modalId').on('click', function(e) { if (e.target === this) closeModal(); })` — selector and logic
- All `Swal.fire(...)` calls — exactly as-is
- All `function openModal()`, `closeModal()`, `showLoading()`, `hideLoading()` — exactly as-is
- All `onclick="..."` inline handlers — exactly as-is

---

## Files to Modify

1. `resources/views/layouts/app.blade.php`
2. `resources/views/work-order/index.blade.php`
3. `resources/views/work-order/show.blade.php`
4. `resources/views/form-sa/index.blade.php`
5. `resources/views/form-sa/create.blade.php`
6. `resources/views/master-customer/index.blade.php`
7. `resources/views/master-mekanik/index.blade.php`
8. `resources/views/master-part/index.blade.php`
9. `resources/views/master-jasa/index.blade.php`

---

## Task 1: Overhaul Layout (`layouts/app.blade.php`)

**Objective:** Replace dark sidebar with white sidebar + top navbar. Logo to text. Color palette to blue-600.

### Step 1: Replace Tailwind config

Replace the `<script> tailwind.config = { ... } </script>` block with:

```html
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
```

### Step 2: Replace `<style>` block

Replace existing `body`, `.sidebar-link`, `.btn-action` styles with:

```html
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
</style>
```

### Step 3: Replace `<body>` and sidebar

Replace entire `<body class="bg-gray-50 min-h-screen">` through `</aside>` with:

```html
<body class="bg-slate-50 min-h-screen">

    <!-- Top Navbar -->
    <header class="fixed top-0 inset-x-0 z-40 bg-white border-b border-gray-100 h-16 flex items-center justify-between px-6 ml-64">
        <div class="relative w-72">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input type="text" placeholder="Cari..." disabled
                   class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-gray-200 rounded-full text-sm text-slate-500 placeholder-slate-400 focus:outline-none">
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
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider px-2 mb-3">Master Data</p>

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
```

### Step 4: Replace main content area

Replace `<main class="ml-64 p-8">` with:

```html
<main class="ml-64 pt-20 p-8">
```

### Step 5: Verify invariants

After edit, verify these are preserved:
- `$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': ... } })` block
- `@stack('scripts')`
- All `@yield` / `@stack` directives

---

## Task 2: Overhaul Work Order Index

**Objective:** Card wrapper, table header restyle, status badge pill restyle.

### Step 1: Replace card/table wrapper

Replace `<div class="max-w-6xl mx-auto">` through the `</table>` closing div with:

```html
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-bold text-slate-800">Work Order</h2>
            <p class="text-sm text-slate-500 mt-0.5">Daftar work order bengkel</p>
        </div>
    </div>

    <!-- Status tabs -->
    <div class="flex gap-1 mb-4 bg-white rounded-xl p-1 w-fit text-sm shadow-sm border border-gray-100" id="statusTabs">
        <button data-filter="all" class="tab-btn px-4 py-2 rounded-lg font-medium transition-colors bg-blue-600 text-white shadow-sm">All</button>
        <button data-filter="Open" class="tab-btn px-4 py-2 rounded-lg font-medium transition-colors text-slate-500 hover:text-slate-800">Open</button>
        <button data-filter="Selesai" class="tab-btn px-4 py-2 rounded-lg font-medium transition-colors text-slate-500 hover:text-slate-800">Selesai</button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <table id="woTable" class="w-full text-sm">
            <thead>
                <tr>
                    <th class="px-4 py-3 text-left">ID WO</th>
                    <th class="px-4 py-3 text-left">Customer</th>
                    <th class="px-4 py-3 text-left">Mekanik</th>
                    <th class="px-4 py-3 text-left">Waktu</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $wo)
                <tr class="hover:bg-slate-50 transition-colors cursor-pointer"
                    onclick="window.location='{{ route('work-order.show', $wo->IDWO) }}'"
                    data-status="{{ $wo->StatusWO }}">
                    <td class="px-4 font-mono text-xs text-slate-700">{{ $wo->IDWO }}</td>
                    <td class="px-4 text-slate-700">{{ $wo->formSA?->customer?->NamaCustomer ?? '-' }}</td>
                    <td class="px-4 text-slate-700">{{ $wo->mekanik?->NamaMekanik ?? '-' }}</td>
                    <td class="px-4 text-slate-500">{{ $wo->WaktuWO->format('d/m/Y H:i') }}</td>
                    <td class="px-4 text-right font-mono text-slate-700">Rp {{ number_format($wo->TotalBayarKeseluruhan, 0, ',', '.') }}</td>
                    <td class="px-4 text-center">
                        @if($wo->StatusWO === 'Open')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Open</span>
                        @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Selesai</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
```

### Step 2: Update tab button JS classes

Replace the tab button class toggle in the script:

OLD:
```js
$('.tab-btn').removeClass('bg-white text-gray-800 shadow-sm').addClass('text-gray-600');
$(this).addClass('bg-white text-gray-800 shadow-sm').removeClass('text-gray-600');
```

NEW:
```js
$('.tab-btn').removeClass('bg-blue-600 text-white shadow-sm').addClass('text-slate-500');
$(this).addClass('bg-blue-600 text-white shadow-sm').removeClass('text-slate-500');
```

### Step 3: Verify invariants

- `#woTable`, `#statusTabs` IDs preserved
- DataTable init block intact
- `$('.tab-btn')` click handler intact
- All route helpers preserved

---

## Task 3: Overhaul Work Order Show

**Objective:** Card wrapper restyle, badge restyle, button color to blue-600.

### Step 1: Replace WO header card

Replace the `<div class="bg-white rounded-lg border...">` wrapper (lines 13-40) classes:
- `rounded-lg border border-gray-200` → `rounded-2xl shadow-sm border border-gray-100`
- Status badge: remove `border border-amber-200` / `border border-emerald-200` (keep inner classes)
- Total text: `text-gray-800` → `text-slate-800`

### Step 2: Replace detail table and action panel cards

For the detail table card (line 45):
- `rounded-lg border border-gray-200` → `rounded-2xl shadow-sm border border-gray-100`
- Header text: `text-gray-800` → `text-slate-800`

For action panel cards (Add Jasa, Add Part):
- `rounded-lg border border-gray-200` → `rounded-2xl shadow-sm border border-gray-100`
- Section titles: `text-gray-800` → `text-slate-800`

### Step 3: Button color updates

- `#btnAddJasa`: `bg-blue-600` → keep (already blue-600)
- `#btnAddPart`: `bg-purple-600` → `bg-blue-600 hover:bg-blue-700`
- `#btnCompleteWO`: `bg-emerald-600` → keep (differentiate complete action)

### Step 4: Update detail badge in refreshUI()

In the JavaScript `refreshUI()` function, update the badge HTML to match new pill style:
- `bg-blue-50 text-blue-700` → `bg-blue-100 text-blue-700`
- `bg-purple-50 text-purple-700` → `bg-blue-100 text-blue-700` (Part badge same color as Jasa)

### Step 5: Verify invariants

- `#addJasaForm`, `#addPartForm`, `#btnAddJasa`, `#btnAddPart`, `#btnCompleteWO` IDs preserved
- `#woStatus`, `#woTotalText`, `#woTotalJasa`, `#woTotalPart` IDs preserved
- `#detailTable`, `#detailBody`, `#detailCount`, `#detailEmpty` IDs preserved
- All `$.post(...)` URLs preserved
- `refreshUI()` function logic preserved
- WO_ID constant preserved

---

## Task 4: Overhaul Form SA Index

**Objective:** Card wrapper, table restyle, button to blue-600.

### Step 1: Replace card/table wrapper

- `bg-white rounded-lg border border-gray-200 overflow-hidden` → `bg-white rounded-2xl shadow-sm border border-gray-100 p-6`
- Header text: `text-gray-800` → `text-slate-800`
- Subtitle: `text-gray-500` → `text-slate-500`
- Button: `bg-primary` → `bg-blue-600 hover:bg-blue-700`
- Generate WO button: `bg-emerald-50 text-emerald-700` → keep (different action)
- Lihat WO button: `bg-indigo-50 text-indigo-700` → `bg-blue-50 text-blue-700`

### Step 2: Generate WO modal restyle

- Modal card: `rounded-lg` → `rounded-2xl`
- Submit button: `bg-emerald-600` → keep

### Step 3: Verify invariants

- `#formSaTable` ID preserved
- `#generateWOModal`, `#generateWOForm`, `#generateFormSAId` IDs preserved
- `openGenerateWO()`, `closeGenerateWO()` functions preserved
- DataTable init block intact
- AJAX POST to `/form-sa/.../generate-wo` preserved

---

## Task 5: Overhaul Form SA Create

**Objective:** Card wrapper restyle, form input restyle, button to blue-600.

### Step 1: Replace card wrapper

- `bg-white rounded-lg border border-gray-200 p-6` → `bg-white rounded-2xl shadow-sm border border-gray-100 p-6`
- Title: `text-gray-800` → `text-slate-800`
- ID preview box: `bg-gray-50 rounded-lg border border-gray-200` → `bg-slate-50 rounded-xl border border-gray-100`
- Form inputs: `border-gray-300` → `border-gray-200`, `focus:ring-primary focus:border-primary` → `focus:ring-blue-500 focus:border-blue-500`
- Submit button: `bg-primary` → `bg-blue-600 hover:bg-blue-700`

### Step 2: Verify invariants

- Form action `{{ route('form-sa.store') }}` preserved
- Method `POST` preserved
- `@csrf` preserved
- All input names preserved

---

## Task 6: Overhaul Master Customer

**Objective:** Card wrapper, button to blue-600, modal restyle.

### Step 1: Replace header + card

- Title: `text-gray-800` → `text-slate-800`, `text-2xl font-bold` → `text-lg font-bold`
- Subtitle: `text-gray-500` → `text-slate-500`
- Add button: `bg-indigo-600 hover:bg-indigo-700` → `bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg px-5 py-2.5`
- Card: `bg-white rounded-xl shadow-sm border border-gray-200` → `bg-white rounded-2xl shadow-sm border border-gray-100`

### Step 2: Modal restyle

- Modal card: `rounded-xl` → `rounded-2xl`
- Modal header text: `text-gray-800` → `text-slate-800`
- Form inputs: `border-gray-300` → `border-gray-200`, `focus:ring-indigo-500 focus:border-indigo-500` → `focus:ring-blue-500 focus:border-blue-500`
- Save button: `bg-indigo-600 hover:bg-indigo-700` → `bg-blue-600 hover:bg-blue-700`
- Cancel button: keep

### Step 3: Table header restyle

- Remove inline `class="min-w-full"` from `<table>` — styled by DataTables CSS now
- `<thead>` inner: remove inline classes, DataTables CSS handles it

### Step 4: Verify invariants

- `#customerTable`, `#customerModal`, `#customerForm`, `#editId` IDs preserved
- `#modalTitle`, `#saveBtn`, `#loadingOverlay` IDs preserved
- `openModal()`, `closeModal()`, `showLoading()`, `hideLoading()` functions preserved
- `editCustomer()`, `deleteCustomer()` functions preserved
- Form submit handler `$('#customerForm').on('submit', ...)` preserved
- Modal outside-click handler preserved
- DataTable init block with `ajax: '{{ route("master-customer.data") }}'` preserved

---

## Task 7: Overhaul Master Mekanik

**Objective:** Same pattern as Master Customer.

### Step 1: Apply identical changes as Task 6

- Title: `text-slate-800 text-lg font-bold`
- Subtitle: `text-slate-500`
- Add button: `bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg px-5 py-2.5`
- Card: `rounded-2xl shadow-sm border border-gray-100`
- Modal: `rounded-2xl`, inputs `border-gray-200 focus:ring-blue-500`, save `bg-blue-600`
- Table header: remove inline classes

### Step 2: Verify invariants

- `#mekanikTable`, `#mekanikModal`, `#mekanikForm`, `#editId` IDs preserved
- All function names preserved
- DataTable AJAX URL preserved
- Form submit handler preserved

---

## Task 8: Overhaul Master Part

**Objective:** Same pattern as Master Customer + grid layout for qty fields.

### Step 1: Apply identical card/button/modal changes as Task 6

### Step 2: Verify invariants

- `#partTable`, `#partModal`, `#partForm`, `#editId` IDs preserved
- Edit function uses `PartNumber` as key (not `id`) — preserve this
- All quantity field names preserved
- DataTable column render for `QtyStock`, `QtyRFS`, `QtyBook` preserved

---

## Task 9: Overhaul Master Jasa

**Objective:** Same pattern as Master Customer.

### Step 1: Apply identical card/button/modal changes as Task 6

### Step 2: Verify invariants

- `#jasaTable`, `#jasaModal`, `#jasaForm`, `#editId` IDs preserved
- Edit function uses `IDJob` as key — preserve this
- DataTable AJAX URL preserved

---

## Global Verification Checklist

After ALL tasks complete, run:

```bash
# Verify no broken Blade syntax
php artisan view:clear

# Verify all IDs still exist across all views
grep -rn 'id="customerTable"\|id="mekanikTable"\|id="partTable"\|id="jasaTable"\|id="woTable"\|id="formSaTable"' resources/views/
grep -rn 'id="customerForm"\|id="mekanikForm"\|id="partForm"\|id="jasaForm"\|id="addJasaForm"\|id="addPartForm"\|id="generateWOForm"' resources/views/
grep -rn 'id="btnAddJasa"\|id="btnAddPart"\|id="btnCompleteWO"' resources/views/
grep -rn 'id="customerModal"\|id="mekanikModal"\|id="partModal"\|id="jasaModal"\|id="generateWOModal"' resources/views/

# Verify no broken route references
grep -rn "route('" resources/views/
```

---

## Rollback Strategy

If anything breaks, revert to git HEAD:
```bash
git checkout -- resources/views/
```
