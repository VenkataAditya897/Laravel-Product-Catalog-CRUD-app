@extends('layouts.app')

@section('title','Trashed Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Trashed Products</h2>
  <div>
    <a href="{{ route('products.index') }}" class="btn btn-sm btn-light">Back to List</a>
  </div>
</div>

<form id="bulk-action-form-trashed" method="POST" action="{{ route('products.bulkAction') }}">
  @csrf

  <div class="mb-2 d-flex justify-content-between">
    <div>
      <select name="action" id="bulk-action-select-trashed" class="form-select form-select-sm d-inline-block" style="width:auto;">
        <option value="">Bulk Actions</option>
        <option value="restore">Restore</option>
        <option value="force-delete">Permanently Delete</option>
      </select>
      <button type="submit" class="btn btn-sm btn-secondary ms-2">Apply</button>
    </div>

    <div>
      <form action="{{ route('products.bulkAction') }}" method="POST" style="display:inline;">
        @csrf
        <input type="hidden" name="action" value="force-delete">
      </form>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered bg-white">
      <thead>
        <tr>
          <th style="width:36px;"><input type="checkbox" id="select-all-trashed"></th>
          <th>ID</th>
          <th>SKU</th>
          <th>Name</th>
          <th>Deleted At</th>
          <th>Image</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $p)
        <tr>
          <td><input type="checkbox" name="ids[]" value="{{ $p->id }}" class="row-checkbox-trashed"></td>
          <td>{{ $p->id }}</td>
          <td>{{ $p->sku }}</td>
          <td>{{ $p->name }}</td>
          <td>{{ $p->deleted_at->diffForHumans() }}</td>
          <td>
            @if($p->image)
              <img src="{{ asset('storage/' . $p->image) }}" alt="" style="height:50px;">
            @endif
          </td>
          <td>
            <form action="{{ route('products.restore', $p) }}" method="POST" style="display:inline;">
              @csrf
              <button class="btn btn-sm btn-success" onclick="return confirm('Restore this product?')">Restore</button>
            </form>

            <form action="{{ route('products.forceDelete', $p) }}" method="POST" style="display:inline;" onsubmit="return confirm('Permanently delete this product? This cannot be undone.')">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-danger">Delete Permanently</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</form>

<div class="d-flex justify-content-between align-items-center mt-3">
  <div>
    Page {{ $products->currentPage() }} of {{ $products->lastPage() }}
    &nbsp; · &nbsp;
    Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} trashed
  </div>
  <div>
    {{ $products->links() }}
  </div>
</div>
@endsection
