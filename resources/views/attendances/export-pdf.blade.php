<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #1e40af;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #1e40af;
            font-size: 24px;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 13px;
            color: #555;
        }
        .info-group {
            flex: 1;
        }
        .info-group strong {
            color: #1e40af;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        thead {
            background-color: #1e40af;
            color: white;
        }
        th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #1e40af;
        }
        td {
            padding: 10px 12px;
            border: 1px solid #ddd;
            font-size: 13px;
        }
        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        tbody tr:hover {
            background-color: #f3f4f6;
        }
        .status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .status-hadir {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-sakit {
            background-color: #fef08a;
            color: #854d0e;
        }
        .status-izin {
            background-color: #bfdbfe;
            color: #1e3a8a;
        }
        .status-alpha {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 12px;
            color: #666;
        }
        .footer p {
            margin: 5px 0;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .container {
                box-shadow: none;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        .no-print {
            margin-bottom: 20px;
            text-align: center;
        }
        .no-print button {
            padding: 10px 20px;
            background-color: #1e40af;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .no-print button:hover {
            background-color: #1e3a8a;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="no-print">
            <button onclick="window.print()"> Cetak / Simpan sebagai PDF</button>
        </div>

        <div class="header">
            <h1> LAPORAN ABSENSI KARYAWAN</h1>
            <p>Periode {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</p>
        </div>

        <div class="info-section">
            <div class="info-group">
                <strong>Tanggal Laporan:</strong> {{ now()->format('d M Y H:i') }}
            </div>
            <div class="info-group">
                <strong>Dibuat oleh:</strong> {{ $user->name }} (Admin)
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 20%;">Nama Karyawan</th>
                    <th style="width: 15%;">Email</th>
                    <th style="width: 12%;">Jam Masuk</th>
                    <th style="width: 12%;">Jam Pulang</th>
                    <th style="width: 10%;">Jam Kerja</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 12%;">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $idx => $attendance)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $attendance->attendance_date->format('d M Y') }}</td>
                    <td><strong>{{ $attendance->user->name }}</strong></td>
                    <td>{{ $attendance->user->email }}</td>
                    <td>{{ $attendance->time_in ? $attendance->time_in->format('H:i:s') : '-' }}</td>
                    <td>{{ $attendance->time_out ? $attendance->time_out->format('H:i:s') : '-' }}</td>
                    <td style="font-weight: bold; color: #1e40af;">{{ $attendance->effectiveWorkingHours() }}</td>
                    <td>
                        <span class="status status-{{ $attendance->status }}">
                            {{ ucfirst($attendance->status) }}
                        </span>
                    </td>
                    <td>{{ $attendance->note ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; color: #666;">
                        Tidak ada data absensi untuk periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <p>Total Catatan: <strong>{{ count($attendances) }}</strong></p>
            <p style="margin-top: 15px;">
                Dokumen ini dicetak dari Sistem Absensi Karyawan
            </p>
        </div>
    </div>
</body>
</html>


