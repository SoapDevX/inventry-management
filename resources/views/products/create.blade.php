
@extends('layouts.app')

@section('title', 'Add Product - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>Add New Product</h2>
        <p>Add a new product to your inventory</p>
    </div>
    
    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('products.store') }}">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label for="code">Product Code</label>
                <input type="text" id="code" name="code" class="form-control" 
                       value="{{ old('code') }}" required>
            </div>
            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" class="form-control" 
                       value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label for="cost">Cost</label>
                <input type="number" id="cost" name="cost" class="form-control" 
                       step="0.01" value="{{ old('cost') }}" required>
            </div>
            <div class="form-group">
                <label for="price">Selling Price</label>
                <input type="number" id="price" name="price" class="form-control" 
                       step="0.01" value="{{ old('price') }}" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" class="form-control" 
                       value="{{ old('quantity') }}" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Add Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

{{-- resources/views/products/edit.blade.php --}}
@extends('layouts.app')