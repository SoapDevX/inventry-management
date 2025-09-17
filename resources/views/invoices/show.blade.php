
@extends('layouts.app')

@section('title', 'Invoice Details - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>Invoice #{{ $invoice->invoice_number }}</h2>
        <p>Invoice details and line items</p>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
            <h4>Customer Information</h4>
            <div><strong>Name:</strong> {{ $invoice->customer->name }}</div>
            <div><strong>Email:</strong> {{ $invoice->customer->email }}</div>
            <div><strong>Phone:</strong> {{ $invoice->customer->phone }}</div>
            <div><strong>Address:</strong> {{ $invoice->customer->address }}, {{ $invoice->customer->city }}</div>
        </div>
        
        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
            <h4>Invoice Information</h4>
            <div><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</div>
            <div><strong>Date:</strong> {{ $invoice->invoice_date->format('F d, Y') }}</div>
            <div><strong>Status:</strong> 
                <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;
                    {{ $invoice->status === 'finalized' ? 'background: #d4edda; color: #155724;' : 'background: #fff3cd; color: #856404;' }}">
                    {{ ucfirst($invoice->status) }}
                </span>
            </div>
        </div>
    </div>
    
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Code</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Line Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->product->code }}</td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->line_total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-top: 20px;">
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span>Subtotal:</span>
            <span>${{ number_format($invoice->subtotal, 2) }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span>Tax (10%):</span>
            <span>${{ number_format($invoice->tax_amount, 2) }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; border-top: 2px solid rgba(255, 255, 255, 0.3); padding-top: 10px; font-size: 1.2rem; font-weight: bold;">
            <span>Total Amount:</span>
            <span>${{ number_format($invoice->total_amount, 2) }}</span>
        </div>
    </div>
    
    <div class="form-actions">
        @if($invoice->status === 'draft')
            <form method="POST" action="{{ route('invoices.finalize', $invoice) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success" 
                        onclick="return confirm('Are you sure you want to finalize this invoice? This action cannot be undone and will reduce product quantities.')">
                    Finalize Invoice
                </button>
            </form>
            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-secondary">Edit</a>
        @else
            <a href="{{ route('invoices.print', $invoice) }}" class="btn btn-primary">Print Invoice</a>
        @endif
        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
</div>
@endsection