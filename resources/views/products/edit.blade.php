
@extends('layouts.app')

@section('title', 'Edit Product - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>Edit Product</h2>
        <p>Update product information</p>
    </div>
    
    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('products.update', $product) }}">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label for="code">Product Code</label>
                <input type="text" id="code" name="code" class="form-control" 
                       value="{{ old('code', $product->code) }}" required>
            </div>
            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" class="form-control" 
                       value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="form-group">
                <label for="cost">Cost</label>
                <input type="number" id="cost" name="cost" class="form-control" 
                       step="0.01" value="{{ old('cost', $product->cost) }}" required>
            </div>
            <div class="form-group">
                <label for="price">Selling Price</label>
                <input type="number" id="price" name="price" class="form-control" 
                       step="0.01" value="{{ old('price', $product->price) }}" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" class="form-control" 
                       value="{{ old('quantity', $product->quantity) }}" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection