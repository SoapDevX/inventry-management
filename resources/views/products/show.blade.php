
@extends('layouts.app')

@section('title', 'Product Details - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>Product Details</h2>
        <p>View product information</p>
    </div>
    
    <div class="form-grid">
        <div class="form-group">
            <label>Product Code</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">{{ $product->code }}</div>
        </div>
        <div class="form-group">
            <label>Product Name</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">{{ $product->name }}</div>
        </div>
        <div class="form-group">
            <label>Cost</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">${{ number_format($product->cost, 2) }}</div>
        </div>
        <div class="form-group">
            <label>Selling Price</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">${{ number_format($product->price, 2) }}</div>
        </div>
        <div class="form-group">
            <label>Quantity in Stock</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">
                <span style="padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;
                    {{ $product->quantity > 10 ? 'background: #d4edda; color: #155724;' : ($product->quantity > 0 ? 'background: #fff3cd; color: #856404;' : 'background: #f8d7da; color: #721c24;') }}">
                    {{ $product->quantity }} {{ $product->quantity == 1 ? 'unit' : 'units' }}
                </span>
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">{{ $product->description ?? 'No description' }}</div>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px;">
        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
            <h4 style="margin-bottom: 15px; color: #333;">Product Statistics</h4>
            <div style="margin-bottom: 10px;">
                <strong>Profit Margin:</strong> ${{ number_format($product->price - $product->cost, 2) }} 
                ({{ number_format((($product->price - $product->cost) / $product->cost) * 100, 1) }}%)
            </div>
            <div style="margin-bottom: 10px;">
                <strong>Stock Status:</strong> 
                @if($product->quantity > 10)
                    <span style="color: #28a745;">✅ In Stock</span>
                @elseif($product->quantity > 0)
                    <span style="color: #ffc107;">⚠️ Low Stock</span>
                @else
                    <span style="color: #dc3545;">❌ Out of Stock</span>
                @endif
            </div>
            <div>
                <strong>Total Value:</strong> ${{ number_format($product->cost * $product->quantity, 2) }}
            </div>
        </div>
        
        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
            <h4 style="margin-bottom: 15px; color: #333;">Recent Activity</h4>
            <div style="color: #666;">
                <div>Created: {{ $product->created_at->format('M d, Y') }}</div>
                <div>Last Updated: {{ $product->updated_at->format('M d, Y') }}</div>
            </div>
        </div>
    </div>
    
    <div class="form-actions">
        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">Edit Product</a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
</div>
@endsection