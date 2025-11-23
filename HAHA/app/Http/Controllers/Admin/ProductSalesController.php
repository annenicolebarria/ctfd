<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SalesHistory;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductSalesController extends Controller
{
    public function downloadSofPdf($orderId)
    {
        $salesHistory = SalesHistory::where('order_id', $orderId)
            ->with(['user', 'order', 'salesOrderForms.product'])
            ->firstOrFail();

        if ($salesHistory->order->order_status !== 'Paid') {
            abort(403, 'SOF can only be downloaded for paid orders.');
        }

        $pdf = Pdf::loadView('pdf.sales-order-form', ['salesHistory' => $salesHistory]);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'SOF-' . $salesHistory->sof_number . '.pdf');
    }
}
