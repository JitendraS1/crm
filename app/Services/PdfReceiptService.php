<?php

namespace App\Services;

use App\Models\Booking;
use TCPDF;

class PdfReceiptService
{
    public function bookingReceipt(Booking $booking): string
    {
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Write(0, 'LandERP ULTRA PRO - Booking Receipt');
        $pdf->Ln();
        $pdf->Write(0, 'Customer: '.$booking->customer_id);
        $pdf->Ln();
        $pdf->Write(0, 'Plot: '.$booking->plot_id);
        $pdf->Ln();
        $pdf->Write(0, 'Amount Paid: '.$booking->booking_amount);
        $pdf->Ln();
        $pdf->Write(0, 'Balance: '.$booking->balance);

        return $pdf->Output('', 'S');
    }
}
