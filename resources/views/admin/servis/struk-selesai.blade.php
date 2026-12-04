<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Servis Selesai {{ $servis->kode_service }} — HidayahService</title>
    <x-struk-styles />
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 24px 16px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #111111;
            background: #ffffff;
        }
        .toolbar {
            max-width: 560px;
            margin: 0 auto 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #cccccc;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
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
        @media print {
            .toolbar {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('admin.servis.penyerahan', $servis) }}" class="btn btn-outline">Kembali</a>
        <button type="button" onclick="window.print()" class="btn">Cetak / Simpan PDF</button>
    </div>

    <article class="receipt">
        <header class="receipt-header">
            <h1>HidayahService</h1>
            <p>STRUK PEMBAYARAN &amp; PENYERAHAN SERVIS</p>
            <p class="mono">{{ $servis->kode_service }}</p>
        </header>

        <section class="section">
            <h2 class="section-title">Informasi Servis</h2>
            <table class="kv-table">
                <tr>
                    <td>Pelanggan</td>
                    <td>{{ $servis->pelanggan?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Email Pelanggan</td>
                    <td class="mono">{{ $servis->pelanggan?->email ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Unit HP</td>
                    <td>{{ trim(($servis->tipeHp?->merk?->platform?->nama ?? '') . ' ' . ($servis->tipeHp?->merk?->nama ?? '') . ' ' . ($servis->tipeHp?->nama ?? '')) ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Teknisi</td>
                    <td>{{ $servis->teknisi?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Tanggal Masuk</td>
                    <td>{{ $servis->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</td>
                </tr>
                <tr>
                    <td>Tanggal Selesai</td>
                    <td>{{ ($servis->garansi_mulai_at ?? $servis->updated_at)?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</td>
                </tr>
            </table>
        </section>

        <section class="section">
            <h2 class="section-title">Rincian Sparepart &amp; Biaya</h2>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="qty">Qty</th>
                        <th class="num">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servis->parts as $part)
                        <tr>
                            <td>{{ $part->nama_part_snapshot }}</td>
                            <td class="qty">{{ $part->jumlah }}x</td>
                            <td class="num">Rp {{ number_format($part->harga_jual_snapshot * $part->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="muted">Tidak ada sparepart tambahan.</td>
                        </tr>
                    @endforelse
                    <tr class="summary-row">
                        <td colspan="2">Total Harga Part</td>
                        <td class="num">Rp {{ number_format($ringkasan['total_part_jual'], 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="2">Biaya Jasa ({{ $servis->persentase_jasa_snapshot }}%)</td>
                        <td class="num">Rp {{ number_format($ringkasan['biaya_jasa'], 0, ',', '.') }}</td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="2">Total Tagihan</td>
                        <td class="num">Rp {{ number_format($ringkasan['total_tagihan'], 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="2">DP Dibayar</td>
                        <td class="num">- Rp {{ number_format($ringkasan['total_dp'], 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="2">Pelunasan</td>
                        <td class="num">Rp {{ number_format(max(0, $ringkasan['total_tagihan'] - $ringkasan['total_dp']), 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="status-box">
                <span>STATUS PEMBAYARAN</span>
                <span>{{ strtoupper($servis->status_pembayaran->label()) }}</span>
            </div>
        </section>

        @if ($servis->pembayarans->isNotEmpty())
            <section class="section">
                <h2 class="section-title">Riwayat Pembayaran</h2>
                <table class="items-table">
                    <tbody>
                        @foreach ($servis->pembayarans as $bayar)
                            <tr>
                                <td>
                                    <strong>{{ $bayar->jenis->label() }}</strong> ({{ $bayar->metode->label() }})
                                    <div class="muted">{{ ($bayar->dibayar_at ?? $bayar->created_at)?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
                                </td>
                                <td class="num">Rp {{ number_format($bayar->nominal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endif

        <section class="section">
            <h2 class="section-title">Informasi Garansi</h2>
            <table class="kv-table">
                <tr>
                    <td>Masa Garansi</td>
                    <td>{{ $servis->garansi_nilai ?? 0 }} {{ ucfirst($servis->garansi_satuan ?? 'hari') }}</td>
                </tr>
                <tr>
                    <td>Mulai Garansi</td>
                    <td>{{ $servis->garansi_mulai_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') ?? '-' }} WIB</td>
                </tr>
            </table>
        </section>

        <footer class="section footer-note">
            <div>Dicetak pada {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB oleh {{ $dicetakOleh }}</div>
            <div>Simpan struk ini sebagai bukti pembayaran dan klaim garansi resmi.</div>
        </footer>
    </article>
</body>
</html>

