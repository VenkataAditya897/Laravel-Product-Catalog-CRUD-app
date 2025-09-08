@extends('layouts.app')

@section('title',$product->name)

@section('content')
<div class="card">
  <div class="card-body">
    <h4 class="card-title">{{ $product->name }}</h4>
    <p class="card-text"><strong>SKU:</strong> {{ $product->sku ?? '-' }}</p>
    <p class="card-text"><strong>Price:</strong> {{ number_format($product->price,2) }}</p>
    <p class="card-text"><strong>Stock:</strong> {{ $product->stock }}</p>
    <p class="card-text"><strong>Active:</strong> {{ $product->is_active ? 'Yes' : 'No' }}</p>
    @if($product->image)
  <div class="mb-3">
    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="max-width:300px;">
  </div>
@endif

    <p class="card-text">{{ $product->description }}</p>

    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
  </div>
</div>
@endsection
