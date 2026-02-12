<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function create()
    {
        return view('invoice_form');
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'nama_penerima' => 'required',
            'alamat'        => 'required',
            'no_telepon'    => 'required',
            'jumlah_pesanan'=> 'required|numeric',
            'isian_kapsul'  => 'required',
            'warna_kapsul'  => 'required',
            'packing_per'   => 'required',
            'nomor_invoice' => 'required|numeric',

            // 🔥 VALIDASI ANGKA ASLI (RAW)
            'ongkir_raw'               => 'required|numeric',
            'transfer_bank_raw'        => 'required|numeric',
            'transaksi_marketplace_raw'=> 'required|numeric',
            'total_order_raw'          => 'required|numeric',
        ]);

        // Mapping agar view tetap rapi
        $data['ongkir'] = $data['ongkir_raw'];
        $data['transfer_bank'] = $data['transfer_bank_raw'];
        $data['transaksi_marketplace'] = $data['transaksi_marketplace_raw'];
        $data['total_order'] = $data['total_order_raw'];

        // --- Generate Order ID ---
        $bulanAngka = date('n');

        $noUrut = $data['nomor_invoice'];

        $orderIdView = $noUrut;
        $orderIdFile = str_replace('/', '-', $orderIdView);

        $data['order_id'] = $orderIdView;
        $data['tanggal'] = date('d-m-Y');

        $pdf = Pdf::loadView('invoice_pdf', compact('data'))
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('invoice-' . $orderIdFile . '.pdf');
    }
}
