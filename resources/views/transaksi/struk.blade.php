<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Parkir</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 px-4 py-10 font-sans text-slate-800 antialiased print:min-h-0 print:bg-white print:p-0">
    <main class="mx-auto max-w-md">
        <article class="overflow-hidden rounded-2xl bg-white shadow-xl shadow-slate-200/70 ring-1 ring-slate-200 print:mx-auto print:max-w-[80mm] print:rounded-none print:shadow-none print:ring-0">
            <header class="bg-slate-900 px-8 py-7 text-center text-white print:bg-white print:px-0 print:py-4 print:text-slate-900">
                <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-full bg-emerald-400/15 text-emerald-300 print:hidden">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5V17a1 1 0 0 0 1 1h1m15-4.5V17a1 1 0 0 1-1 1h-1M5 18h14l-1-8a2 2 0 0 0-2-1.75H8A2 2 0 0 0 6 10l-1 8Zm2-6h.01M17 12h.01M8 18v2m8-2v2M7 8l1-3h8l1 3" />
                    </svg>
                </div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-300 print:text-slate-500">Bukti Pembayaran</p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight">Struk Parkir</h1>
                <p class="mt-1 text-sm text-slate-300 print:text-slate-600">Terima kasih telah menggunakan layanan kami</p>
            </header>

            <section class="px-8 py-7 print:px-0 print:py-5" aria-label="Detail transaksi parkir">
                <div class="mb-6 rounded-xl bg-slate-50 px-5 py-4 text-center ring-1 ring-slate-100 print:bg-white print:px-0 print:ring-0">
                    <p class="text-xs font-medium uppercase tracking-widest text-slate-500">Nomor Kendaraan</p>
                    <p class="mt-1 text-2xl font-bold tracking-[0.12em] text-slate-900">{{ $transaksi->kendaraan->plat_nomor }}</p>
                </div>

                <dl class="space-y-4 text-sm">
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-slate-500">Waktu masuk</dt>
                        <dd class="text-right font-medium text-slate-800">{{ $transaksi->waktu_masuk }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-slate-500">Waktu keluar</dt>
                        <dd class="text-right font-medium text-slate-800">{{ $transaksi->waktu_keluar }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-slate-500">Durasi parkir</dt>
                        <dd class="text-right font-medium text-slate-800">{{ $transaksi->durasi_jam }} jam</dd>
                    </div>
                </dl>

                <div class="my-6 border-t border-dashed border-slate-300 print:border-slate-400"></div>

                <div class="flex items-center justify-between gap-4">
                    <p class="font-semibold text-slate-700">Total pembayaran</p>
                    <p class="text-xl font-bold text-emerald-700">Rp {{ number_format($transaksi->biaya_total, 0, ',', '.') }}</p>
                </div>
            </section>

            <footer class="border-t border-slate-100 bg-slate-50 px-8 py-6 text-center print:border-slate-300 print:bg-white print:px-0 print:py-4">
                <p class="text-xs leading-5 text-slate-500">Simpan struk ini sebagai bukti transaksi parkir Anda.</p>
                <button type="button" onclick="window.print()" class="mt-5 inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 print:hidden">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 8V4h10v4M7 17H5a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2m-10-3h10v6H7v-6Zm10-4h.01" />
                    </svg>
                    Cetak struk
                </button>
            </footer>
        </article>
    </main>
</body>
</html>
