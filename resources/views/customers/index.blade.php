
@extends('layouts.app')

@section('title', 'Customers - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>Customer Management</h2>
        <p>Manage your customer database</p>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>{{ $customer->id }}</td>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ Str::limit($customer->address, 30) }}</td>
                    <td>{{ $customer->city }}</td>
                    <td class="action-buttons">
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary btn-sm">View</a>
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('customers.destroy', $customer) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px;">No customers found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($customers->hasPages())
        <div style="margin-top: 20px; text-align: center;">
            {{ $customers->links() }}
        </div>
    @endif
</div>
@endsection