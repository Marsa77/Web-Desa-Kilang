@extends('layouts.public')

@section('title', 'Transparansi & PPID')

@section('content')
    @php
        $rupiah = fn($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
        $hasFinance = $totalIncome > 0 || $totalExpense > 0;
        $documentCount = $documents->count();
    @endphp

    <x-public.hero eyebrow="Informasi Publik" icon="fa-balance-scale" title="Transparansi Desa & PPID"
        subtitle="Realisasi APBDes, dokumen perencanaan, peraturan desa, dan daftar informasi publik Desa Kilang yang dapat diakses masyarakat.">
        <a href="#dokumen" class="wp-btn wp-btn-yellow">
            <i class="fas fa-folder-open"></i> Dokumen Publik
        </a>
        <a href="#permohonan"
            class="wp-btn border border-white/20 bg-white/5 text-white backdrop-blur hover:bg-white hover:text-[#043873]">
            <i class="fas fa-envelope-open-text"></i> Permohonan Informasi
        </a>
    </x-public.hero>

    <div class="mx-auto max-w-6xl px-5 py-12 sm:px-6 lg:px-8">
        {{-- Navigasi cepat --}}
        <nav aria-label="Navigasi transparansi" class="mb-10 flex flex-wrap gap-2">
            <a href="#apbdes" class="wp-nav-pill"><i class="fas fa-chart-pie text-[#4f9cf9]"></i> APBDes</a>
            <a href="#dokumen" class="wp-nav-pill"><i class="fas fa-folder-open text-[#4f9cf9]"></i> Dokumen Publik</a>
            <a href="#dip" class="wp-nav-pill"><i class="fas fa-list-check text-[#4f9cf9]"></i> DIP</a>
            <a href="#serta-merta" class="wp-nav-pill"><i class="fas fa-bullhorn text-[#4f9cf9]"></i> Serta-merta</a>
            <a href="#permohonan" class="wp-nav-pill"><i class="fas fa-envelope-open-text text-[#4f9cf9]"></i> Permohonan</a>
        </nav>

        {{-- APBDes --}}
        <section id="apbdes" class="wp-scroll-mt">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="wp-eyebrow"><i class="fas fa-chart-pie"></i> Anggaran Desa</span>
                    <h2 class="wp-title-sm mt-3">Realisasi APBDes</h2>
                    <p class="mt-2 text-sm text-[#556987]">Ringkasan pendapatan dan belanja desa yang telah tercatat.</p>
                </div>
                <form action="/transparansi" method="GET" class="flex items-center gap-2">
                    <label for="tahun" class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8aa0b8]">Tahun</label>
                    <select id="tahun" name="tahun" onchange="this.form.submit()"
                        class="rounded-xl border border-[#dbe6f3] bg-white px-3.5 py-2.5 text-sm font-semibold text-[#043873] focus:border-[#4f9cf9] focus:outline-none focus:ring-2 focus:ring-[#4f9cf9]/20">
                        @foreach ($years as $year)
                            <option value="{{ $year }}" {{ $selectedYear === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                        <option value="all" {{ $selectedYear === 'all' ? 'selected' : '' }}>Semua Tahun</option>
                    </select>
                </form>
            </div>

            @if ($hasFinance)
                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    <div class="rounded-2xl bg-[#043873] p-6 text-white shadow-xl shadow-[#043873]/20">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#9fc3ee]">Realisasi Pendapatan</p>
                        <p class="mt-3 text-2xl font-extrabold leading-none tracking-tight">{{ $rupiah($totalIncome) }}</p>
                        <p class="mt-2 text-xs text-[#9fc3ee]">Total pemasukan desa</p>
                    </div>
                    <div class="wp-card p-6">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8aa0b8]">Realisasi Belanja</p>
                        <p class="mt-3 text-2xl font-extrabold leading-none tracking-tight text-[#043873]">{{ $rupiah($totalExpense) }}</p>
                        <p class="mt-2 text-xs text-[#8aa0b8]">Total pengeluaran desa</p>
                    </div>
                    <div class="rounded-2xl border border-[#bfdbfe] bg-[#eaf3fe] p-6">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#2f80ed]">Sisa / Saldo</p>
                        <p class="mt-3 text-2xl font-extrabold leading-none tracking-tight text-[#043873]">{{ $rupiah($balance) }}</p>
                        <p class="mt-2 text-xs text-[#2f80ed]">Pendapatan dikurangi belanja</p>
                    </div>
                </div>

                <div class="wp-card mt-5 p-6">
                    <div class="mb-2 flex items-center justify-between text-xs">
                        <span class="font-medium text-[#556987]">Belanja terhadap pendapatan</span>
                        <span class="font-bold text-[#043873]">{{ $expenseRatio }}%</span>
                    </div>
                    <div class="h-2.5 overflow-hidden rounded-full bg-[#eaf3fe]">
                        <div class="h-full rounded-full bg-[#4f9cf9]" style="width: {{ $expenseRatio }}%"></div>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-2">
                    <div class="wp-card overflow-hidden">
                        <div class="flex items-center gap-2 border-b border-[#eef4fb] px-6 py-4">
                            <i class="fas fa-arrow-down text-[#4f9cf9]"></i>
                            <h3 class="text-sm font-bold text-[#043873]">Rincian Pendapatan</h3>
                        </div>
                        @if ($incomeBreakdown->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <thead>
                                        <tr class="bg-[#f7fafd]">
                                            <th class="px-6 py-3 text-left text-[10px] font-bold uppercase tracking-[0.14em] text-[#8aa0b8]">Sumber</th>
                                            <th class="px-6 py-3 text-right text-[10px] font-bold uppercase tracking-[0.14em] text-[#8aa0b8]">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#eef4fb]">
                                        @foreach ($incomeBreakdown as $source => $amount)
                                            <tr>
                                                <td class="px-6 py-3 text-[#475569]">{{ $source }}</td>
                                                <td class="px-6 py-3 text-right font-semibold text-[#043873]">{{ $rupiah($amount) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="px-6 py-6 text-sm text-[#556987]">Belum ada data pendapatan pada periode ini.</p>
                        @endif
                    </div>

                    <div class="wp-card overflow-hidden">
                        <div class="flex items-center gap-2 border-b border-[#eef4fb] px-6 py-4">
                            <i class="fas fa-arrow-up text-[#ef4444]"></i>
                            <h3 class="text-sm font-bold text-[#043873]">Rincian Belanja</h3>
                        </div>
                        @if ($expenseBreakdown->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <thead>
                                        <tr class="bg-[#f7fafd]">
                                            <th class="px-6 py-3 text-left text-[10px] font-bold uppercase tracking-[0.14em] text-[#8aa0b8]">Kegiatan</th>
                                            <th class="px-6 py-3 text-right text-[10px] font-bold uppercase tracking-[0.14em] text-[#8aa0b8]">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#eef4fb]">
                                        @foreach ($expenseBreakdown as $purpose => $amount)
                                            <tr>
                                                <td class="px-6 py-3 text-[#475569]">{{ $purpose }}</td>
                                                <td class="px-6 py-3 text-right font-semibold text-[#043873]">{{ $rupiah($amount) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="px-6 py-6 text-sm text-[#556987]">Belum ada data belanja pada periode ini.</p>
                        @endif
                    </div>
                </div>

                <p class="mt-3 text-xs text-[#8aa0b8]">
                    Angka di atas merupakan realisasi yang tercatat. Dokumen anggaran dan LPJ tersedia pada bagian Dokumen Publik.
                </p>
            @else
                <div class="flex items-start gap-3 rounded-xl border border-[#dbe6f3] bg-[#f7fafd] p-5 text-sm text-[#556987]">
                    <i class="fas fa-info-circle mt-0.5 text-[#4f9cf9]"></i>
                    <p>Belum ada data realisasi keuangan desa yang dipublikasikan.</p>
                </div>
            @endif
        </section>

        {{-- Dokumen publik --}}
        <section id="dokumen" class="wp-scroll-mt mt-14">
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="wp-eyebrow"><i class="fas fa-folder-open"></i> PPID</span>
                    <h2 class="wp-title-sm mt-3">Dokumen Publik</h2>
                    <p class="mt-2 text-sm text-[#556987]">RPJMDes, RKPDes, peraturan desa, program, dan dokumen PPID lainnya.</p>
                </div>
                <span class="wp-chip w-fit">{{ $documentCount }} dokumen</span>
            </div>

            @forelse ($documentsByCategory as $group)
                <div class="wp-card mb-5 overflow-hidden">
                    <div class="flex items-center justify-between gap-3 border-b border-[#eef4fb] bg-[#f7fafd] px-6 py-4">
                        <h3 class="flex items-center gap-2 text-sm font-bold text-[#043873]">
                            <i class="fas fa-file-alt text-[#4f9cf9]"></i> {{ $group['label'] }}
                        </h3>
                        <span class="text-xs font-medium text-[#8aa0b8]">{{ $group['items']->count() }} berkas</span>
                    </div>
                    <ul class="divide-y divide-[#eef4fb]">
                        @foreach ($group['items'] as $document)
                            @php
                                $extension = $document->file_path ? strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION)) : null;
                            @endphp
                            <li class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="text-sm font-semibold text-[#043873]">{{ $document->title }}</p>
                                        @if ($document->year)
                                            <span class="rounded-full bg-[#f1f5f9] px-2 py-0.5 text-[11px] font-semibold text-[#64748b]">{{ $document->year }}</span>
                                        @endif
                                        @if ($extension)
                                            <span class="wp-chip uppercase">{{ $extension }}</span>
                                        @endif
                                    </div>
                                    @if ($document->description)
                                        <p class="mt-1 text-sm text-[#556987]">{{ $document->description }}</p>
                                    @endif
                                </div>
                                @if ($document->file_path)
                                    <a href="{{ asset($document->file_path) }}" target="_blank" rel="noopener"
                                        class="inline-flex w-fit shrink-0 items-center gap-2 rounded-lg bg-[#eaf3fe] px-3.5 py-2 text-xs font-semibold text-[#2f80ed] transition-colors hover:bg-[#4f9cf9] hover:text-white">
                                        <i class="fas fa-download"></i> Unduh
                                    </a>
                                @else
                                    <span class="inline-flex w-fit shrink-0 items-center gap-2 rounded-lg bg-[#f1f5f9] px-3.5 py-2 text-xs font-medium text-[#94a3b8]">
                                        <i class="fas fa-clock"></i> Berkas menyusul
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <div class="flex items-start gap-3 rounded-xl border border-[#dbe6f3] bg-[#f7fafd] p-5 text-sm text-[#556987]">
                    <i class="fas fa-info-circle mt-0.5 text-[#4f9cf9]"></i>
                    <div>
                        Belum ada dokumen publik yang diunggah. Administrator desa dapat menambahkan dokumen melalui menu
                        <strong class="text-[#043873]">Transparansi Desa</strong> di dashboard.
                    </div>
                </div>
            @endforelse
        </section>

        {{-- DIP --}}
        <section id="dip" class="wp-scroll-mt mt-14">
            <div class="rounded-2xl border border-[#bfdbfe] bg-[#eaf3fe] p-7">
                <span class="wp-eyebrow bg-white/70"><i class="fas fa-list-check"></i> DIP</span>
                <h2 class="wp-title-sm mt-3">Daftar Informasi Publik</h2>
                <p class="mt-3 max-w-3xl text-sm leading-relaxed text-[#475569]">
                    DIP memuat daftar informasi yang wajib tersedia bagi masyarakat, meliputi dokumen anggaran, rencana
                    pembangunan, peraturan desa, program kegiatan, serta laporan pertanggungjawaban. Dokumen DIP dapat
                    diunduh pada bagian <a href="#dokumen" class="font-semibold text-[#2f80ed] underline">Dokumen Publik</a>
                    dengan kategori <strong class="text-[#043873]">Daftar Informasi Publik (DIP)</strong>.
                </p>
                @php $dipGroup = $documentsByCategory->firstWhere('key', 'dip'); @endphp
                @if ($dipGroup && $dipGroup['items']->isNotEmpty())
                    <ul class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        @foreach ($dipGroup['items'] as $document)
                            <li class="flex items-center gap-2.5 rounded-lg bg-white/70 px-3.5 py-2.5 text-sm text-[#043873]">
                                <i class="fas fa-file-download text-[#2f80ed]"></i>
                                @if ($document->file_path)
                                    <a href="{{ asset($document->file_path) }}" target="_blank" rel="noopener"
                                        class="font-semibold underline decoration-[#bfdbfe] underline-offset-2 hover:text-[#2f80ed]">
                                        {{ $document->title }}
                                    </a>
                                @else
                                    <span class="font-medium">{{ $document->title }}</span>
                                @endif
                                @if ($document->year)
                                    <span class="ml-auto text-xs text-[#2f80ed]">{{ $document->year }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        {{-- Informasi serta-merta --}}
        <section id="serta-merta" class="wp-scroll-mt mt-14">
            <div class="mb-6">
                <span class="wp-eyebrow"><i class="fas fa-bullhorn"></i> Pengumuman</span>
                <h2 class="wp-title-sm mt-3">Informasi Serta-merta</h2>
                <p class="mt-2 text-sm text-[#556987]">Pengumuman penting dan informasi terbaru dari desa.</p>
            </div>

            @if ($latestNews->isNotEmpty())
                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    @foreach ($latestNews as $item)
                        <a href="/berita/{{ $item->id }}"
                            class="wp-card wp-card-hover group flex flex-col p-6 text-decoration-none">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#8aa0b8]">
                                {{ $item->created_at ? $item->created_at->format('d M Y') : '' }}
                            </span>
                            <h3 class="mt-2 text-sm font-bold leading-snug text-[#043873] group-hover:text-[#2f80ed]">
                                {{ Str::limit($item->title, 80) }}
                            </h3>
                            <p class="mt-2 flex-1 text-xs leading-relaxed text-[#556987]">{{ Str::limit($item->summary ?? '', 120) }}</p>
                            <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-[#2f80ed]">
                                Baca selengkapnya <i class="fas fa-arrow-right text-[10px]"></i>
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="flex items-start gap-3 rounded-xl border border-[#dbe6f3] bg-[#f7fafd] p-5 text-sm text-[#556987]">
                    <i class="fas fa-bell-slash mt-0.5 text-[#94a3b8]"></i>
                    <p>Belum ada informasi serta-merta yang dipublikasikan.</p>
                </div>
            @endif
        </section>

        {{-- Permohonan informasi --}}
        <section id="permohonan" class="wp-scroll-mt mt-14">
            <div class="rounded-2xl bg-[#043873] p-8 text-white">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#cfe3fb]">
                    <i class="fas fa-envelope-open-text text-[#ffe492]"></i> PPID
                </span>
                <h2 class="mt-4 text-xl font-extrabold sm:text-2xl">Permohonan Informasi Publik</h2>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-[#c9dcf6]">
                    Masyarakat dapat mengajukan permohonan informasi publik kepada Desa Kilang. Siapkan identitas diri
                    dan rincian informasi yang dibutuhkan, lalu ajukan melalui kontak resmi desa.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="https://wa.me/6283831671252" target="_blank" rel="noopener" class="wp-btn wp-btn-yellow">
                        <i class="fab fa-whatsapp"></i> Ajukan via WhatsApp
                    </a>
                    <a href="mailto:desakilang@gmail.com"
                        class="wp-btn border border-white/20 bg-white/5 text-white backdrop-blur hover:bg-white hover:text-[#043873]">
                        <i class="fas fa-envelope"></i> desakilang@gmail.com
                    </a>
                    <a href="/kontak-operasional"
                        class="wp-btn border border-white/20 bg-white/5 text-white backdrop-blur hover:bg-white hover:text-[#043873]">
                        <i class="fas fa-address-book"></i> Kontak &amp; Jam Pelayanan
                    </a>
                </div>
                <p class="mt-5 text-xs text-[#9fc3ee]">
                    Formulir permohonan informasi (jika tersedia) dapat diunduh pada bagian Dokumen Publik kategori
                    Formulir Permohonan Informasi.
                </p>
            </div>
        </section>
    </div>
@endsection
