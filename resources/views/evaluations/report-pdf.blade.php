<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Evaluasi Kinerja</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            color: #1e293b;
            margin: 18px;
        }
        .header {
            border-bottom: 2px solid #163d47;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #163d47;
            letter-spacing: 0.4px;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 10px;
            color: #475569;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 3px 6px 3px 0;
            font-size: 10px;
            color: #334155;
        }
        .summary-row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .summary-box {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            padding: 8px 10px;
            width: 33.33%;
        }
        .summary-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #64748b;
        }
        .summary-value {
            font-size: 14px;
            font-weight: bold;
            color: #163d47;
            margin-top: 3px;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
        }
        table.data th {
            background-color: #163d47;
            color: #ffffff;
            font-size: 9.5px;
            text-transform: uppercase;
            padding: 7px 6px;
            border: 1px solid #163d47;
            text-align: left;
        }
        table.data td {
            padding: 6px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
            font-size: 10px;
        }
        table.data tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-approved { background: #dcfce7; color: #166534; }
        .badge-reviewed { background: #e0e7ff; color: #3730a3; }
        .badge-revision { background: #fef3c7; color: #92400e; }
        .badge-submitted { background: #e0f2fe; color: #075985; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 18px;
            text-align: right;
            font-size: 9.5px;
            color: #475569;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN REKAPITULASI EVALUASI KINERJA PEGAWAI</h1>
        <p>Sistem Informasi Kepegawaian (SIMPEG) &mdash; {{ $departmentName }}</p>
    </div>

    <table class="meta-table">
        <tr>
            <td><strong>Rentang Tanggal:</strong>
                {{ ! empty($filters['start_date']) ? \Carbon\Carbon::parse($filters['start_date'])->format('d M Y') : 'Awal' }}
                s/d
                {{ ! empty($filters['end_date']) ? \Carbon\Carbon::parse($filters['end_date'])->format('d M Y') : 'Sekarang' }}
            </td>
            <td><strong>Filter Status:</strong>
                {{ ! empty($filters['status']) ? ($statuses[$filters['status']] ?? $filters['status']) : 'Semua Status' }}
            </td>
            <td><strong>Dicetak Oleh:</strong> {{ $printedBy }} ({{ now()->format('d M Y H:i') }})</td>
        </tr>
    </table>

    <table class="summary-row">
        <tr>
            <td class="summary-box">
                <div class="summary-label">Total Evaluasi</div>
                <div class="summary-value">{{ $summary['total'] }} Data</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Disetujui HR</div>
                <div class="summary-value">{{ $summary['approved'] }} Data</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Rata-Rata Skor</div>
                <div class="summary-value">
                    {{ $summary['average_score'] !== null ? number_format($summary['average_score'], 2) : '-' }}
                </div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">No</th>
                <th style="width: 11%;">NIP</th>
                <th style="width: 16%;">Nama Pegawai</th>
                <th style="width: 15%;">Departemen / Jabatan</th>
                <th style="width: 9%;">Periode</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 8%;" class="text-center">Skor</th>
                <th style="width: 7%;" class="text-center">Grade</th>
                <th style="width: 11%;">Status</th>
                <th style="width: 9%;">Verifikator</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($evaluations as $index => $evaluation)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $evaluation->employee->nip }}</td>
                    <td>{{ $evaluation->employee->user->name }}</td>
                    <td>
                        {{ $evaluation->employee->department->name }}<br>
                        <span style="color: #64748b; font-size: 9px;">{{ $evaluation->employee->position->name }}</span>
                    </td>
                    <td>{{ $evaluation->period }}</td>
                    <td>{{ $evaluation->evaluation_date->format('d M Y') }}</td>
                    <td class="text-center">
                        {{ $evaluation->total_score !== null ? number_format((float) $evaluation->total_score, 2) : '-' }}
                    </td>
                    <td class="text-center">
                        <strong>{{ $evaluation->grade ?? '-' }}</strong>
                    </td>
                    <td>
                        <span class="badge badge-{{ $evaluation->status }}">
                            {{ $evaluation->statusLabel() }}
                        </span>
                    </td>
                    <td>{{ $evaluation->hrVerifier?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 18px; color: #64748b;">
                        Tidak ada data evaluasi kinerja pada rentang filter ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan secara otomatis oleh Sistem Informasi Kepegawaian (SIMPEG).
    </div>
</body>
</html>
