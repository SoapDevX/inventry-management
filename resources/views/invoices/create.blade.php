
@extends('layouts.app')

@section('title', 'Create Invoice - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>Create New Invoice</h2>
        <p>Generate a new invoice for a customer</p>
    </div>
    
    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('invoices.store') }}" id="invoiceForm">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
            <div class="form-group">
                <label for="customer_id">Select Customer</label>
                <select id="customer_id" name="customer_id" class="form-control" required>
                    <option value="">Choose a customer...</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="invoice_date">Invoice Date</label>
                <input type="date" id="invoice_date" name="invoice_date" class="form-control" 
                       value="{{ old('invoice_date', date('Y-m-d')) }}" required>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <h3>Select Products</h3>
            @foreach($products as $product)
            <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: #f8f9fa; border-radius: 10px; margin-bottom: 10px;">
                <input type="checkbox" name="products[]" value="{{ $product->id }}" id="product_{{ $product->id }}" 
                       onchange="toggleQuantityInput({{ $product->id }})" style="transform: scale(1.2);">
                <div style="flex: 1;">
                    <strong>{{ $product->name }} ({{ $product->code }})</strong><br>
                    <small>Price: ${{ number_format($product->price, 2) }} | Available: {{ $product->quantity }}</small>
                </div>
                <div>
                    <label for="quantity_{{ $product->id }}">Qty:</label>
                    <input type="number" name="quantities[]" id="quantity_{{ $product->id }}" 
                           class="quantity-input" min="1" max="{{ $product->quantity }}" 
                           style="width: 80px; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" 
                           disabled onchange="calculateTotal()">
                </div>
            </div>
            @endforeach
        </div>

        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-top: 20px;">
            <h3>Invoice Summary</h3>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span>Subtotal:</span>
                <span id="subtotal">$0.00</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span>Tax (10%):</span>
                <span id="tax">$0.00</span>
            </div>
            <div style="display: flex; justify-content: space-between; border-top: 2px solid rgba(255, 255, 255, 0.3); padding-top: 10px; font-size: 1.2rem; font-weight: bold;">
                <span>Total:</span>
                <span id="total">$0.00</span>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create Invoice</button>
            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const products = @json($products->keyBy('id'));
    
    function toggleQuantityInput(productId) {
        const checkbox = document.getElementById(`product_${productId}`);
        const quantityInput = document.getElementById(`quantity_${productId}`);
        
        quantityInput.disabled = !checkbox.checked;
        if (!checkbox.checked) {
            quantityInput.value = '';
        }
        calculateTotal();
    }
    
    function calculateTotal() {
        let subtotal = 0;
        
        document.querySelectorAll('input[name="products[]"]:checked').forEach(checkbox => {
            const productId = checkbox.value;
            const quantityInput = document.getElementById(`quantity_${productId}`);
            const quantity = parseInt(quantityInput.value) || 0;
            
            if (products[productId] && quantity > 0) {
                subtotal += products[productId].price * quantity;
            }
        });
        
        const tax = subtotal * 0.10;
        const total = subtotal + tax;
        
        document.getElementById('subtotal').textContent = `${subtotal.toFixed(2)}`;
        document.getElementById('tax').textContent = `${tax.toFixed(2)}`;
        document.getElementById('total').textContent = `${total.toFixed(2)}`;
    }
    
    // Add event listeners to quantity inputs
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('input', calculateTotal);
    });
</script>
@endpush
@endsection