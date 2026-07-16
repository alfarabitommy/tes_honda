# Global Search Bar Implementation Plan

**Goal:** Enable the disabled `Cari...` input in the top navbar to filter all DataTable instances across 6 pages.

**Approach:** Add `id="globalSearchBar"` to the input, hide default DT search via CSS, wire keyup→search in each view's `@push('scripts')`. No AJAX CRUD, SweetAlert, or Tailwind aesthetic changes.

**Constraint:** Zero alteration to existing CRUD logic, modals, or styling classes.

---

### Task 1: Enable + ID the search bar in layout

**File:** `resources/views/layouts/app.blade.php:75`

| Current | Change |
|---------|--------|
| `<input type="text" placeholder="Cari..." disabled ...>` | `<input type="text" id="globalSearchBar" placeholder="Cari..." ...>` |

Remove `disabled` attribute, add `id="globalSearchBar"`, change `text-slate-500` to `text-slate-700` (readable when active).

**Diff:**
```patch
-            <input type="text" placeholder="Cari..." disabled
-                   class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-gray-200 rounded-full text-sm text-slate-500 placeholder-slate-400 focus:outline-none">
+            <input type="text" id="globalSearchBar" placeholder="Cari..."
+                   class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-gray-200 rounded-full text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:border-blue-400 focus:bg-white">
```

---

### Task 2: Hide default DataTable search boxes globally

**File:** `resources/views/layouts/app.blade.php` — inside existing `<style>` block

Add CSS rule to hide the default filter input DataTables generates:

```css
.dataTables_filter { display: none; }
```

**Insert after line 64** (after `.dataTables_paginate .paginate_button.current` block).

---

### Task 3: Add wiring script to all 6 DataTable views

Each view gets a `keyup` listener on `#globalSearchBar` inside its existing `@push('scripts')`.

#### 3a. Master Jasa (`master-jasa/index.blade.php`)

Table var: `let table` (global, assigned in `$(document).ready`). Add after line 107 (inside `$(document).ready` block, after DT init):

```js
    // Global search wiring
    $('#globalSearchBar').on('keyup', function() {
        table.search(this.value).draw();
    });
```

#### 3b. Master Part (`master-part/index.blade.php`)

Same pattern. Add after line 118 (after DT init inside `$(document).ready`).

#### 3c. Master Mekanik (`master-mekanik/index.blade.php`)

Same pattern. Add after line 103.

#### 3d. Master Customer (`master-customer/index.blade.php`)

Same pattern. Add after line 110.

#### 3e. Form SA (`form-sa/index.blade.php`)

**Problem:** DT instance NOT assigned to a variable — `$('#formSaTable').DataTable({...})` without assignment.

**Fix on line 88:** Change from:
```js
    $('#formSaTable').DataTable({
```
To:
```js
    const table = $('#formSaTable').DataTable({
```

Then add wiring after the DT init (after line 91, before `function openGenerateWO`):

```js
    // Global search wiring
    $('#globalSearchBar').on('keyup', function() {
        table.search(this.value).draw();
    });
```

#### 3f. Work Order (`work-order/index.blade.php`)

Table var: `const table` already exists. Add after line 63 (after DT init, before status tabs):

```js
    // Global search wiring
    $('#globalSearchBar').on('keyup', function() {
        table.search(this.value).draw();
    });
```

---

### Files Changed

| File | Change |
|------|--------|
| `resources/views/layouts/app.blade.php` | Enable input + add id (line 75); add CSS rule (style block) |
| `resources/views/master-jasa/index.blade.php` | Add keyup listener (after line 107) |
| `resources/views/master-part/index.blade.php` | Add keyup listener (after line 118) |
| `resources/views/master-mekanik/index.blade.php` | Add keyup listener (after line 103) |
| `resources/views/master-customer/index.blade.php` | Add keyup listener (after line 110) |
| `resources/views/form-sa/index.blade.php` | Change DT init to `const table` (line 88); add keyup listener |
| `resources/views/work-order/index.blade.php` | Add keyup listener (after line 63) |

---

### Verification

1. Visit each page, type in `Cari...` input → DataTable filters in real-time
2. Default DataTable search box no longer visible anywhere
3. CRUD operations (add/edit/delete) still work on master pages
4. Generate WO from Form SA still works
5. Status tab filtering on Work Order still works
