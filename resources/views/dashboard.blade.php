
@extends('layouts.app')

@section('title', 'Dashboard - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>Dashboard</h2>
        <p>Overview of your inventory management system</p>
    </div>
    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['users'] ?? 0 }}</div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['customers'] ?? 0 }}</div>
            <div class="stat-label">Customers</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['products'] ?? 0 }}</div>
            <div class="stat-label">Products</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['invoices'] ?? 0 }}</div>
            <div class="stat-label">Invoices</div>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px;">
        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
            <h3 style="margin-bottom: 15px; color: #333;">Recent Activities</h3>
            <ul style="list-style: none;">
                <li style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">🆕 New customer registered: ABC Corp</li>
                <li style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">📦 Product updated: Wireless Mouse</li>
                <li style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">📄 Invoice created: INV001</li>
                <li style="padding: 8px 0;">👤 New user added: John Doe</li>
            </ul>
        </div>
        
        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
            <h3 style="margin-bottom: 15px; color: #333;">Low Stock Alert</h3>
            <ul style="list-style: none;">
                <li style="padding: 8px 0; border-bottom: 1px solid #e9ecef; color: #ff6b6b;">⚠️ USB Keyboard - Only 5 left</li>
                <li style="padding: 8px 0; border-bottom: 1px solid #e9ecef; color: #ffa726;">⚠️ Monitor Stand - Only 8 left</li>
                <li style="padding: 8px 0; color: #28a745;">✅ All other products in stock</li>
            </ul>
        </div>
    </div>
</div>
@endsection
