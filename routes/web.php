<?php

use App\Models\Company;
use App\Models\Invoice;
use App\Models\Quotation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;

Route::redirect("/", "/admin/login")->name("home");
Route::redirect("/login", "/admin/login")->name("login");

Route::get('/invoice/{invoice}/pdf', function (Invoice $invoice) {
    $company = Company::first();
 
    abort_if(! $company, 404, 'Data perusahaan belum diisi');
    abort_if(! $invoice->receipt, 404, 'Invoice ini belum memiliki kwitansi');
 
    $pdf = Pdf::loadView('pdf.invoice-receipt', [
        'invoice' => $invoice,
        'receipt' => $invoice->receipt,
        'company' => $company,
    ]);
 
    return $pdf->stream("Invoice-{$invoice->invoice_number}.pdf");
})
    ->middleware(['web', 'auth'])
    ->name('invoice.pdf');

Route::get('/quotation/{quotation}/pdf', function (Quotation $quotation) {
    $company = Company::first();

    abort_if(! $company, 404, 'Data perusahaan belum diisi');

    $pdf = Pdf::loadView('pdf.penawaran', [
        'penawaran' => $quotation,
        'company' => $company,
    ]);

    return $pdf->download("Surat-Penawaran-{$quotation->no_referensi}.pdf");
})
    ->middleware(['web', 'auth'])
    ->name('quotation.pdf');
