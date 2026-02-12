<!DOCTYPE html>
<html>

<head>
    <title>Invoice {{ $data['order_id'] }}</title>
    <style>
        body {
            font-family: sans-serif;
            color: #444;
            font-size: 14px;
        }

        /* --- PENGATURAN WARNA BARU (SOFT TERRACOTTA / BURNT ORANGE) --- */
        /* Kode warna utama: #c2410c (Lebih gelap dan elegan) */
        /* Kode warna background soft: #fff7ed */

        .text-theme {
            color: #c2410c;
        }

        .bg-theme-soft {
            background-color: #fff7ed;
        }

        .border-theme {
            border-color: #fb923c;
        }

        /* Border sedikit lebih terang */

        /* --- HEADER LAYOUT (LOGO & JUDUL) --- */
        .header-table {
            width: 100%;
            margin-bottom: 20px;
            border-bottom: 3px solid #c2410c;
            padding-bottom: 15px;
        }

        .logo-placeholder {
            width: 100px;
            height: 100px;
            background-color: #ddd;
            /* Warna abu-abu dummy */
            color: #666;
            text-align: center;
            line-height: 100px;
            /* Agar teks di tengah vertikal */
            font-size: 12px;
            border: 1px dashed #999;
            border-radius: 8px;
        }

        .invoice-title {
            text-align: right;
            vertical-align: middle;
        }

        .invoice-title h1 {
            margin: 0;
            font-size: 28px;
            color: #c2410c;
            letter-spacing: 2px;
        }

        .invoice-title .order-id {
            font-size: 16px;
            font-weight: bold;
            color: #555;
            margin-top: 5px;
        }

        /* --- CONTENT --- */
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 5px;
            vertical-align: top;
            /* KUNCI AGAR TULISAN RATA ATAS */
        }

        .label {
            font-weight: bold;
            width: 130px;
            /* Sesuaikan lebar label */
            color: #9a3412;
        }

        .colon {
            width: 20px;
            /* Kolom khusus untuk titik dua agar rapi */
            text-align: center;
            font-weight: bold;
        }

        /* Warna text label agak gelap */

        /* --- DETAIL PRODUK BOX --- */
        .details-box {
            border: 2px solid #fdba74;
            background-color: #fff7ed;
            /* Orange sangat muda */
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .details-header {
            font-weight: bold;
            font-size: 16px;
            color: #c2410c;
            border-bottom: 1px solid #fdba74;
            margin-bottom: 10px;
            padding-bottom: 5px;
        }

        /* --- TOTAL TABLE --- */
        .total-section {
            width: 100%;
            margin-top: 10px;
        }

        .total-table {
            width: 100%;
            border-collapse: collapse;
        }

        .total-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .total-table .final-row td {
            border-top: 2px solid #c2410c;
            font-size: 18px;
            font-weight: bold;
            color: #fff;
            background-color: #c2410c;
            /* Blok warna orange elegan */
        }

        .text-right {
            text-align: right;
        }

        /* --- FOOTER INFO (BANK & KIRIM) --- */
        .footer-info {
            margin-top: 30px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            font-size: 12px;
            background-color: #fafafa;
        }

        .footer-info p {
            margin: 5px 0;
            line-height: 1.4;
        }

        .highlight {
            color: #c2410c;
            font-weight: bold;
        }

        .bank-details {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ccc;
        }

        .note-kirim {
            font-style: italic;
            color: #555;
        }
    </style>
</head>

<body>

    <table class="header-table">
        <tr>
            <td width="30%" style="vertical-align: top;">
                <img src="{{ 'images/RagnaTent_Logo-removebg-preview.png' }}"
                    style="width: 120px; height: auto; margin-top: 5px;">
            </td>

            <td class="invoice-title">
                <h1>INVOICE</h1>
                <div class="order-id">NO: INV-2026/I/{{ $data['order_id'] }}</div>
                {{-- <div class="order-id">NO: INV-2026/I/016</div> --}}
                <div style="font-size: 12px; color: #777;">Tanggal: {{ $data['tanggal'] }}</div>
            </td>
        </tr>
    </table>

    <div class="info-group">
        <table class="info-table">
            <tr>
                <td class="label">Nama Penerima</td>
                <td class="colon">:</td>
                <td><strong>{{ $data['nama_penerima'] }}</strong></td>
            </tr>
            <tr>
                <td class="label">No. Telepon</td>
                <td class="colon">:</td>
                <td>{{ $data['no_telepon'] }}</td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td class="colon">:</td>
                <td>{!! nl2br(e($data['alamat'])) !!}</td>
            </tr>
        </table>
    </div>

    <div class="details-box">
        <div class="details-header">Detail Pesanan</div>
        <table class="info-table">
            <tr>
                <td class="label">Item</td>
                <td class="colon">:</td>
                <td>Kapsul Herbal Custom</td>
            </tr>
            <tr>
                <td class="label">Jumlah Pesanan</td>
                <td class="colon">:</td>
                <td>{{ $data['jumlah_pesanan'] }}</td>
            </tr>
            <tr>
                <td class="label">Isian Kapsul</td>
                <td class="colon">:</td>
                <td>{{ $data['isian_kapsul'] }}</td>
            </tr>
            <tr>
                <td class="label">Warna Kapsul</td>
                <td class="colon">:</td>
                <td>{{ $data['warna_kapsul'] }}</td>
            </tr>
            <tr>
                <td class="label">Packing Per</td>
                <td class="colon">:</td>
                <td>{{ $data['packing_per'] }}</td>
            </tr>
        </table>
    </div>

    <div class="total-section">
        <table class="total-table">
            <tr>
                <td>Transfer Bank</td>
                <td class="text-right">Rp {{ number_format($data['transfer_bank'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Transaksi Marketplace</td>
                <td class="text-right">Rp {{ number_format($data['transaksi_marketplace'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Biaya Pengiriman (Ongkir)</td>
                <td class="text-right">Rp {{ number_format($data['ongkir'], 0, ',', '.') }}</td>
            </tr>
            <tr class="final-row">
                <td>TOTAL BAYAR</td>
                <td class="text-right">Rp {{ number_format($data['total_order'], 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="footer-info">

        <div class="bank-details">
            <p><strong>INFORMASI PEMBAYARAN</strong></p>
            <p>
                Pesanan diproses setelah pembayaran diterima melalui rekening resmi berikut:
            </p>

            <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse: collapse; margin-top:8px;">
                <tr style="background:#f5f5f5;">
                    <th align="left">Bank</th>
                    <th align="left">No. Rekening</th>
                    <th align="left">Atas Nama</th>
                </tr>
                <tr>
                    <td>SEABANK</td>
                    <td><strong>901250245188</strong></td>
                    <td>Caesar Vior Byrnanda</td>
                </tr>
                <tr>
                    <td>BCA</td>
                    <td><strong>4391172573</strong></td>
                    <td>Caesar Vior Byrnanda</td>
                </tr>
            </table>

            <p>
                <strong>Catatan:</strong><br>
                • Transfer sesuai total tagihan pada invoice.<br>
                • Kesalahan nominal dapat menghambat proses.<br>
                • Simpan bukti transfer.
            </p>

            <p>
                Kirimkan bukti transfer via WhatsApp ke:<br>
                <span class="highlight"><strong>08979-110-100</strong></span>
            </p>
        </div>

        <br>

        <div class="note-kirim">
            <p><strong>Catatan Pengiriman:</strong></p>
            <p>
                Pesanan dikirim maksimal <strong>7 hari kerja</strong> setelah pembayaran diterima<br>
                (Minggu & Hari Besar Nasional libur)
            </p>
        </div>

    </div>


</body>

</html>
