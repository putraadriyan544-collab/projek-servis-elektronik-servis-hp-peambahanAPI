<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan Servis — HidayahService</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 24px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            line-height: 1.45;
            color: #111111;
            background: #ffffff;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #cccccc;
        }
        .btn {
            display: inline-block;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #111111;
            background: #111111;
            color: #ffffff;
            cursor: pointer;
        }
        .btn-outline {
            background: #ffffff;
            color: #111111;
        }
        .header {
            margin-bottom: 16px;
            border-bottom: 2px solid #111111;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 12px;
        }
        .meta {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #222222;
            padding: 6px 8px;
            vertical-align: top;
        }
        th {
            background: #f2f2f2;
            font-weight: 700;
            text-align: left;
            font-size: 11px;
        }
        .text-right {
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .text-center {
            text-align: center;
        }
        .subtext {
            display: block;
            font-size: 10px;
            color: #444444;
        }
        tfoot td {
            background: #f2f2f2;
            font-weight: 700;
        }
        .footer-note {
            margin-top: 14px;
            font-size: 11px;
            color: #333333;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            @page {
                size: A4 landscape;
                margin: 12mm;
            }
        }
    </style>
</head>
<body>
    @php
        $periodeTeks = match (true) {
            $dari && $sampai => \Illuminate\Support\Carbon::parse($dari)->locale('id')->translatedFormat('d F Y').' s.d. '.\Illuminate\Support\Carbon::parse($sampai)->locale('id')->translatedFormat('d F Y'),
            (bool) $dari => 'Mulai '.\Illuminate\Support\Carbon::parse($dari)->locale('id')->translatedFormat('d F Y'),
            (bool) $sampai => 'Sampai '.\Illuminate\Support\Carbon::parse($sampai)->locale('id')->translatedFormat('d F Y'),
            default => 'Semua Waktu',
        };
    @endphp

    <div class="container">
        <div class="toolbar no-print">
            <a href="{{ route('admin.laporan.index', array_filter(['dari' => $dari, 'sampai' => $sampai])) }}" class="btn btn-outline">Kembali</a>
            <button type="button" onclick="window.print()" class="btn">Cetak / Simpan PDF</button>
        </div>

        <header class="header">
            <h1>Laporan Pendapatan &amp; Keuangan Servis Dibekukan</h1>
            <p>HidayahService</p>
        </header>

        <div class="meta">
            <div>
                <strong>Periode:</strong> {{ $periodeTeks }}<br>
                <strong>Jumlah Servis Dibekukan:</strong> {{ $totals['jumlah_servis'] }} pesanan ({{ $totals['jumlah_selesai'] }} Selesai, {{ $totals['jumlah_batal'] }} Batal)
            </div>
            <div>
                <strong>Dicetak pada:</strong> {{ now()->locale('id')->translatedFormat('l, d F Y H:i') }} WIB<br>
                <strong>Dicetak oleh:</strong> {{ $dicetakOleh?->name ?? 'Admin' }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode Servis</th>
                    <th>Status &amp; Keterangan</th>
                    <th>Teknisi</th>
                    <th>Hari</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Sparepart Perbaikan</th>
                    <th>Sparepart Kerusakan</th>
                    <th class="text-right">Keuntungan Layanan</th>
                    <th class="text-right">Keuntungan Teknisi</th>
                    <th class="text-right">Kerugian Teknisi</th>
                    <th class="text-right">Kerugian Layanan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $index => $servis)
                    @php
                        $waktu = $servis->keuangan_dibekukan_at->copy()->locale('id');
                    @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $servis->kode_service }}</strong>
                            <span class="subtext">
                                {{ $servis->pelanggan?->name ?? '-' }} — {{ trim(($servis->tipeHp?->merk?->nama ?? '').' '.($servis->tipeHp?->nama ?? '')) ?: '-' }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $servis->tahap->label() }}</strong>
                            <span class="subtext">
                                @if ($servis->tahap === \App\Enums\TahapServis::Selesai)
                                    Pelunasan servis selesai
                                @elseif ($servis->tahap === \App\Enums\TahapServis::Batal)
                                    @if ($servis->dibatalkan_oleh === 'pelanggan' && (int) $servis->hasil_layanan > 0)
                                        Batal oleh pelanggan (Biaya diagnosa lunas)
                                    @else
                                        Batal oleh {{ $servis->dibatalkan_oleh ?? '-' }} ({{ $servis->status_pembayaran->label() }})
                                    @endif
                                @else
                                    {{ $servis->status_pembayaran->label() }}
                                @endif
                            </span>
                        </td>
                        <td>{{ $servis->teknisi?->name ?? '-' }}</td>
                        <td>{{ $waktu->translatedFormat('l') }}</td>
                        <td>{{ $waktu->translatedFormat('d F Y') }}</td>
                        <td>{{ $waktu->format('H:i') }} WIB</td>
                        <td>
                            @if ($servis->parts->isEmpty())
                                -
                            @else
                                @foreach ($servis->parts as $part)
                                    <div>{{ $part->nama_part_snapshot }} ({{ $part->jumlah }}x)</div>
                                @endforeach
                            @endif
                        </td>
                        <td>
                            @if ($servis->laporanKerusakans->isEmpty())
                                -
                            @else
                                @foreach ($servis->laporanKerusakans as $lap)
                                    <div>
                                        {{ $lap->sparepart?->nama ?? '-' }} ({{ $lap->jumlah }}x)
                                        @if ($lap->label)
                                            [{{ $lap->label->value }}]
                                        @endif
                                    </div>
                                @endforeach
                            @endif
                        </td>
                        <td class="text-right">Rp {{ number_format((int) $servis->hasil_layanan, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format((int) $servis->komisi_teknisi_diterima, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format((int) $servis->tanggungan_kerusakan_teknisi, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format((int) $servis->tanggungan_kerusakan_layanan, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="13" class="text-center">Tidak ada pesanan servis yang dibekukan pada rentang waktu ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="9" class="text-right">TOTAL</td>
                    <td class="text-right">Rp {{ number_format($totals['keuntungan_layanan'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($totals['keuntungan_teknisi'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($totals['kerugian_teknisi'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($totals['kerugian_layanan'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <p class="footer-note">
            Catatan: Data di atas mencakup seluruh pesanan servis yang keuangannya sudah dibekukan (servis Selesai maupun Batal dengan biaya diagnosa lunas), diurutkan berdasarkan waktu pembekuan keuangan sehingga total Keuntungan Layanan sesuai dengan Hasil Layanan Bersih.
        </p>
    </div>
</body>
</html>
