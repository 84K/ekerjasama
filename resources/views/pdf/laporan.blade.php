<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Rekapitulasi Kerja Sama</title>
    <style>
        @page {
            size: a4 landscape;
            margin: 12mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #334155;
            line-height: 1.4;
            font-size: 9.5pt;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-bottom: 8px;
        }
        .header-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }
        .app-title {
            font-size: 20pt;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin: 0;
        }
        .app-subtitle {
            font-size: 9pt;
            color: #64748b;
            margin: 2px 0 0 0;
        }
        .header-meta {
            text-align: right;
            font-size: 8.5pt;
            color: #64748b;
        }
        .divider {
            border-top: 3px double #2563eb;
            margin: 8px 0 15px 0;
        }
        .doc-title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            margin-bottom: 15px;
        }
        
        /* Stats Dashboard Panel */
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .stats-table td {
            width: 25%;
            padding: 8px 12px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            text-align: center;
        }
        .stats-label {
            font-size: 8pt;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .stats-value {
            font-size: 14pt;
            font-weight: bold;
            color: #0f172a;
        }

        /* Report Table */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .report-table th, .report-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
            vertical-align: middle;
        }
        .report-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
            font-size: 8.5pt;
            text-transform: uppercase;
        }
        .report-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 7.5pt;
            font-weight: bold;
            border-radius: 3px;
            text-transform: uppercase;
            text-align: center;
        }
        .badge-aktif {
            background-color: #dcfce7;
            color: #15803d;
        }
        .badge-expired {
            background-color: #fee2e2;
            color: #b91c1c;
        }
        .badge-draft {
            background-color: #fef9c3;
            color: #a16207;
        }
        .count-badge {
            background-color: #e0f2fe;
            color: #0369a1;
            font-weight: bold;
            padding: 1px 5px;
            border-radius: 3px;
            font-size: 8pt;
        }
        .no-data {
            text-align: center;
            color: #94a3b8;
            font-style: italic;
            padding: 15px;
        }
        
        /* Signature Area */
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .signature-table td {
            border: none;
            width: 50%;
            vertical-align: top;
        }
    </style>
</head>
<body>
    @php
        $tipeLabels = [
            'mou' => 'MoU',
            'moa' => 'MoA',
        ];

        $statusLabels = [
            'aktif' => 'Aktif',
            'berakhir' => 'Berakhir',
            'proses' => 'Proses',
        ];

        $statusBadgeClasses = [
            'aktif' => 'badge-aktif',
            'berakhir' => 'badge-expired',
            'proses' => 'badge-draft',
        ];

        $normalizedKerjasamas = $kerjasamas->map(function ($kerjasama) {
            $kerjasama->normalized_tipe = strtolower((string) $kerjasama->tipe);
            $kerjasama->normalized_status = strtolower((string) $kerjasama->status);

            return $kerjasama;
        });
    @endphp

    <!-- Kop Surat -->
    <table class="header-table">
        <tr>
            <td>
                <div class="app-title">e-Kerjasama</div>
                <div class="app-subtitle">Sistem Informasi Manajemen Kerja Sama Daerah</div>
            </td>
            <td class="header-meta">
                Tanggal Cetak: {{ now()->translatedFormat('d F Y') }}<br>
                Format: A4 Landscape (Tabel Ringkasan)
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Judul Dokumen -->
    <div class="doc-title">Laporan Rekapitulasi Kerja Sama</div>

    <!-- Dashboard Statistik Ringkas -->
    <table class="stats-table">
        <tr>
            <td>
                <div class="stats-label">Total Kerja Sama</div>
                <div class="stats-value">{{ $kerjasamas->count() }}</div>
            </td>
            <td>
                <div class="stats-label">Total MoU</div>
                <div class="stats-value">{{ $normalizedKerjasamas->where('normalized_tipe', 'mou')->count() }}</div>
            </td>
            <td>
                <div class="stats-label">Total MoA</div>
                <div class="stats-value">{{ $normalizedKerjasamas->where('normalized_tipe', 'moa')->count() }}</div>
            </td>
            <td>
                <div class="stats-label">Status Aktif</div>
                <div class="stats-value" style="color: #16a34a;">{{ $normalizedKerjasamas->where('normalized_status', 'aktif')->count() }}</div>
            </td>
        </tr>
    </table>

    <!-- Tabel Rekapitulasi -->
    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 3%; text-align: center;">No</th>
                <th style="width: 6%; text-align: center;">Tipe</th>
                <th style="width: 15%;">Nomor Dokumen</th>
                <th style="width: 25%;">Judul Kerja Sama</th>
                <th style="width: 20%;">Mitra (Kategori)</th>
                <th style="width: 15%; text-align: center;">Masa Berlaku</th>
                <th style="width: 8%; text-align: center;">Status</th>
                <th style="width: 4%; text-align: center;">Lmp</th>
                <th style="width: 4%; text-align: center;">Rls</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kerjasamas as $idx => $kerjasama)
                @php
                    $tipe = strtolower((string) $kerjasama->tipe);
                    $status = strtolower((string) $kerjasama->status);
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td style="text-align: center;"><strong>{{ $tipeLabels[$tipe] ?? $kerjasama->tipe }}</strong></td>
                    <td style="font-size: 8.5pt;">{{ $kerjasama->nomor_dokumen ?? '-' }}</td>
                    <td style="font-weight: bold; font-size: 9pt;">{{ $kerjasama->judul_kerjasama }}</td>
                    <td>
                        {{ $kerjasama->mitra }}<br>
                        <small style="color: #64748b; font-size: 8pt;">Kategori: {{ $kerjasama->kategori_mitra }}</small>
                    </td>
                    <td style="text-align: center; font-size: 8.5pt;">
                        {{ $kerjasama->tanggal_mulai?->format('d/m/Y') ?? '-' }} <br> s.d. <br>
                        {{ $kerjasama->tanggal_berakhir?->format('d/m/Y') ?? '-' }}
                    </td>
                    <td style="text-align: center;">
                        <span class="badge {{ $statusBadgeClasses[$status] ?? 'badge-draft' }}">{{ $statusLabels[$status] ?? $kerjasama->status }}</span>
                    </td>
                    <td style="text-align: center;"><span class="count-badge">{{ $kerjasama->lampirans->count() }}</span></td>
                    <td style="text-align: center;"><span class="count-badge">{{ $kerjasama->realisasis->count() }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="no-data">Tidak ada data kerja sama yang memenuhi kriteria filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Bagian Tanda Tangan -->
    <table class="signature-table">
        <tr>
            <td></td>
            <td style="text-align: right; padding-right: 40px;">
                <p>Madiun, {{ now()->translatedFormat('d F Y') }}</p>
                <p style="margin-bottom: 60px;"><strong>Petugas Pengelola Data,</strong></p>
                <p style="text-decoration: underline; margin-bottom: 2px;">............................................</p>
                <p style="color: #64748b; font-size: 8.5pt; margin: 0;">Sistem e-Kerjasama</p>
            </td>
        </tr>
    </table>

</body>
</html>
