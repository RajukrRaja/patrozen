<?php

namespace App\Http\Controllers;

use App\Models\Invoice;

class PublicInvoiceController extends Controller
{
    public function show(string $token)
    {
        $invoice = Invoice::with('items')
            ->where('public_token', $token)
            ->firstOrFail();

        if (in_array($invoice->status, ['cancelled', 'draft'], true)) {
            abort(404);
        }

        return response()->view('public-invoices.show', compact('invoice'))->header('Cache-Control','private, no-store')->header('X-Robots-Tag','noindex, nofollow')->header('Referrer-Policy', 'no-referrer');
    }
}
