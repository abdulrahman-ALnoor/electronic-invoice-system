<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Spatie\Browsershot\Browsershot;
class InvoiceController extends Controller
{
    //
    public function create()
    {
        return view('invoices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'invoice_date' => 'required|date',

            'items' => 'required|array|min:1',

            'items.*.item_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $invoice = DB::transaction(function () use ($request) {

            $grandTotal = 0;

            foreach ($request->items as $item) {

                $grandTotal += $item['quantity'] * $item['price'];
            }

            $lastInvoice = Invoice::latest()->first();

            $number = $lastInvoice
                ? ((int) substr($lastInvoice->invoice_number, -4)) + 1
                : 1;

            $invoiceNumber = 'INV-' . date('Y') . '-'
                . str_pad($number, 4, '0', STR_PAD_LEFT);

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'customer_name' => $request->customer_name,
                'invoice_date' => $request->invoice_date,
                'total_amount' => $grandTotal,
            ]);

            foreach ($request->items as $item) {

                $total = $item['quantity'] * $item['price'];

                $invoice->items()->create([
                    'item_name' => $item['item_name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $total,
                ]);
            }

            return $invoice;
        });

        return redirect()
            ->route('invoices.show', $invoice->id);
    }
    public function show(Invoice $invoice)
    {
        $invoice->load('items');

        return view('invoices.show', compact('invoice'));
    }


    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load('items');

        $html = view('invoices.pdf', compact('invoice'))->render();

        $fileName = 'invoice-' . $invoice->invoice_number . '.pdf';

        Browsershot::html($html)

            ->setChromePath(
                'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe'
            )

            ->format('A4')

            ->showBackground()

            ->margins(10, 10, 10, 10)

            ->savePdf(
                storage_path($fileName)
            );

        return response()->download(
            storage_path($fileName)
        )->deleteFileAfterSend(true);
    }

    public function index()
    {
        $invoices = Invoice::latest()->get();

        return view('invoices.index', compact('invoices'));
    }


    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice deleted successfully');
    }




    public function edit(Invoice $invoice)
    {
        $invoice->load('items');

        return view('invoices.edit', compact('invoice'));
    }


    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([

            'customer_name' => 'required|string|max:255',

            'invoice_date' => 'required|date',

            'items' => 'required|array|min:1',

            'items.*.item_name' => 'required|string|max:255',

            'items.*.quantity' => 'required|integer|min:1',

            'items.*.price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $invoice) {

            $grandTotal = 0;

            foreach ($request->items as $item) {

                $grandTotal += $item['quantity'] * $item['price'];
            }

            $invoice->update([

                'customer_name' => $request->customer_name,

                'invoice_date' => $request->invoice_date,

                'total_amount' => $grandTotal,
            ]);

            // حذف الأصناف القديمة

            $invoice->items()->delete();

            // إضافة الأصناف الجديدة

            foreach ($request->items as $item) {

                $total = $item['quantity'] * $item['price'];

                $invoice->items()->create([

                    'item_name' => $item['item_name'],

                    'quantity' => $item['quantity'],

                    'price' => $item['price'],

                    'total' => $total,
                ]);
            }
        });

        return redirect()

            ->route('invoices.show', $invoice->id)

            ->with('success', 'تم تعديل الفاتورة بنجاح');
    }
}
