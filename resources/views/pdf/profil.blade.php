<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Profil Kerja Sama - {{ $kerjasama->nomor_dokumen }}</title>
    <style>
        @page {
            size: a4 portrait;
            margin: 15mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #334155;
            line-height: 1.5;
            font-size: 11pt;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-bottom: 10px;
        }
        .header-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }
        .app-title {
            font-size: 24pt;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin: 0;
        }
        .app-subtitle {
            font-size: 10pt;
            color: #64748b;
            margin: 2px 0 0 0;
        }
        .header-meta {
            text-align: right;
            font-size: 9pt;
            color: #64748b;
        }
        .divider {
            border-top: 3px double #2563eb;
            margin: 10px 0 20px 0;
        }
        .doc-title {
            text-align: center;
            font-size: 16pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 12pt;
            font-weight: bold;
            color: #1e3a8a;
            border-bottom: 1px solid #bfdbfe;
            padding-bottom: 4px;
            margin-top: 25px;
            margin-bottom: 12px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .info-table th, .info-table td {
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
            border-bottom: 1px solid #f1f5f9;
        }
        .info-table th {
            width: 25%;
            font-weight: bold;
            color: #475569;
            background-color: #f8fafc;
            border-right: 1px solid #f1f5f9;
        }
        .info-table td {
            color: #0f172a;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 8.5pt;
            font-weight: bold;
            border-radius: 4px;
            text-transform: uppercase;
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
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .data-table th, .data-table td {
            border: 1px solid #e2e8f0;
            padding: 8px 10px;
            font-size: 9.5pt;
            text-align: left;
        }
        .data-table th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: bold;
        }
        .data-table tr:nth-child(even) {
            background-color: #fafafa;
        }
        .no-data {
            text-align: center;
            color: #94a3b8;
            font-style: italic;
        }
        .summary-box {
            padding: 10px;
            background-color: #f8fafc;
            border-left: 4px solid #3b82f6;
            margin-top: 5px;
            font-size: 10pt;
            color: #334155;
            white-space: pre-line;
        }
    </style>
</head>
<body>
    @php
        $tipe = strtolower((string) $kerjasama->tipe);
        $status = strtolower((string) $kerjasama->status);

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
                Format: A4 Portrait (Profil Lengkap)
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Judul Dokumen -->
    <div class="doc-title">Profil Dokumen Kerja Sama</div>

    <!-- Informasi Utama -->
    <div class="section-title">I. Informasi Utama</div>
    <table class="info-table">
        <tr>
            <th>Judul Kerja Sama</th>
            <td><strong>{{ $kerjasama->judul_kerjasama }}</strong></td>
        </tr>
        <tr>
            <th>Nomor Dokumen</th>
            <td>{{ $kerjasama->nomor_dokumen ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tipe Kerja Sama</th>
            <td>{{ $tipeLabels[$tipe] ?? $kerjasama->tipe }}</td>
        </tr>
        <tr>
            <th>Nama Mitra</th>
            <td>{{ $kerjasama->mitra }}</td>
        </tr>
        <tr>
            <th>Kategori Mitra</th>
            <td>{{ $kerjasama->kategori_mitra }}</td>
        </tr>
        <tr>
            <th>Masa Berlaku</th>
            <td>
                {{ $kerjasama->tanggal_mulai?->translatedFormat('d F Y') ?? '-' }} 
                s.d. 
                {{ $kerjasama->tanggal_berakhir?->translatedFormat('d F Y') ?? '-' }}
            </td>
        </tr>
        <tr>
            <th>Status Keaktifan</th>
            <td>
                <span class="badge {{ $statusBadgeClasses[$status] ?? 'badge-draft' }}">{{ $statusLabels[$status] ?? $kerjasama->status }}</span>
            </td>
        </tr>
        @if($kerjasama->ringkasan)
        <tr>
            <th>Ringkasan Kerja Sama</th>
            <td>
                <div class="summary-box">{{ $kerjasama->ringkasan }}</div>
            </td>
        </tr>
        @endif
    </table>

    <!-- Daftar PIC -->
    <div class="section-title">II. Penanggung Jawab (PIC)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%">Jenis PIC</th>
                <th style="width: 25%">Nama</th>
                <th style="width: 20%">Jabatan</th>
                <th style="width: 25%">Email</th>
                <th style="width: 15%">No. Telp</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kerjasama->pics as $pic)
                <tr>
                    <td><strong>{{ ucfirst($pic->jenis_pic) }}</strong></td>
                    <td>{{ $pic->nama }}</td>
                    <td>{{ $pic->jabatan ?? '-' }}</td>
                    <td>{{ $pic->email ?? '-' }}</td>
                    <td>{{ $pic->no_telp ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="no-data">Tidak ada data PIC untuk kerja sama ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Realisasi Kegiatan -->
    <div class="section-title">III. Realisasi Kegiatan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 30%">Nama Kegiatan</th>
                <th style="width: 15%">Tanggal</th>
                <th style="width: 20%">Anggaran</th>
                <th style="width: 35%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kerjasama->realisasis as $realisasi)
                <tr>
                    <td><strong>{{ $realisasi->judul_kegiatan }}</strong></td>
                    <td>{{ $realisasi->tanggal_kegiatan?->translatedFormat('d F Y') ?? '-' }}</td>
                    <td>Rp {{ number_format($realisasi->anggaran, 0, ',', '.') }}</td>
                    <td>{{ $realisasi->deskripsi ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="no-data">Belum ada realisasi kegiatan terdaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Lampiran Berkas -->
    <div class="section-title">IV. Lampiran Dokumen Pendukung</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 40%">Nama Lampiran</th>
                <th style="width: 35%">Nama File</th>
                <th style="width: 15%">Ukuran</th>
                <th style="width: 10%">Tipe</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kerjasama->lampirans as $lampiran)
                <tr>
                    <td>{{ $lampiran->nama_lampiran }}</td>
                    <td>{{ basename($lampiran->file_path) }}</td>
                    <td>{{ number_format($lampiran->file_size / 1024, 1) }} KB</td>
                    <td>{{ strtoupper(explode('/', $lampiran->mime_type)[1] ?? 'PDF') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="no-data">Tidak ada lampiran berkas terunggah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
