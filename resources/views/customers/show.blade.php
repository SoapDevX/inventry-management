
@extends('layouts.app')

@section('title', 'Customer Details - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>Customer Details</h2>
        <p>View customer information</p>
    </div>
    
    <div class="form-grid">
        <div class="form-group">
            <label>Customer Name</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">{{ $customer->name }}</div>
        </div>
        <div class="form-group">
            <label>Email</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">{{ $customer->email }}</div>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">{{ $customer->phone }}</div>
        </div>
        <div class="form-group">
            <label>Address</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">{{ $customer->address }}</div>
        </div>
        <div class="form-group">
            <label>City</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">{{ $customer->city }}</div>
        </div>
        <div class="form-group">
            <label>ZIP Code</label>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 10px;">{{ $customer->zip_code ?? 'N/A' }}</div>
        </div>
    </div>
    
    <div class="form-actions">
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary">Edit Customer</a>
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
    
    @if($customer->invoices->count() > 0)
    <div style="margin-top: 40px;">
        <h3 style="margin-bottom: 20px; color: #333;">Customer Invoices</h3>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customer->invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_number }}</td>
                        <td>{{ $invoice->invoice_date->format('Y-m-d') }}</td>
                        <td>${{ number_format($invoice->total_amount, 2) }}</td>
                        <td>
                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; 
                                {{ $invoice->status === 'finalized' ? 'background: #d4edda; color: #155724;' : 'background: #fff3cd; color: #856404;' }}">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </td>
                        <td class="action-buttons">
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary btn-sm">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection