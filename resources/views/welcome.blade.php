<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f5f7fa">
        <meta name="description" content="Sistem informasi parkir Rumah Sakit Universitas Islam Indonesia untuk mengelola kendaraan, transaksi, dan rekap parkir.">
        <title>Sistem Informasi Parkir RS UII</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#f5f7fa] font-[DM_Sans] text-[#192f46] antialiased">
        <header class="relative z-10 border-b border-[#192f46]/8 bg-[#f5f7fa]">
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-8 lg:px-12" aria-label="Navigasi utama">
                <a href="#beranda" class="flex items-center gap-3" aria-label="Sistem Parkir RS UII, ke beranda">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-[#143e68] text-[#e7c568] shadow-lg shadow-[#143e68]/10">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 20V4h7a5 5 0 0 1 0 10H9m0 0v6m0-6h3" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block font-[Manrope] text-lg font-extrabold tracking-tight">RS UII</span>
                        <span class="block text-[10px] font-semibold tracking-[0.18em] text-[#738193] uppercase">Sistem informasi parkir</span>
                    </span>
                </a>

                <div class="hidden items-center gap-9 text-sm font-semibold text-[#667889] md:flex">
                    <a class="transition hover:text-[#143e68]" href="#fitur">Fitur</a>
                    <a class="transition hover:text-[#143e68]" href="#peran">Akses pengguna</a>
                    <a class="transition hover:text-[#143e68]" href="#alur">Alur kerja</a>
                </div>

                <a href="{{ url('/admin') }}" class="inline-flex items-center gap-2 rounded-full bg-[#143e68] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-[#143e68]/10 transition hover:-translate-y-0.5 hover:bg-[#1c5a8c] focus:outline-none focus:ring-4 focus:ring-[#143e68]/20">
                    Masuk sistem
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </nav>
        </header>

        <main>
            <section id="beranda" class="relative isolate overflow-hidden">
                <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_75%_40%,rgba(211,173,76,0.2),transparent_35%),linear-gradient(135deg,#133b65_0%,#0d2e52_52%,#102f50_100%)]"></div>
                <div class="absolute -right-40 -top-48 -z-10 size-[34rem] rounded-full border border-white/5"></div>
                <div class="absolute -right-20 -top-28 -z-10 size-[24rem] rounded-full border border-white/5"></div>

                <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 py-20 sm:px-8 sm:py-24 lg:grid-cols-[1.02fr_0.98fr] lg:gap-12 lg:px-12 lg:py-28">
                    <div class="max-w-2xl">
                        <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold tracking-wide text-[#d8e2ea]">
                            <span class="size-2 rounded-full bg-[#e2bf68] shadow-[0_0_12px_#e2bf68]"></span>
                            RUMAH SAKIT UNIVERSITAS ISLAM INDONESIA
                        </div>
                        <h1 class="font-[Manrope] text-4xl leading-[1.12] font-extrabold tracking-[-0.045em] text-white sm:text-5xl lg:text-6xl">
                            Parkir tertib,<br>
                            <span class="text-[#e2bf68]">pelayanan lebih lancar.</span>
                        </h1>
                        <p class="mt-7 max-w-xl text-base leading-8 text-[#c6d5e3] sm:text-lg">
                            Dukung kelancaran mobilitas pasien, pengunjung, dan tenaga rumah sakit melalui pencatatan kendaraan dan transaksi parkir yang teratur.
                        </p>
                        <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <a href="{{ url('/admin') }}" class="inline-flex items-center justify-center gap-3 rounded-full bg-[#e2bf68] px-7 py-4 font-bold text-[#17314d] shadow-xl shadow-black/10 transition hover:-translate-y-0.5 hover:bg-[#f0d98e] focus:outline-none focus:ring-4 focus:ring-[#e2bf68]/30">
                                Buka dashboard
                                <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                            <a href="#fitur" class="inline-flex items-center justify-center rounded-full border border-white/20 px-7 py-4 font-semibold text-white transition hover:bg-white/10">
                                Lihat fitur sistem
                            </a>
                        </div>
                        <div class="mt-11 flex flex-wrap items-center gap-x-7 gap-y-3 text-sm text-[#c6d5e3]">
                            <span class="inline-flex items-center gap-2"><span class="text-[#e2bf68]">✓</span> Satu login untuk semua peran</span>
                            <span class="inline-flex items-center gap-2"><span class="text-[#e2bf68]">✓</span> Data tercatat terpusat</span>
                        </div>
                    </div>

                    <div class="relative mx-auto w-full max-w-xl lg:ml-auto">
                        <div class="absolute -inset-5 rounded-[2rem] bg-[#e2bf68]/10 blur-3xl"></div>
                        <div class="relative overflow-hidden rounded-[1.75rem] border border-white/15 bg-[#f5f7fa] p-3 shadow-2xl shadow-black/30 sm:p-4">
                            <div class="rounded-[1.2rem] bg-white p-5 sm:p-7">
                                <div class="flex items-center justify-between gap-4 border-b border-[#e5eaf0] pb-5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-10 items-center justify-center rounded-xl bg-[#e7eef7] text-[#33749b]">
                                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M3 13h18l-2-6H5l-2 6Zm0 0v5h3m15-5v5h-3M6 18h12M7 10h.01M17 10h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <div>
                                            <p class="text-sm font-bold text-[#193a5e]">Alur parkir</p>
                                            <p class="mt-0.5 text-xs text-[#8c9bab]">Dari kendaraan masuk hingga rekap</p>
                                        </div>
                                    </div>
                                    <span class="rounded-full bg-[#f5efdf] px-3 py-1.5 text-[10px] font-bold tracking-wide text-[#416c99] uppercase">Terintegrasi</span>
                                </div>

                                <div class="mt-6 space-y-3">
                                    <div class="flex items-center gap-4 rounded-2xl border border-[#e5eaf0] p-4">
                                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#e7eef7] text-[#387153]">
                                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-bold text-[#294763]">Kendaraan masuk</p>
                                            <p class="mt-1 text-xs text-[#8c9bab]">Petugas mencatat kendaraan dan waktu masuk</p>
                                        </div>
                                        <span class="size-2 rounded-full bg-[#7bb879]"></span>
                                    </div>
                                    <div class="ml-9 h-4 border-l-2 border-dashed border-[#cad7e4]"></div>
                                    <div class="flex items-center gap-4 rounded-2xl border border-[#e5eaf0] p-4">
                                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#f5efdf] text-[#a17e32]">
                                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3v18m5-14H9.5a3.5 3.5 0 1 0 0 7h5a3.5 3.5 0 1 1 0 7H6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" /></svg>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-bold text-[#294763]">Tarif dihitung</p>
                                            <p class="mt-1 text-xs text-[#8c9bab]">Biaya mengikuti durasi dan jenis kendaraan</p>
                                        </div>
                                        <span class="size-2 rounded-full bg-[#d4b05a]"></span>
                                    </div>
                                    <div class="ml-9 h-4 border-l-2 border-dashed border-[#cad7e4]"></div>
                                    <div class="flex items-center gap-4 rounded-2xl bg-[#11375d] p-4 text-white">
                                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-[#f2d27d]">
                                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 4h8v3H8zM6 7h12v13H6zM9 12h6m-6 4h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-bold">Transaksi dan rekap</p>
                                            <p class="mt-1 text-xs text-white/65">Struk untuk petugas, laporan untuk owner</p>
                                        </div>
                                        <svg class="size-5 text-[#f2d27d]" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 10 3.3 3.3L15 6.7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                    </div>
                                </div>
                                <div class="mt-5 flex items-center justify-between border-t border-[#e5eaf0] pt-5 text-xs text-[#8c9bab]">
                                    <span>Hak akses sesuai peran</span>
                                    <span class="inline-flex items-center gap-2 font-semibold text-[#416c99]"><span class="size-1.5 rounded-full bg-[#75ab6c]"></span> Admin · Petugas · Owner</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -bottom-5 -left-5 hidden items-center gap-3 rounded-2xl border border-white/70 bg-white px-4 py-3 shadow-xl shadow-black/10 sm:flex">
                            <span class="flex size-9 items-center justify-center rounded-full bg-[#e7eef7] text-[#3c6f9c]">
                                <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </span>
                            <span class="text-xs font-bold text-[#365774]">Proses tercatat rapi</span>
                        </div>
                    </div>
                </div>
            </section>

            <section id="fitur" class="mx-auto max-w-7xl px-5 py-20 sm:px-8 sm:py-24 lg:px-12">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-extrabold tracking-[0.2em] text-[#b18a30] uppercase">Semua kebutuhan dalam satu tempat</p>
                    <h2 class="mt-4 font-[Manrope] text-3xl font-extrabold tracking-tight text-[#183a5c] sm:text-4xl">Parkir terkelola dari awal sampai akhir.</h2>
                    <p class="mt-4 leading-7 text-[#738193]">Informasi kendaraan, transaksi, dan tarif tersusun dalam alur kerja yang jelas untuk setiap petugas.</p>
                </div>

                <div class="mt-12 grid gap-4 md:grid-cols-3">
                    <article class="group rounded-3xl border border-[#e2e8ef] bg-white p-7 transition hover:-translate-y-1 hover:border-[#cad7e4] hover:shadow-xl hover:shadow-[#123f70]/5">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-[#e7eef7] text-[#456e42] transition group-hover:bg-[#dbe9f5]">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 5h16v14H4zM8 9h8M8 13h5M8 17h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <h3 class="mt-6 font-[Manrope] text-lg font-extrabold text-[#183a5c]">Data tertata</h3>
                        <p class="mt-2 leading-7 text-[#738193]">Atur area parkir, jenis kendaraan, tarif, data kendaraan, dan akun pengguna dari satu dashboard.</p>
                    </article>
                    <article class="group rounded-3xl border border-[#e2e8ef] bg-white p-7 transition hover:-translate-y-1 hover:border-[#cad7e4] hover:shadow-xl hover:shadow-[#123f70]/5">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-[#f5efdf] text-[#8b6c2c] transition group-hover:bg-[#f0e6cc]">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 13h18l-2-6H5l-2 6Zm0 0v5h3m15-5v5h-3M6 18h12M7 10h.01M17 10h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <h3 class="mt-6 font-[Manrope] text-lg font-extrabold text-[#183a5c]">Transaksi praktis</h3>
                        <p class="mt-2 leading-7 text-[#738193]">Catat kendaraan masuk, proses check-out, hitung biaya parkir, dan cetak struk dengan alur yang ringkas.</p>
                    </article>
                    <article class="group rounded-3xl border border-[#e2e8ef] bg-white p-7 transition hover:-translate-y-1 hover:border-[#cad7e4] hover:shadow-xl hover:shadow-[#123f70]/5">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-[#e5eff6] text-[#326e8e] transition group-hover:bg-[#d8e7f0]">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 19V5m0 14h17M8 15l3-4 3 2 5-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <h3 class="mt-6 font-[Manrope] text-lg font-extrabold text-[#183a5c]">Rekap lebih jelas</h3>
                        <p class="mt-2 leading-7 text-[#738193]">Pantau transaksi yang selesai dan gunakan rentang tanggal untuk melihat rekap sesuai periode.</p>
                    </article>
                </div>
            </section>

            <section id="peran" class="border-y border-[#e3e9f0] bg-[#edf2f7]">
                <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 sm:py-24 lg:px-12">
                    <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
                        <div class="max-w-2xl">
                            <p class="text-xs font-extrabold tracking-[0.2em] text-[#b18a30] uppercase">Dibuat untuk kerja tim</p>
                            <h2 class="mt-4 font-[Manrope] text-3xl font-extrabold tracking-tight text-[#183a5c] sm:text-4xl">Setiap orang punya akses yang tepat.</h2>
                        </div>
                        <p class="max-w-md leading-7 text-[#738193]">Masuk dengan akun masing-masing. Menu dan tindakan menyesuaikan tanggung jawab pengguna.</p>
                    </div>

                    <div class="mt-10 grid gap-4 lg:grid-cols-3">
                        <article class="rounded-3xl bg-white p-7 shadow-sm shadow-[#123f70]/5">
                            <div class="flex items-center justify-between">
                                <span class="rounded-full bg-[#e7eef7] px-3 py-1.5 text-xs font-bold text-[#3c6f9c]">01</span>
                                <svg class="size-6 text-[#3c6f9c]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 5 6v5c0 4.4 2.9 8.4 7 10 4.1-1.6 7-5.6 7-10V6l-7-3Zm-3 9 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </div>
                            <h3 class="mt-6 font-[Manrope] text-xl font-extrabold text-[#183a5c]">Admin</h3>
                            <p class="mt-2 leading-7 text-[#738193]">Mengelola pengguna, data parkir, tarif, kendaraan, dan log aktivitas.</p>
                        </article>
                        <article class="rounded-3xl bg-white p-7 shadow-sm shadow-[#123f70]/5">
                            <div class="flex items-center justify-between">
                                <span class="rounded-full bg-[#f5efdf] px-3 py-1.5 text-xs font-bold text-[#8b6c2c]">02</span>
                                <svg class="size-6 text-[#8b6c2c]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 13h18l-2-6H5l-2 6Zm0 0v5h3m15-5v5h-3M6 18h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </div>
                            <h3 class="mt-6 font-[Manrope] text-xl font-extrabold text-[#183a5c]">Petugas</h3>
                            <p class="mt-2 leading-7 text-[#738193]">Mencatat kendaraan masuk dan keluar, serta mencetak struk transaksi.</p>
                        </article>
                        <article class="rounded-3xl bg-white p-7 shadow-sm shadow-[#123f70]/5">
                            <div class="flex items-center justify-between">
                                <span class="rounded-full bg-[#e5eff6] px-3 py-1.5 text-xs font-bold text-[#326e8e]">03</span>
                                <svg class="size-6 text-[#326e8e]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 19V5m0 14h17M8 15l3-4 3 2 5-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </div>
                            <h3 class="mt-6 font-[Manrope] text-xl font-extrabold text-[#183a5c]">Manajemen / Owner</h3>
                            <p class="mt-2 leading-7 text-[#738193]">Memantau transaksi dan melihat rekap berdasarkan rentang waktu.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section id="alur" class="mx-auto grid max-w-7xl gap-10 px-5 py-20 sm:px-8 sm:py-24 lg:grid-cols-[0.8fr_1.2fr] lg:items-center lg:px-12">
                <div>
                    <p class="text-xs font-extrabold tracking-[0.2em] text-[#b18a30] uppercase">Mulai dengan mudah</p>
                    <h2 class="mt-4 font-[Manrope] text-3xl font-extrabold tracking-tight text-[#183a5c] sm:text-4xl">Satu pintu masuk untuk seluruh tim.</h2>
                    <p class="mt-4 leading-7 text-[#738193]">Gunakan halaman login yang sama. Sistem akan menampilkan fitur sesuai role akun setelah berhasil masuk.</p>
                    <a href="{{ url('/admin') }}" class="mt-7 inline-flex items-center gap-3 rounded-full bg-[#143e68] px-6 py-3.5 font-bold text-white transition hover:bg-[#1c5a8c] focus:outline-none focus:ring-4 focus:ring-[#143e68]/20">
                        Masuk ke sistem
                        <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    </a>
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl border border-[#e2e8ef] bg-white p-5">
                        <span class="text-xs font-extrabold tracking-[0.15em] text-[#96a5b5]">LANGKAH 01</span>
                        <h3 class="mt-4 font-bold text-[#183a5c]">Login</h3>
                        <p class="mt-2 text-sm leading-6 text-[#738193]">Masuk menggunakan akun yang diberikan admin.</p>
                    </div>
                    <div class="rounded-2xl border border-[#e2e8ef] bg-white p-5">
                        <span class="text-xs font-extrabold tracking-[0.15em] text-[#96a5b5]">LANGKAH 02</span>
                        <h3 class="mt-4 font-bold text-[#183a5c]">Pilih tugas</h3>
                        <p class="mt-2 text-sm leading-6 text-[#738193]">Buka menu yang tersedia sesuai role-mu.</p>
                    </div>
                    <div class="rounded-2xl border border-[#e2e8ef] bg-white p-5">
                        <span class="text-xs font-extrabold tracking-[0.15em] text-[#96a5b5]">LANGKAH 03</span>
                        <h3 class="mt-4 font-bold text-[#183a5c]">Selesaikan proses</h3>
                        <p class="mt-2 text-sm leading-6 text-[#738193]">Catat aktivitas dan pantau hasilnya di sistem.</p>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-[#e2e8ef] bg-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-7 text-sm text-[#738193] sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-12">
                <a href="#beranda" class="flex items-center gap-2 font-bold text-[#183a5c]">
                    <span class="flex size-8 items-center justify-center rounded-xl bg-[#143e68] text-[#e7c568]">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 20V4h7a5 5 0 0 1 0 10H9m0 0v6m0-6h3" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    </span>
                    RS UII · Sistem Parkir
                </a>
                <p>&copy; {{ now()->year }} Rumah Sakit Universitas Islam Indonesia · Sistem Informasi Parkir</p>
                <a href="{{ url('/admin') }}" class="font-bold text-[#244f7d] transition hover:text-[#183a5c]">Masuk dashboard <span aria-hidden="true">→</span></a>
            </div>
        </footer>
    </body>
</html>
