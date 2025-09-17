
@extends('layouts.app')

@section('title', 'Products - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>Product Management</h2>
        <p>Manage your product inventory</p>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Cost</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->code }}</td>
                    <td>{{ $product->name }}</td>
                    <td>${{ number_format($product->cost, 2) }}</td>
                    <td>${{ number_format($product->price, 2) }}</td>
                    <td>
                        <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;
                            {{ $product->quantity > 10 ? 'background: #d4edda; color: #155724;' : ($product->quantity > 0 ? 'background: #fff3cd; color: #856404;' : 'background: #f8d7da; color: #721c24;') }}">
                            {{ $product->quantity }}
                        </span>
                    </td>
                    <td>{{ Str::limit($product->description, 30) }}</td>
                    <td class="action-buttons">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-secondary btn-sm">View</a>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px;">No products found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($products->hasPages())
        <div style="margin-top: 20px; text-align: center;">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection