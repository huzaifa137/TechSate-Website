<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;


class ReceiptController extends Controller
{
    public function __construct()
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }
    }

    public function index()
    {
        $receipts = Receipt::with('creator')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.receipts.index', compact('receipts'));
    }

    public function create()
    {
        return view('admin.receipts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'client_address' => 'nullable|string',
            'payment_for' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|in:UGX,USD',
            'amount_in_words' => 'required|string',
            'payment_method' => 'required|string',
            'cheque_number' => 'nullable|string',
            'balance' => 'nullable|string',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $receipt = Receipt::create([
            'receipt_number' => Receipt::generateReceiptNumber(),
            'client_name' => $request->client_name,
            'client_company' => $request->client_company,
            'client_address' => $request->client_address,
            'payment_for' => $request->payment_for,
            'amount_numeric' => number_format($request->amount, 2),
            'amount' => $request->amount,
            'currency' => $request->currency,
            'amount_in_words' => $request->amount_in_words,
            'payment_method' => $request->payment_method,
            'cheque_number' => $request->cheque_number,
            'balance' => $request->balance ?? 'NULL',
            'payment_date' => $request->payment_date,
            'notes' => $request->notes,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.receipts.show', $receipt->id)
            ->with('success', 'Receipt created successfully! Receipt No: ' . $receipt->receipt_number);
    }

    public function show($id)
    {
        $receipt = Receipt::with('creator')->findOrFail($id);
        return view('admin.receipts.show', compact('receipt'));
    }

    public function edit($id)
    {
        $receipt = Receipt::findOrFail($id);
        return view('admin.receipts.edit', compact('receipt'));
    }

    public function update(Request $request, $id)
    {
        $receipt = Receipt::findOrFail($id);
        
        $request->validate([
            'client_name' => 'required|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'client_address' => 'nullable|string',
            'payment_for' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|in:UGX,USD',
            'amount_in_words' => 'required|string',
            'payment_method' => 'required|string',
            'cheque_number' => 'nullable|string',
            'balance' => 'nullable|string',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $receipt->update([
            'client_name' => $request->client_name,
            'client_company' => $request->client_company,
            'client_address' => $request->client_address,
            'payment_for' => $request->payment_for,
            'amount_numeric' => number_format($request->amount, 2),
            'amount' => $request->amount,
            'currency' => $request->currency,
            'amount_in_words' => $request->amount_in_words,
            'payment_method' => $request->payment_method,
            'cheque_number' => $request->cheque_number,
            'balance' => $request->balance ?? 'NULL',
            'payment_date' => $request->payment_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.receipts.index')
            ->with('success', 'Receipt updated successfully!');
    }

    public function destroy($id)
    {
        $receipt = Receipt::findOrFail($id);
        $receipt->delete();

        return redirect()->route('admin.receipts.index')
            ->with('success', 'Receipt deleted successfully!');
    }

    public function preview(Request $request)
    {
        // For preview before saving
        $data = $request->all();
        $data['receipt_number'] = Receipt::generateReceiptNumber();
        $data['amount_numeric'] = number_format($request->amount, 2);
        
        return view('admin.receipts.preview', compact('data'));
    }

public function downloadPDF($id)
{
    $receipt = Receipt::findOrFail($id);
    
    // Load the PDF view
    $pdf = Pdf::loadView('admin.receipts.pdf', [
        'receipt' => $receipt
    ]);
    
    // Set paper size to A4 portrait
    $pdf->setPaper('A4', 'portrait');
    
    // Critical settings for DomPDF
    $pdf->setOptions([
        'isHtml5ParserEnabled' => true,
        'isRemoteEnabled' => true,
        'defaultFont' => 'dejavu sans',
        'isPhpEnabled' => true,
        'dpi' => 96,
        'enable_remote' => true,
        'enable_html5_parser' => true,
        'enable_css_float' => true,
        'enable_javascript' => false,
        // Key setting: Don't allow page breaks
        'setIsHtml5ParserEnabled' => true,
        'setIsRemoteEnabled' => true,
    ]);
    
    // Force download as PDF
    return $pdf->download('receipt_' . $receipt->receipt_number . '.pdf');
}
}