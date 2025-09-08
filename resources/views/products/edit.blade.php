@extends('layouts.app')

@section('title','Edit Product')

@section('content')
<h3>Edit Product</h3>

<form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
  @csrf
  @method('PUT')

  <div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">SKU (optional)</label>
    <input name="sku" value="{{ old('sku', $product->sku) }}" class="form-control @error('sku') is-invalid @enderror">
    @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Price</label>
    <input name="price" type="number" step="0.01" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror" required>
    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Stock</label>
    <input name="stock" type="number" value="{{ old('stock', $product->stock) }}" class="form-control @error('stock') is-invalid @enderror" required>
    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Product Image (optional)</label>
    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror

    @if($product->image)
      <div class="mt-2">
        <img src="{{ asset('storage/' . $product->image) }}" alt="product image" style="max-height:120px;">
      </div>
    @endif
  </div>

  <div class="mb-3 form-check">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">Active</label>
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
