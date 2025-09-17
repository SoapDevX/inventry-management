
@extends('layouts.app')

@section('title', 'Print Invoice - Inventory Management System')

@section('content')
<div class="content-section fade-in" style="background: white; box-shadow: none; border: 1px solid #ddd;">
    <div style="text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px;">
        <h1 style="color: #333; margin-bottom: 10px;">🏪 Inventory Management System</h1>
        <h2 style="color: #667eea; margin: 0;">INVOICE</h2>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
        <div>
            <h3 style="color: #333; border-bottom: 1px solid #ddd; padding-bottom: 10px;">Bill To:</h3>
            <div><strong>{{ $invoice->customer->name }}</strong></div>
            <div>{{ $invoice->customer->email }}</div>
            <div>{{ $invoice->customer->phone }}</div>
            <div>{{ $invoice->customer->address }}</div>
            <div>{{ $invoice->customer->city }} {{ $invoice->customer->zip_code }}</div>
        </div>
        
        <div style="text-align: right;">
            <h3 style="color: #333; border-bottom: 1px solid #ddd; padding-bottom: 10px;">Invoice Details:</h3>
            <div><strong>Invoice #:</strong> {{ $invoice->invoice_number }}</div>
            <div><strong>Date:</strong> {{ $invoice->invoice_date->format('F d, Y') }}</div>
            <div><strong>Status:</strong> {{ ucfirst($invoice->status) }}</div>
        </div>
    </div>
    
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th style="border: 1px solid #ddd; padding: 12px; text-align: left;">Product</th>
                <th style="border: 1px solid #ddd; padding: 12px; text-align: left;">Code</th>
                <th style="border: 1px solid #ddd; padding: 12px; text-align: right;">Unit Price</th>
                <th style="border: 1px solid #ddd; padding: 12px; text-align: right;">Qty</th>
                <th style="border: 1px solid #ddd; padding: 12px; text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr>
                <td style="border: 1px solid #ddd; padding: 12px;">{{ $item->product->name }}</td>
                <td style="border: 1px solid #ddd; padding: 12px;">{{ $item->product->code }}</td>
                <td style="border: 1px solid #ddd; padding: 12px; text-align: right;">${{ number_format($item->unit_price, 2) }}</td>
                <td style="border: 1px solid #ddd; padding: 12px; text-align: right;">{{ $item->quantity }}</td>
                <td style="border: 1px solid #ddd; padding: 12px; text-align: right;">${{ number_format($item->line_total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="text-align: right; margin-bottom: 30px;">
        <table style="margin-left: auto; width: 300px;">
            <tr>
                <td style="padding: 8px 12px; text-align: right;"><strong>Subtotal:</strong></td>
                <td style="padding: 8px 12px; text-align: right; border-bottom: 1px solid #ddd;">${{ number_format($invoice->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; text-align: right;"><strong>Tax (10%):</strong></td>
                <td style="padding: 8px 12px; text-align: right; border-bottom: 1px solid #ddd;">${{ number_format($invoice->tax_amount, 2) }}</td>
            </tr>
            <tr style="font-size: 1.2em; background: #f8f9fa;">
                <td style="padding: 12px; text-align: right;"><strong>Total Amount:</strong></td>
                <td style="padding: 12px; text-align: right; border: 2px solid #333;"><strong>${{ number_format($invoice->total_amount, 2) }}</strong></td>
            </tr>
        </table>
    </div>
    
    <div style="text-align: center; margin-top: 50px; padding-top: 20px; border-top: 1px solid #ddd; color: #666;">
        <p>Thank you for your business!</p>
        <p style="font-size: 0.9em;">This is a computer-generated invoice.</p>
    </div>
    
    <div class="form-actions" style="margin-top: 30px;">
        <button onclick="window.print()" class="btn btn-primary">Print Invoice</button>
        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary">Back to Invoice</a>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .content-section, .content-section * {
        visibility: visible;
    }
    .content-section {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .form-actions {
        display: none !important;
    }
}
</style>
@endsection