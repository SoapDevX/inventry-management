<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use App\Models\Product;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('customer')->paginate(15);
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('quantity', '>', 0)->get();
        return view('invoices.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'invoice_date' => ['required', 'date'],
            'products' => ['required', 'array', 'min:1'],
            'products.*' => ['exists:products,id'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['integer', 'min:1'],
        ]);

        DB::transaction(function () use ($request) {
            // Create invoice
            $invoice = Invoice::create([
                'customer_id' => $request->customer_id,
                'invoice_date' => $request->invoice_date,
                'invoice_number' => 'INV-' . str_pad(Invoice::max('id') + 1, 6, '0', STR_PAD_LEFT),
                'subtotal' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
                'status' => 'draft',
            ]);

            $subtotal = 0;

            // Add invoice items
            foreach ($request->products as $index => $productId) {
                $product = Product::findOrFail($productId);
                $quantity = $request->quantities[$index];

                // Check stock availability
                if ($product->quantity < $quantity) {
                    throw new \Exception("Insufficient stock for product: {$product->name}");
                }

                $lineTotal = $product->price * $quantity;
                $subtotal += $lineTotal;

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'line_total' => $lineTotal,
                ]);
            }

            // Calculate totals
            $taxAmount = $subtotal * 0.10; // 10% tax
            $totalAmount = $subtotal + $taxAmount;

            // Update invoice totals
            $invoice->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
            ]);
        });

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'items.product']);
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        if ($invoice->status === 'finalized') {
            return redirect()->route('invoices.show', $invoice)
                ->with('error', 'Cannot edit finalized invoice.');
        }

        $customers = Customer::all();
        $products = Product::where('quantity', '>', 0)->get();
        $invoice->load(['customer', 'items.product']);
        
        return view('invoices.edit', compact('invoice', 'customers', 'products'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        if ($invoice->status === 'finalized') {
            return redirect()->route('invoices.show', $invoice)
                ->with('error', 'Cannot update finalized invoice.');
        }

        // Similar logic to store method
        // Implementation would be similar to store but with updates
        
        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        if ($invoice->status === 'finalized') {
            return redirect()->route('invoices.index')
                ->with('error', 'Cannot delete finalized invoice.');
        }

        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }

    public function finalize(Invoice $invoice)
    {
        if ($invoice->status === 'finalized') {
            return redirect()->back()->with('error', 'Invoice is already finalized.');
        }

        DB::transaction(function () use ($invoice) {
            // Reduce product quantities
            foreach ($invoice->items as $item) {
                $item->product->decrement('quantity', $item->quantity);
            }

            // Mark invoice as finalized
            $invoice->update(['status' => 'finalized']);
        });

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice finalized and inventory updated.');
    }

    public function print(Invoice $invoice)
    {
        $invoice->load(['customer', 'items.product']);
        return view('invoices.print', compact('invoice'));
    }
}
