<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'Product Catalog')</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('products.index') }}">Product Catalog</a>
    <div>
      <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
    </div>
  </div>
</nav>

<div class="container">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const selectAll = document.getElementById('select-all');
  if (selectAll) {
    selectAll.addEventListener('change', function () {
      document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = selectAll.checked);
    });
  }

  const selectAllTrash = document.getElementById('select-all-trashed');
  if (selectAllTrash) {
    selectAllTrash.addEventListener('change', function () {
      document.querySelectorAll('.row-checkbox-trashed').forEach(cb => cb.checked = selectAllTrash.checked);
    });
  }

  const bulkForm = document.getElementById('bulk-action-form');
  if (bulkForm) {
    bulkForm.addEventListener('submit', function (e) {
      const sel = document.getElementById('bulk-action-select');
      if (!sel.value) {
        e.preventDefault();
        alert('Select a bulk action first.');
        return;
      }
      if (!document.querySelectorAll('input[name="ids[]"]:checked').length) {
        e.preventDefault();
        alert('Select at least one product.');
        return;
      }
      if (sel.value === 'delete' && !confirm('Move selected products to trash?')) {
        e.preventDefault();
      }
    });
  }

  const bulkFormTrashed = document.getElementById('bulk-action-form-trashed');
  if (bulkFormTrashed) {
    bulkFormTrashed.addEventListener('submit', function (e) {
      const sel = document.getElementById('bulk-action-select-trashed');
      if (!sel.value) {
        e.preventDefault();
        alert('Select a bulk action first.');
        return;
      }
      if (!document.querySelectorAll('input[name="ids[]"]:checked').length) {
        e.preventDefault();
        alert('Select at least one product.');
        return;
      }
      if (sel.value === 'force-delete' && !confirm('Permanently delete selected products? This cannot be undone.')) {
        e.preventDefault();
      }
    });
  }
});
function confirmAndDelete(id, message = 'Are you sure?') {
  if (!confirm(message)) {
    return;
  }

  const form = document.createElement('form');
  form.method = 'POST';
  form.action = `/products/${id}`;
  form.style.display = 'none';

  const tokenInput = document.createElement('input');
  tokenInput.type = 'hidden';
  tokenInput.name = '_token';
  tokenInput.value = '{{ csrf_token() }}'; 
  form.appendChild(tokenInput);

  const methodInput = document.createElement('input');
  methodInput.type = 'hidden';
  methodInput.name = '_method';
  methodInput.value = 'DELETE';
  form.appendChild(methodInput);

  document.body.appendChild(form);
  form.submit();
}
</script>

</body>
</html>
