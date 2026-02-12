<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Invoice Order</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50 min-h-screen flex items-center justify-center py-10">

    <div class="w-full max-w-2xl bg-white p-8 rounded-xl shadow-lg border-t-4 border-orange-500">
        <h2 class="text-2xl font-bold text-orange-600 mb-6 text-center uppercase tracking-wide">Form Order Kapsul</h2>

        <form action="{{ route('invoice.generate') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nomor Invoice</label>
                        <input type="number" name="nomor_invoice" required
                            class="mt-1 w-full p-2 border border-orange-200 rounded focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Penerima</label>
                        <input type="text" name="nama_penerima" required
                            class="mt-1 w-full p-2 border border-orange-200 rounded focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">No. Telepon</label>
                        <input type="text" name="no_telepon" required
                            class="mt-1 w-full p-2 border border-orange-200 rounded focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" required
                            class="mt-1 w-full p-2 border border-orange-200 rounded focus:ring-orange-500 focus:border-orange-500"></textarea>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jumlah Pesanan</label>
                        <input type="number" name="jumlah_pesanan" required
                            class="mt-1 w-full p-2 border border-orange-200 rounded focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Isian Kapsul</label>
                        <input type="text" name="isian_kapsul" placeholder="Contoh: Ekstrak Kunyit" required
                            class="mt-1 w-full p-2 border border-orange-200 rounded focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Warna Kapsul</label>
                        <input type="text" name="warna_kapsul" placeholder="Contoh: Merah - Putih" required
                            class="mt-1 w-full p-2 border border-orange-200 rounded focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Packing Per</label>
                        <input type="text" name="packing_per" placeholder="Contoh: 50 Botol" required
                            class="mt-1 w-full p-2 border border-orange-200 rounded focus:ring-orange-500 focus:border-orange-500">
                    </div>
                </div>
            </div>

            <hr class="border-orange-200 my-4">

            <div class="bg-orange-50 p-4 rounded-lg space-y-3">
                <div class="flex justify-between items-center">
                    <label class="text-sm font-medium text-gray-700">Transaksi Marketplace (Rp)</label>
                    <input type="text" id="transaksi_marketplace" name="transaksi_marketplace" required
                        class="w-1/2 p-2 border border-orange-200 rounded text-right">
                    <input type="hidden" name="transaksi_marketplace_raw">
                </div>
                <div class="flex justify-between items-center">
                    <label class="text-sm font-medium text-gray-700">Transfer Bank (Rp)</label>
                    <input type="text" id="transfer_bank" name="transfer_bank" required
                        class="w-1/2 p-2 border border-orange-200 rounded text-right">
                    <input type="hidden" name="transfer_bank_raw">
                </div>
                <div class="flex justify-between items-center">
                    <label class="text-sm font-medium text-gray-700">Ongkir (Rp)</label>
                    <input type="text" type="number" id="ongkir" name="ongkir" required
                        class="w-1/2 p-2 border border-orange-200 rounded text-right">
                    <input type="hidden" name="ongkir_raw">
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-orange-200">
                    <label class="font-bold text-orange-800">TOTAL ORDER (Rp)</label>
                    <input type="text" id="total" name="total_order" readonly
                        class="w-1/2 p-2 bg-orange-100 border border-orange-300 rounded font-bold text-orange-800 text-right cursor-not-allowed">
                    <input type="hidden" name="total_order_raw">
                </div>
            </div>

            <button type="submit"
                class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 px-4 rounded transition duration-200 shadow-md mt-6">
                CETAK INVOICE PDF
            </button>
        </form>
    </div>
    <script>
        const transfer_bank = document.getElementById('transfer_bank');
        const ongkir = document.getElementById('ongkir');
        const transaksi_marketplace = document.getElementById('transaksi_marketplace');
        const total = document.getElementById('total');
        const nomor_invoice = document.getElementById('nomor_invoice');

        const transfer_bank_raw = document.querySelector('[name="transfer_bank_raw"]');
        const ongkir_raw = document.querySelector('[name="ongkir_raw"]');
        const transaksi_marketplace_raw = document.querySelector('[name="transaksi_marketplace_raw"]');
        const total_raw = document.querySelector('[name="total_order_raw"]');

        function clean(str) {
            return str.replace(/\D/g, '');
        }

        function formatRibuan(str) {
            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function tambahString(a, b) {
            let hasil = '';
            let carry = 0;

            a = a.split('').reverse();
            b = b.split('').reverse();

            const max = Math.max(a.length, b.length);

            for (let i = 0; i < max; i++) {
                const sum = (+a[i] || 0) + (+b[i] || 0) + carry;
                hasil = (sum % 10) + hasil;
                carry = Math.floor(sum / 10);
            }

            if (carry) hasil = carry + hasil;
            return hasil;
        }

        function hitungTotal() {
            let totalStr = '0';

            const t = clean(transfer_bank.value || '0');
            const o = clean(ongkir.value || '0');
            const m = clean(transaksi_marketplace.value || '0');

            totalStr = tambahString(totalStr, t);
            totalStr = tambahString(totalStr, o);
            totalStr = tambahString(totalStr, m);

            total.value = formatRibuan(totalStr);

            transfer_bank_raw.value = t;
            ongkir_raw.value = o;
            transaksi_marketplace_raw.value = m;
            total_raw.value = totalStr;
        }

        function handleInput(e) {
            const angka = clean(e.target.value);
            e.target.value = formatRibuan(angka);
            hitungTotal();
        }

        transfer_bank.addEventListener('input', handleInput);
        ongkir.addEventListener('input', handleInput);
        transaksi_marketplace.addEventListener('input', handleInput);
    </script>

</body>

</html>
