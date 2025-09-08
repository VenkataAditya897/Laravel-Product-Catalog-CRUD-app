@extends('layouts.app')

@section('title','Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Products</h2>
  <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form class="row g-2" method="GET" action="{{ route('products.index') }}">
      <div class="col-md-3">
        <input type="text" name="q" value="{{ old('q', $q) }}" class="form-control form-control-sm" placeholder="Search by name or description...">
      </div>

      <div class="col-md-2">
        <input type="number" step="0.01" name="min_price" value="{{ old('min_price', $min_price) }}" class="form-control form-control-sm" placeholder="Min price">
      </div>

      <div class="col-md-2">
        <input type="number" step="0.01" name="max_price" value="{{ old('max_price', $max_price) }}" class="form-control form-control-sm" placeholder="Max price">
      </div>

      <div class="col-md-2">
        <select name="active" class="form-select form-select-sm">
          <option value="" {{ $active === '' ? 'selected' : '' }}>All status</option>
          <option value="1" {{ $active === '1' ? 'selected' : '' }}>Active</option>
          <option value="0" {{ $active === '0' ? 'selected' : '' }}>Inactive</option>
        </select>
      </div>

      <div class="col-md-3 d-flex">
        <select name="sort" class="form-select form-select-sm me-2">
          <option value="created_at" {{ $sort === 'created_at' ? 'selected' : '' }}>Sort: Newest</option>
          <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>Sort: Name</option>
          <option value="price" {{ $sort === 'price' ? 'selected' : '' }}>Sort: Price</option>
          <option value="stock" {{ $sort === 'stock' ? 'selected' : '' }}>Sort: Stock</option>
        </select>

        <select name="dir" class="form-select form-select-sm me-2">
          <option value="desc" {{ $dir === 'desc' ? 'selected' : '' }}>Desc</option>
          <option value="asc" {{ $dir === 'asc' ? 'selected' : '' }}>Asc</option>
        </select>

        <button class="btn btn-sm btn-outline-secondary me-2">Filter</button>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-light">Reset</a>
      </div>
    </form>
  </div>
</div>

@if($products->count())
  <div class="mb-2 text-muted">
    Showing {{ $products->firstItem() }} - {{ $products->lastItem() }} of {{ $products->total() }} products
  </div>
  
    <form id="bulk-action-form" method="POST" action="{{ route('products.bulkAction') }}">
  @csrf
  <div class="mb-2 d-flex justify-content-between">
    <div>
      <select name="action" id="bulk-action-select" class="form-select form-select-sm d-inline-block" style="width:auto;">
        <option value="">Bulk Actions</option>
        <option value="delete">Move to Trash</option>
      </select>
      <button type="submit" class="btn btn-sm btn-secondary ms-2" id="bulk-action-apply">Apply</button>
    </div>

    <div>
      <a href="{{ route('products.trashed') }}" class="btn btn-sm btn-outline-danger">View Trash</a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-bordered bg-white">
      <thead>
        <tr>
          <th style="width:36px;"><input type="checkbox" id="select-all"></th>
          <th>ID</th>
          <th>SKU</th>
          <th>Name</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Active</th>
          <th>Image</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $p)
        <tr>
          <td><input type="checkbox" name="ids[]" value="{{ $p->id }}" class="row-checkbox"></td>
          <td>{{ $p->id }}</td>
          <td>{{ $p->sku }}</td>
          <td><a href="{{ route('products.show', $p) }}">{{ $p->name }}</a></td>
          <td>{{ number_format($p->price, 2) }}</td>
          <td>{{ $p->stock }}</td>
          <td>{{ $p->is_active ? 'Yes' : 'No' }}</td>
          <td>
            @if($p->image)
              <img src="{{ asset('storage/' . $p->image) }}" alt="" style="height:50px;">
            @endif
          </td>

          <td style="min-width:200px">
                <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                <button type="button" class="btn btn-sm btn-danger"
                        onclick="confirmAndDelete({{ $p->id }}, 'Move this product to trash?')">
                Delete
                </button>

          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</form>

  </div>


    <div class="row align-items-center mt-3">
    <div class="col-md-6 col-12">
      <div class="text-muted">
        Page {{ $products->currentPage() }} of {{ $products->lastPage() }}
        &nbsp; &middot; &nbsp;
        Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results
      </div>
    </div>

    <div class="col-md-6 col-12 text-md-end mt-2 mt-md-0">
      {{ $products->links() }}
    </div>
  </div>

@else
  <div class="alert alert-info">
    No products found.
    @if($q)
      Searched for "<strong>{{ e($q) }}</strong>".
    @endif
    <a href="{{ route('products.create') }}">Create one</a>.
  </div>
@endif
@endsection
