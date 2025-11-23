<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SalesHistory;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderSofController extends Controller
{
    public function downloadSofPdf($orderId)
    {
        $salesHistory = SalesHistory::where('order_id', $orderId)
            ->where('user_id', Auth::id())
            ->with(['user', 'order', 'salesOrderForms.product'])
            ->firstOrFail();

        $pdf = Pdf::loadView('pdf.sales-order-form', ['salesHistory' => $salesHistory]);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'SOF-' . $salesHistory->sof_number . '.pdf');
    }
} 