
@extends('layouts.app')

@section('title', 'Edit Customer - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>Edit Customer</h2>
        <p>Update customer information</p>
    </div>
    
    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('customers.update', $customer) }}">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label for="name">Customer Name</label>
                <input type="text" id="name" name="name" class="form-control" 
                       value="{{ old('name', $customer->name) }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" 
                       value="{{ old('email', $customer->email) }}" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" class="form-control" 
                       value="{{ old('phone', $customer->phone) }}" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" class="form-control" rows="3" required>{{ old('address', $customer->address) }}</textarea>
            </div>
            <div class="form-group">
                <label for="city">City</label>
                <input type="text" id="city" name="city" class="form-control" 
                       value="{{ old('city', $customer->city) }}" required>
            </div>
            <div class="form-group">
                <label for="zip_code">ZIP Code</label>
                <input type="text" id="zip_code" name="zip_code" class="form-control" 
                       value="{{ old('zip_code', $customer->zip_code) }}">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Customer</button>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection