
@extends('layouts.app')

@section('title', 'Invoices - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>Invoice Management</h2>
        <p>View and manage all invoices</p>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ $invoice->customer->name }}</td>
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
                        @if($invoice->status === 'finalized')
                            <a href="{{ route('invoices.print', $invoice) }}" class="btn btn-success btn-sm">Print</a>
                        @else
                            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-secondary btn-sm">Edit</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px;">No invoices found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($invoices->hasPages())
        <div style="margin-top: 20px; text-align: center;">
            {{ $invoices->links() }}
        </div>
    @endif
</div>
@endsection